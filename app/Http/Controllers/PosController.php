<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Contact;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\JournalEntry;
use App\Models\JournalItem;
use App\Models\PaymentMethod;
use App\Models\PosShift;
use App\Models\PosTransaction;
use App\Models\PosTransactionItem;
use App\Models\StockMutation;
use App\Models\Tax;
use App\Models\Warehouse;
use App\Models\WarehouseItemStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    /**
     * Helper resolve akun GL otomatis untuk POS Kasir
     */
    protected function getPosAccounts($company)
    {
        $settings = $company->settings;
        $cId = $company->id;

        $cashAcc = Account::where('company_id', $cId)
            ->where(function ($q) {
                $q->where('category', 'like', '%Kas%')
                  ->orWhere('name', 'like', '%Kas Toko%')
                  ->orWhere('name', 'like', '%Kasir%');
            })->value('id')
            ?? Account::where('company_id', $cId)->where('code', 'like', '1-100%')->value('id');

        $salesAcc = $settings?->account_sales_id
            ?? Account::where('company_id', $cId)->where('category', 'like', '%Pendapatan%')->value('id')
            ?? Account::where('company_id', $cId)->where('code', 'like', '4-%')->value('id');

        $inventoryAcc = $settings?->account_inventory_id
            ?? Account::where('company_id', $cId)->where('category', 'like', '%Persediaan%')->value('id')
            ?? Account::where('company_id', $cId)->where('code', 'like', '1-102%')->value('id');

        $cogsAcc = $settings?->account_cogs_id
            ?? Account::where('company_id', $cId)->where('category', 'like', '%HPP%')->value('id')
            ?? Account::where('company_id', $cId)->where('code', 'like', '5-%')->value('id');

        return [
            'cash' => $cashAcc,
            'sales' => $salesAcc,
            'inventory' => $inventoryAcc,
            'cogs' => $cogsAcc,
        ];
    }

    /**
     * Layar Utama Kasir POS (Fast Touch & Scan Interface)
     */
    public function index(Request $request)
    {
        $company = $this->getActiveCompany();
        $user = auth()->user();

        // 1. Dapatkan Gudang Toko Utama
        $warehouse = Warehouse::where('company_id', $company->id)->where('is_active', true)->first();
        if (!$warehouse) {
            $warehouse = Warehouse::create([
                'company_id' => $company->id,
                'code' => 'GD-PUSAT',
                'name' => 'Toko / Gudang Pusat',
                'is_default' => true,
                'is_active' => true,
            ]);
        }

        // 2. Cek apakah ada shift kasir yang sedang aktif
        $activeShift = PosShift::where('company_id', $company->id)
            ->where('user_id', $user->id)
            ->where('status', 'open')
            ->first();

        // 3. Ambil data master untuk operasional kasir
        $categories = ItemCategory::where('company_id', $company->id)->orderBy('name')->get();
        $taxes = Tax::where('company_id', $company->id)->get();
        $customers = Contact::where('company_id', $company->id)->whereIn('type', ['customer', 'other'])->orderBy('name')->get();
        $paymentMethods = PaymentMethod::where('company_id', $company->id)->get();
        
        $cashAccounts = Account::where('company_id', $company->id)
            ->where(function ($q) {
                $q->where('category', 'like', '%Kas%')
                  ->orWhere('category', 'like', '%Bank%');
            })->orderBy('code')->get();

        // Ambil semua item aktif beserta stok real-time di gudang toko ini
        $items = Item::where('company_id', $company->id)
            ->where('is_active', true)
            ->with(['unit', 'category'])
            ->orderBy('name')
            ->get()
            ->map(function ($item) use ($company, $warehouse) {
                $stock = WarehouseItemStock::where('warehouse_id', $warehouse->id)
                    ->where('item_id', $item->id)
                    ->value('quantity') ?? 0;
                
                return [
                    'id' => $item->id,
                    'code' => $item->code,
                    'barcode' => $item->barcode,
                    'name' => $item->name,
                    'category_id' => $item->category_id,
                    'unit' => $item->unit?->symbol ?? 'Pcs',
                    'selling_price' => (float) $item->selling_price,
                    'cost_price' => (float) $item->cost_price,
                    'type' => $item->type,
                    'stock' => (float) $stock,
                    'image' => $item->image,
                ];
            });

        return view('pos.index', compact(
            'company', 'warehouse', 'activeShift', 'categories', 'items', 'taxes', 'customers', 'paymentMethods', 'cashAccounts'
        ));
    }

    /**
     * Buka Shift Kasir Baru (Input Modal Awal Kasir)
     */
    public function openShift(Request $request)
    {
        $company = $this->getActiveCompany();
        $user = auth()->user();

        $validated = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'opening_cash' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Pastikan tidak ada shift open sebelumnya
        $existing = PosShift::where('company_id', $company->id)
            ->where('user_id', $user->id)
            ->where('status', 'open')
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda masih memiliki sesi shift kasir yang aktif.');
        }

        $shift = PosShift::create([
            'company_id' => $company->id,
            'warehouse_id' => $validated['warehouse_id'],
            'user_id' => $user->id,
            'start_time' => now(),
            'opening_cash' => $validated['opening_cash'],
            'expected_cash' => $validated['opening_cash'],
            'status' => 'open',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('pos.index')->with('success', "Shift kasir berhasil dibuka dengan modal awal Rp " . number_format($shift->opening_cash, 0) . ".");
    }

    /**
     * Tutup Shift Kasir (Rekapitulasi Setoran & Cek Selisih Kas Fisik)
     */
    public function closeShift(Request $request)
    {
        $company = $this->getActiveCompany();
        $user = auth()->user();

        $shift = PosShift::where('company_id', $company->id)
            ->where('user_id', $user->id)
            ->where('status', 'open')
            ->firstOrFail();

        $validated = $request->validate([
            'actual_cash' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Hitung total penjualan tunai selama shift berlangsung
        $cashSales = PosTransaction::where('pos_shift_id', $shift->id)
            ->where('status', 'completed')
            ->where('payment_method', 'cash')
            ->sum('total_amount');

        $expectedCash = (float) $shift->opening_cash + (float) $cashSales;
        $actualCash = (float) $validated['actual_cash'];
        $difference = $actualCash - $expectedCash;

        $shift->update([
            'end_time' => now(),
            'expected_cash' => $expectedCash,
            'actual_cash' => $actualCash,
            'cash_difference' => $difference,
            'status' => 'closed',
            'notes' => $validated['notes'] ?? $shift->notes,
        ]);

        $diffMsg = $difference == 0 ? "Kas klop (tidak ada selisih)." : ($difference > 0 ? "Lebih kas: +Rp " . number_format($difference, 0) : "Kurang kas: -Rp " . number_format(abs($difference), 0));

        return redirect()->route('pos.shifts')->with('success', "Shift kasir berhasil ditutup. Total Kas: Rp " . number_format($actualCash, 0) . " ({$diffMsg})");
    }

    /**
     * Proses Checkout Kasir Seketika (1-Click Instant Accounting & Stock Deduction)
     */
    public function checkout(Request $request)
    {
        $company = $this->getActiveCompany();
        $user = auth()->user();

        $validated = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'customer_id' => 'nullable|exists:contacts,id',
            'payment_method' => 'required|string',
            'account_id' => 'nullable|exists:accounts,id',
            'paid_amount' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'tax_id' => 'nullable|exists:taxes,id',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        // Cek shift kasir aktif
        $activeShift = PosShift::where('company_id', $company->id)
            ->where('user_id', $user->id)
            ->where('status', 'open')
            ->first();

        DB::beginTransaction();
        try {
            $subtotal = 0;
            $totalCogs = 0;
            $itemsData = [];

            foreach ($validated['items'] as $row) {
                $item = Item::where('company_id', $company->id)->findOrFail($row['item_id']);
                $qty = (float) $row['quantity'];
                $price = (float) $row['unit_price'];
                $disc = isset($row['discount_percent']) ? (float) $row['discount_percent'] : 0;
                $lineSubtotal = ($qty * $price) * (1 - ($disc / 100));
                $lineCogs = $qty * (float) $item->cost_price;

                $subtotal += $lineSubtotal;
                $totalCogs += $lineCogs;

                $itemsData[] = [
                    'item' => $item,
                    'item_id' => $item->id,
                    'quantity' => $qty,
                    'cost_price' => (float) $item->cost_price,
                    'unit_price' => $price,
                    'discount_percent' => $disc,
                    'subtotal' => $lineSubtotal,
                    'subtotal_cogs' => $lineCogs,
                    'notes' => $row['notes'] ?? null,
                ];
            }

            $discountAmount = isset($validated['discount_amount']) ? (float) $validated['discount_amount'] : 0;
            $afterDiscount = max(0, $subtotal - $discountAmount);

            $taxAmount = 0;
            $taxAccount = null;
            if (!empty($validated['tax_id'])) {
                $tax = Tax::find($validated['tax_id']);
                if ($tax && $tax->rate > 0) {
                    $taxAmount = $afterDiscount * ((float) $tax->rate / 100);
                    $taxAccount = $tax->account_id 
                        ?? Account::where('company_id', $company->id)->where('code', 'like', '2-20201%')->value('id');
                }
            }

            $totalAmount = $afterDiscount + $taxAmount;
            $paidAmount = (float) $validated['paid_amount'];
            $changeAmount = max(0, $paidAmount - $totalAmount);

            // Validasi uang bayar tidak boleh kurang dari total
            if ($paidAmount < ($totalAmount - 0.01)) {
                return response()->json([
                    'success' => false,
                    'message' => "Uang yang dibayarkan (Rp " . number_format($paidAmount, 0) . ") kurang dari total belanja (Rp " . number_format($totalAmount, 0) . ").",
                ], 422);
            }

            // Generate nomor POS otomatis: POS/YYYYMM/0001
            $prefix = 'POS/' . date('Ym') . '/';
            $countThisMonth = PosTransaction::where('company_id', $company->id)
                ->where('transaction_number', 'like', "{$prefix}%")
                ->count();
            $transactionNumber = $prefix . str_pad($countThisMonth + 1, 4, '0', STR_PAD_LEFT);

            // Resolve akun kas/bank tujuan
            $accounts = $this->getPosAccounts($company);
            $destinationAccount = $validated['account_id'] ?? $accounts['cash'];

            $posTransaction = PosTransaction::create([
                'company_id' => $company->id,
                'pos_shift_id' => $activeShift?->id,
                'warehouse_id' => $validated['warehouse_id'],
                'customer_id' => $validated['customer_id'] ?? null,
                'transaction_number' => $transactionNumber,
                'date' => date('Y-m-d'),
                'time' => now()->toTimeString(),
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'tax_id' => $validated['tax_id'] ?? null,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'total_cogs_amount' => $totalCogs,
                'payment_method' => $validated['payment_method'],
                'account_id' => $destinationAccount,
                'status' => 'completed',
                'created_by' => $user->id,
                'notes' => $validated['notes'] ?? null,
            ]);

            // Simpan detail items, potong stok & catat mutasi kartu stok
            foreach ($itemsData as $rowItem) {
                $posTransaction->items()->create([
                    'item_id' => $rowItem['item_id'],
                    'quantity' => $rowItem['quantity'],
                    'cost_price' => $rowItem['cost_price'],
                    'unit_price' => $rowItem['unit_price'],
                    'discount_percent' => $rowItem['discount_percent'],
                    'subtotal' => $rowItem['subtotal'],
                    'subtotal_cogs' => $rowItem['subtotal_cogs'],
                    'notes' => $rowItem['notes'],
                ]);

                // Potong stok jika tipe item adalah inventory
                if ($rowItem['item']->type === 'inventory') {
                    $stock = WarehouseItemStock::firstOrCreate(
                        ['company_id' => $company->id, 'warehouse_id' => $validated['warehouse_id'], 'item_id' => $rowItem['item_id']],
                        ['quantity' => 0]
                    );
                    $newQty = max(0, (float) $stock->quantity - $rowItem['quantity']);
                    $stock->update(['quantity' => $newQty]);

                    // Catat ke kartu stok mutasi
                    StockMutation::create([
                        'company_id' => $company->id,
                        'item_id' => $rowItem['item_id'],
                        'warehouse_id' => $validated['warehouse_id'],
                        'date' => date('Y-m-d'),
                        'time' => now()->toTimeString(),
                        'type' => 'pos',
                        'reference_number' => $posTransaction->transaction_number,
                        'qty_in' => 0,
                        'qty_out' => $rowItem['quantity'],
                        'balance_qty' => $newQty,
                        'cost_per_unit' => $rowItem['cost_price'],
                        'notes' => "Penjualan Kasir POS {$posTransaction->transaction_number}",
                        'created_by' => $user->id,
                    ]);
                }
            }

            // Update expected_cash pada shift kasir jika pembayaran tunai
            if ($activeShift && $validated['payment_method'] === 'cash') {
                $activeShift->increment('expected_cash', $totalAmount);
            }

            // Jurnal Otomatis Double Entry Komprehensif (Accurate Standard):
            // 1. [D] Kas / Bank Kasir = Sebesar total transaksi yang diterima
            // 2. [K] Pendapatan Penjualan = Sebesar omset penjualan setelah diskon
            // 3. [K] PPN Keluaran = Sebesar pajak (jika ada)
            // 4. [D] Beban Pokok Penjualan (HPP) = Sebesar total HPP item
            // 5. [K] Persediaan Barang = Sebesar total HPP item
            if ($destinationAccount && $accounts['sales']) {
                $entryNumber = 'JV/' . date('Ym') . '/' . str_pad(JournalEntry::where('company_id', $company->id)->count() + 1, 4, '0', STR_PAD_LEFT);
                
                $journal = JournalEntry::create([
                    'company_id' => $company->id,
                    'entry_number' => $entryNumber,
                    'date' => date('Y-m-d'),
                    'time' => now()->toTimeString(),
                    'reference_number' => $posTransaction->transaction_number,
                    'description' => "Penjualan Kasir POS {$posTransaction->transaction_number} (Kas, Omset & HPP)",
                    'created_by' => $user->id,
                ]);

                // [Debit] Kas / Bank
                JournalItem::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $destinationAccount,
                    'debit' => $totalAmount,
                    'credit' => 0,
                    'memo' => "Penerimaan Kasir POS {$posTransaction->transaction_number}",
                ]);

                // [Kredit] Penjualan
                JournalItem::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $accounts['sales'],
                    'debit' => 0,
                    'credit' => $afterDiscount,
                    'memo' => "Pendapatan Penjualan POS {$posTransaction->transaction_number}",
                ]);

                // [Kredit] PPN Keluaran
                if ($taxAmount > 0 && $taxAccount) {
                    JournalItem::create([
                        'journal_entry_id' => $journal->id,
                        'account_id' => $taxAccount,
                        'debit' => 0,
                        'credit' => $taxAmount,
                        'memo' => "PPN Keluaran POS {$posTransaction->transaction_number}",
                    ]);
                }

                // [Debit] HPP & [Kredit] Persediaan jika ada nilai pokok
                if ($totalCogs > 0 && $accounts['cogs'] && $accounts['inventory']) {
                    JournalItem::create([
                        'journal_entry_id' => $journal->id,
                        'account_id' => $accounts['cogs'],
                        'debit' => $totalCogs,
                        'credit' => 0,
                        'memo' => "HPP Penjualan POS {$posTransaction->transaction_number}",
                    ]);

                    JournalItem::create([
                        'journal_entry_id' => $journal->id,
                        'account_id' => $accounts['inventory'],
                        'debit' => 0,
                        'credit' => $totalCogs,
                        'memo' => "Persediaan Berkurang POS {$posTransaction->transaction_number}",
                    ]);
                }

                $posTransaction->update(['journal_entry_id' => $journal->id]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diproses.',
                'transaction_id' => $posTransaction->id,
                'transaction_number' => $posTransaction->transaction_number,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'receipt_url' => route('pos.receipt', $posTransaction->id),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses transaksi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cetak Struk Kasir Thermal (58mm / 80mm format)
     */
    public function receipt(int $id)
    {
        $company = $this->getActiveCompany();
        $transaction = PosTransaction::where('company_id', $company->id)
            ->with(['items.item.unit', 'customer', 'creator', 'warehouse'])
            ->findOrFail($id);

        return view('pos.receipt', compact('company', 'transaction'));
    }

    /**
     * Riwayat Transaksi Kasir POS
     */
    public function history(Request $request)
    {
        $company = $this->getActiveCompany();

        $query = PosTransaction::where('company_id', $company->id)
            ->with(['customer', 'creator', 'items.item', 'shift']);

        if ($request->filled('date')) {
            $query->where('date', $request->date);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transaction_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $transactions = $query->orderBy('date', 'desc')->orderBy('time', 'desc')->paginate(20)->withQueryString();

        $totalSalesToday = PosTransaction::where('company_id', $company->id)
            ->where('date', date('Y-m-d'))
            ->where('status', 'completed')
            ->sum('total_amount');

        $totalTrxToday = PosTransaction::where('company_id', $company->id)
            ->where('date', date('Y-m-d'))
            ->where('status', 'completed')
            ->count();

        return view('pos.history', compact('company', 'transactions', 'totalSalesToday', 'totalTrxToday'));
    }

    /**
     * Riwayat Audit Shift Kasir (Buka/Tutup Kasir)
     */
    public function shifts(Request $request)
    {
        $company = $this->getActiveCompany();

        $shifts = PosShift::where('company_id', $company->id)
            ->with(['user', 'warehouse'])
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('pos.shifts', compact('company', 'shifts'));
    }
}
