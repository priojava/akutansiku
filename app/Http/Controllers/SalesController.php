<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Contact;
use App\Models\JournalEntry;
use App\Models\JournalItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SalesController extends Controller
{
    /**
     * 1. Daftar Riwayat Penjualan & Tagihan Invoice
     */
    public function index(Request $request)
    {
        $company = $this->getActiveCompany();

        $query = Sale::where('company_id', $company->id)->with(['contact', 'paymentMethod', 'items']);

        // Filter Pencarian No Invoice atau Nama Pelanggan
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('contact', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter Status Pembayaran (paid / unpaid / partial)
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('payment_status', $request->status);
        }

        // Filter Tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $sales = $query->orderByDesc('date')->orderByDesc('id')->paginate(15)->withQueryString();

        // Kartu Statistik Ringkasan
        $totalSalesAmount = Sale::where('company_id', $company->id)->sum('total_amount');
        $totalUnpaidAmount = Sale::where('company_id', $company->id)
            ->whereIn('payment_status', ['unpaid', 'partial'])
            ->selectRaw('SUM(total_amount - paid_amount) as unpaid')
            ->value('unpaid') ?? 0;

        $todaySalesAmount = Sale::where('company_id', $company->id)
            ->whereDate('date', Carbon::today())
            ->sum('total_amount');

        $totalTransactions = Sale::where('company_id', $company->id)->count();

        return view('sales.index', compact('company', 'sales', 'totalSalesAmount', 'totalUnpaidAmount', 'todaySalesAmount', 'totalTransactions'));
    }

    /**
     * 2. Point of Sale (POS) & Kasir Cepat
     */
    public function pos(Request $request)
    {
        $company = $this->getActiveCompany();

        $products = Product::where('company_id', $company->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $categories = $products->pluck('category')->filter()->unique()->values();

        $customers = Contact::where('company_id', $company->id)
            ->whereIn('type', ['customer', 'other'])
            ->orderBy('name')
            ->get();

        $paymentMethods = PaymentMethod::where('company_id', $company->id)
            ->orderBy('name')
            ->get();

        $todayInvoicePreview = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        return view('sales.pos', compact('company', 'products', 'categories', 'customers', 'paymentMethods', 'todayInvoicePreview'));
    }

    /**
     * 3. Simpan Transaksi Penjualan & Jurnal Otomatis
     */
    public function store(Request $request)
    {
        $company = $this->getActiveCompany();
        $userId = auth()->id();

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.product_name' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.unit' => 'nullable|string',
            'contact_id' => 'nullable|exists:contacts,id',
            'customer_name' => 'nullable|string|max:150',
            'customer_phone' => 'nullable|string|max:50',
            'payment_type' => 'required|string|in:cash,transfer,qris,credit',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'paid_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($company, $userId, $validated, $request) {
            // 1. Tangani Pelanggan Baru jika ditulis langsung di form kasir
            $contactId = $validated['contact_id'] ?? null;
            if (!$contactId && !empty($validated['customer_name'])) {
                $newCustomer = Contact::create([
                    'company_id' => $company->id,
                    'name' => trim($validated['customer_name']),
                    'phone' => $validated['customer_phone'] ?? null,
                    'type' => 'customer',
                ]);
                $contactId = $newCustomer->id;
            }

            // 2. Hitung Total Item
            $subtotal = 0;
            $itemsData = [];
            $totalCost = 0;

            foreach ($validated['items'] as $item) {
                $qty = (float) $item['quantity'];
                $price = (float) $item['unit_price'];
                $itemSubtotal = $qty * $price;
                $subtotal += $itemSubtotal;

                $product = !empty($item['product_id']) 
                    ? Product::where('company_id', $company->id)->find($item['product_id']) 
                    : null;

                $costPrice = $product ? (float) $product->purchase_price : 0;
                $totalCost += ($costPrice * $qty);

                $itemsData[] = [
                    'product_id' => $product?->id,
                    'product_name' => $item['product_name'] ?? $product?->name ?? 'Produk',
                    'quantity' => $qty,
                    'unit' => $item['unit'] ?? $product?->unit ?? 'pcs',
                    'unit_price' => $price,
                    'cost_price' => $costPrice,
                    'subtotal' => $itemSubtotal,
                ];

                // Kurangi stok jika bukan jasa
                if ($product && !$product->is_service) {
                    $product->decrement('stock', $qty);
                }
            }

            $discount = (float) ($validated['discount_amount'] ?? 0);
            $tax = (float) ($validated['tax_amount'] ?? 0);
            $totalAmount = max(0, $subtotal - $discount + $tax);

            $paymentType = $validated['payment_type'];
            $paidInput = (float) ($validated['paid_amount'] ?? 0);

            if ($paymentType === 'credit') {
                $paymentStatus = 'unpaid';
                $paidAmount = 0;
                $changeAmount = 0;
            } else {
                $paidAmount = $paidInput > 0 ? $paidInput : $totalAmount;
                if ($paidAmount >= $totalAmount) {
                    $paymentStatus = 'paid';
                    $changeAmount = $paidAmount - $totalAmount;
                } else {
                    $paymentStatus = $paidAmount > 0 ? 'partial' : 'unpaid';
                    $changeAmount = 0;
                }
            }

            // 3. Simpan Header Penjualan
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(4));
            $sale = Sale::create([
                'company_id' => $company->id,
                'invoice_number' => $invoiceNumber,
                'date' => Carbon::today(),
                'time' => Carbon::now()->format('H:i:s'),
                'contact_id' => $contactId,
                'payment_method_id' => $validated['payment_method_id'] ?? null,
                'payment_type' => $paymentType,
                'payment_status' => $paymentStatus,
                'due_date' => $paymentType === 'credit' ? ($validated['due_date'] ?? Carbon::now()->addDays(30)) : null,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $tax,
                'total_amount' => $totalAmount,
                'paid_amount' => min($paidAmount, $totalAmount),
                'change_amount' => $changeAmount,
                'notes' => $validated['notes'] ?? null,
                'created_by' => $userId,
            ]);

            // 4. Simpan Detail Item Penjualan
            foreach ($itemsData as $row) {
                $row['sale_id'] = $sale->id;
                SaleItem::create($row);
            }

            // 5. JURNAL OTOMATIS KE BUKU BESAR AKUNTANSI (Double-Entry Bookkeeping)
            $this->createAutomaticAccountingJournal($company, $sale, $totalAmount, $totalCost, $userId);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Transaksi {$sale->invoice_number} berhasil disimpan!",
                    'sale_id' => $sale->id,
                    'invoice_number' => $sale->invoice_number,
                    'total_amount' => $sale->total_amount,
                    'change_amount' => $sale->change_amount,
                    'show_url' => route('sales.show', $sale->id),
                    'thermal_url' => route('sales.thermal', $sale->id),
                ]);
            }

            return redirect()->route('sales.show', $sale->id)->with('success', "Penjualan {$sale->invoice_number} berhasil dicatat!");
        });
    }

    /**
     * 4. Tampilan Faktur Invoice Resmi (Cetak A4 / PDF)
     */
    public function show($id)
    {
        $company = $this->getActiveCompany();
        $sale = Sale::where('company_id', $company->id)->with(['contact', 'paymentMethod', 'items.product', 'creator'])->findOrFail($id);

        return view('sales.show', compact('company', 'sale'));
    }

    /**
     * 5. Cetak Struk Kasir Thermal (58mm / 80mm)
     */
    public function printThermal($id)
    {
        $company = $this->getActiveCompany();
        $sale = Sale::where('company_id', $company->id)->with(['contact', 'paymentMethod', 'items'])->findOrFail($id);

        return view('sales.thermal', compact('company', 'sale'));
    }

    /**
     * 6. Catat Pelunasan Piutang Penjualan Tempo/Kredit
     */
    public function payDebt(Request $request, $id)
    {
        $company = $this->getActiveCompany();
        $sale = Sale::where('company_id', $company->id)->findOrFail($id);

        if ($sale->payment_status === 'paid') {
            return back()->with('info', "Invoice {$sale->invoice_number} sudah lunas.");
        }

        $validated = $request->validate([
            'paid_amount' => 'required|numeric|min:1',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
        ]);

        $newPaid = $sale->paid_amount + $validated['paid_amount'];
        $status = $newPaid >= $sale->total_amount ? 'paid' : 'partial';

        $sale->update([
            'paid_amount' => min($newPaid, $sale->total_amount),
            'payment_status' => $status,
            'payment_method_id' => $validated['payment_method_id'] ?? $sale->payment_method_id,
        ]);

        return redirect()->route('sales.show', $sale->id)->with('success', "Pembayaran piutang Rp " . number_format($validated['paid_amount'], 0, ',', '.') . " berhasil dicatat!");
    }

    /**
     * Helper Membuat Jurnal Otomatis ke Buku Besar
     */
    private function createAutomaticAccountingJournal($company, Sale $sale, float $totalAmount, float $totalCost, ?int $userId): void
    {
        if ($totalAmount <= 0) return;

        $settings = $company->settings;

        // 1. Tentukan Akun Debit (Kas Kasir jika lunas, Piutang Usaha jika tempo)
        if ($sale->payment_status === 'paid') {
            $debitAccountId = $sale->paymentMethod?->account_id 
                ?? $settings?->account_cash_drawer_id
                ?? Account::where('company_id', $company->id)->where('category', 'Kas & Bank')->value('id')
                ?? Account::where('company_id', $company->id)->where('code', 'like', '1-100%')->value('id');
        } else {
            $debitAccountId = $settings?->account_receivable_id
                ?? Account::where('company_id', $company->id)->where('category', 'Akun Piutang')->value('id')
                ?? Account::where('company_id', $company->id)->where('code', 'like', '1-101%')->value('id')
                ?? Account::where('company_id', $company->id)->where('category', 'Kas & Bank')->value('id');
        }

        // 2. Tentukan Akun Kredit (Pendapatan Penjualan)
        $creditAccountId = $settings?->account_sales_id
            ?? Account::where('company_id', $company->id)->where('category', 'Pendapatan')->value('id')
            ?? Account::where('company_id', $company->id)->where('code', 'like', '4-%')->value('id');

        if (!$debitAccountId || !$creditAccountId) {
            return; // Lewati jika akun COA belum siap
        }

        $jrnNumber = 'JRN-' . date('Ymd') . '-' . strtoupper(Str::random(5));
        $journalEntry = JournalEntry::create([
            'company_id' => $company->id,
            'entry_number' => $jrnNumber,
            'date' => $sale->date,
            'time' => $sale->time,
            'reference_number' => $sale->invoice_number,
            'description' => "Penjualan Barang/Jasa Invoice #{$sale->invoice_number}" . ($sale->contact ? " - {$sale->contact->name}" : ""),
            'created_by' => $userId,
        ]);

        // Detail 1: Debit (Kas/Bank atau Piutang)
        JournalItem::create([
            'journal_entry_id' => $journalEntry->id,
            'account_id' => $debitAccountId,
            'debit' => $totalAmount,
            'credit' => 0,
            'memo' => "Penerimaan Penjualan #{$sale->invoice_number}",
        ]);

        // Detail 2: Kredit (Pendapatan Penjualan)
        JournalItem::create([
            'journal_entry_id' => $journalEntry->id,
            'account_id' => $creditAccountId,
            'debit' => 0,
            'credit' => $totalAmount,
            'memo' => "Pendapatan Penjualan #{$sale->invoice_number}",
        ]);

        // 3. Jurnal HPP & Persediaan (jika ada HPP dan akun terkonfigurasi)
        if ($totalCost > 0 && !empty($settings?->account_cogs_id) && !empty($settings?->account_inventory_id)) {
            JournalItem::create([
                'journal_entry_id' => $journalEntry->id,
                'account_id' => $settings->account_cogs_id,
                'debit' => $totalCost,
                'credit' => 0,
                'memo' => "Beban Pokok Penjualan (HPP) #{$sale->invoice_number}",
            ]);

            JournalItem::create([
                'journal_entry_id' => $journalEntry->id,
                'account_id' => $settings->account_inventory_id,
                'debit' => 0,
                'credit' => $totalCost,
                'memo' => "Pengurangan Persediaan Barang #{$sale->invoice_number}",
            ]);
        }

        $sale->update(['journal_entry_id' => $journalEntry->id]);
    }
}

