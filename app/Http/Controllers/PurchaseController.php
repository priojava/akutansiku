<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Contact;
use App\Models\JournalEntry;
use App\Models\JournalItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PurchaseController extends Controller
{
    /**
     * 1. Daftar Riwayat Pembelian Stok & Hutang ke Supplier
     */
    public function index(Request $request)
    {
        $company = $this->getActiveCompany();

        $query = Purchase::where('company_id', $company->id)->with(['contact', 'paymentMethod', 'items']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('purchase_number', 'like', "%{$search}%")
                  ->orWhereHas('contact', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('payment_status', $request->status);
        }

        $purchases = $query->orderByDesc('date')->orderByDesc('id')->paginate(15)->withQueryString();

        $totalPurchases = Purchase::where('company_id', $company->id)->sum('total_amount');
        $totalDebt = Purchase::where('company_id', $company->id)
            ->whereIn('payment_status', ['unpaid', 'partial'])
            ->selectRaw('SUM(total_amount - paid_amount) as debt')
            ->value('debt') ?? 0;

        $products = Product::where('company_id', $company->id)->where('is_active', true)->get();
        $suppliers = Contact::where('company_id', $company->id)->whereIn('type', ['vendor', 'other'])->get();
        $paymentMethods = PaymentMethod::where('company_id', $company->id)->get();

        return view('purchases.index', compact('company', 'purchases', 'totalPurchases', 'totalDebt', 'products', 'suppliers', 'paymentMethods'));
    }

    /**
     * 2. Simpan Pembelian Stok / Kulakan Baru
     */
    public function store(Request $request)
    {
        $company = $this->getActiveCompany();
        $userId = auth()->id();

        $validated = $request->validate([
            'contact_id' => 'nullable|exists:contacts,id',
            'supplier_name' => 'nullable|string|max:150',
            'supplier_phone' => 'nullable|string|max:50',
            'date' => 'required|date',
            'payment_type' => 'required|string|in:cash,transfer,credit',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.product_name' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_cost' => 'required|numeric|min:0',
            'items.*.unit' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($company, $userId, $validated) {
            $contactId = $validated['contact_id'] ?? null;
            if (!$contactId && !empty($validated['supplier_name'])) {
                $newSupplier = Contact::create([
                    'company_id' => $company->id,
                    'name' => trim($validated['supplier_name']),
                    'phone' => $validated['supplier_phone'] ?? null,
                    'type' => 'vendor',
                ]);
                $contactId = $newSupplier->id;
            }

            $subtotal = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $qty = (float) $item['quantity'];
                $cost = (float) $item['unit_cost'];
                $lineTotal = $qty * $cost;
                $subtotal += $lineTotal;

                $product = !empty($item['product_id'])
                    ? Product::where('company_id', $company->id)->find($item['product_id'])
                    : null;

                $itemsData[] = [
                    'product_id' => $product?->id,
                    'product_name' => $item['product_name'] ?? $product?->name ?? 'Barang',
                    'quantity' => $qty,
                    'unit' => $item['unit'] ?? $product?->unit ?? 'pcs',
                    'unit_cost' => $cost,
                    'subtotal' => $lineTotal,
                ];

                // Tambahkan stok dan update HPP produk jika terhubung ke produk
                if ($product && !$product->is_service) {
                    $product->increment('stock', $qty);
                    if ($cost > 0) {
                        $product->update(['purchase_price' => $cost]);
                    }
                }
            }

            $totalAmount = $subtotal;
            $paymentType = $validated['payment_type'];

            if ($paymentType === 'credit') {
                $paymentStatus = 'unpaid';
                $paidAmount = 0;
            } else {
                $paymentStatus = 'paid';
                $paidAmount = $totalAmount;
            }

            $purchaseNumber = 'PO-' . date('Ymd') . '-' . strtoupper(Str::random(4));
            $purchase = Purchase::create([
                'company_id' => $company->id,
                'purchase_number' => $purchaseNumber,
                'date' => $validated['date'],
                'time' => Carbon::now()->format('H:i:s'),
                'contact_id' => $contactId,
                'payment_method_id' => $validated['payment_method_id'] ?? null,
                'payment_type' => $paymentType,
                'payment_status' => $paymentStatus,
                'due_date' => $paymentType === 'credit' ? ($validated['due_date'] ?? Carbon::parse($validated['date'])->addDays(30)) : null,
                'subtotal' => $subtotal,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'notes' => $validated['notes'] ?? null,
                'created_by' => $userId,
            ]);

            foreach ($itemsData as $row) {
                $row['purchase_id'] = $purchase->id;
                PurchaseItem::create($row);
            }

            // Jurnal Otomatis Pembelian:
            // Debit: Persediaan Barang (1-10200)
            // Kredit: Kas / Bank (jika lunas) ATAU Hutang Usaha (2-20100) (jika tempo)
            $this->createAutomaticAccountingJournal($company, $purchase, $totalAmount, $userId);

            return redirect()->route('purchases.index')->with('success', "Pembelian {$purchase->purchase_number} berhasil dicatat! Stok produk telah bertambah.");
        });
    }

    /**
     * 3. Catat Pelunasan Hutang ke Supplier
     */
    public function payDebt(Request $request, $id)
    {
        $company = $this->getActiveCompany();
        $purchase = Purchase::where('company_id', $company->id)->findOrFail($id);

        if ($purchase->payment_status === 'paid') {
            return back()->with('info', "Pembelian {$purchase->purchase_number} sudah lunas.");
        }

        $validated = $request->validate([
            'paid_amount' => 'required|numeric|min:1',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
        ]);

        $newPaid = $purchase->paid_amount + $validated['paid_amount'];
        $status = $newPaid >= $purchase->total_amount ? 'paid' : 'partial';

        $purchase->update([
            'paid_amount' => min($newPaid, $purchase->total_amount),
            'payment_status' => $status,
            'payment_method_id' => $validated['payment_method_id'] ?? $purchase->payment_method_id,
        ]);

        return redirect()->route('purchases.index')->with('success', "Pelunasan hutang Rp " . number_format($validated['paid_amount'], 0, ',', '.') . " ke supplier berhasil dicatat!");
    }

    private function createAutomaticAccountingJournal($company, Purchase $purchase, float $totalAmount, ?int $userId): void
    {
        if ($totalAmount <= 0) return;

        $settings = $company->settings;

        // Debit: Persediaan Barang Dagang
        $debitAccountId = $settings?->account_inventory_id
            ?? Account::where('company_id', $company->id)->where('category', 'Persediaan')->value('id')
            ?? Account::where('company_id', $company->id)->where('code', 'like', '1-102%')->value('id')
            ?? Account::where('company_id', $company->id)->where('category', 'Beban')->value('id');

        // Kredit: Kas jika tunai / Hutang Usaha jika tempo
        if ($purchase->payment_status === 'paid') {
            $creditAccountId = $purchase->paymentMethod?->account_id
                ?? $settings?->account_cash_drawer_id
                ?? Account::where('company_id', $company->id)->where('category', 'Kas & Bank')->value('id')
                ?? Account::where('company_id', $company->id)->where('code', 'like', '1-100%')->value('id');
        } else {
            $creditAccountId = $settings?->account_payable_id
                ?? Account::where('company_id', $company->id)->where('category', 'Akun Hutang')->value('id')
                ?? Account::where('company_id', $company->id)->where('code', 'like', '2-201%')->value('id');
        }

        if (!$debitAccountId || !$creditAccountId) return;

        $jrnNumber = 'JRN-' . date('Ymd') . '-' . strtoupper(Str::random(5));
        $journalEntry = JournalEntry::create([
            'company_id' => $company->id,
            'entry_number' => $jrnNumber,
            'date' => $purchase->date,
            'time' => $purchase->time,
            'reference_number' => $purchase->purchase_number,
            'description' => "Pembelian / Kulakan Stok #{$purchase->purchase_number}" . ($purchase->contact ? " - {$purchase->contact->name}" : ""),
            'created_by' => $userId,
        ]);

        JournalItem::create([
            'journal_entry_id' => $journalEntry->id,
            'account_id' => $debitAccountId,
            'debit' => $totalAmount,
            'credit' => 0,
            'memo' => "Penambahan Persediaan #{$purchase->purchase_number}",
        ]);

        JournalItem::create([
            'journal_entry_id' => $journalEntry->id,
            'account_id' => $creditAccountId,
            'debit' => 0,
            'credit' => $totalAmount,
            'memo' => ($purchase->payment_status === 'paid' ? "Pengeluaran Kas Pembelian" : "Timbul Hutang Usaha") . " #{$purchase->purchase_number}",
        ]);

        $purchase->update(['journal_entry_id' => $journalEntry->id]);
    }
}

