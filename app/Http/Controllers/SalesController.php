<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Contact;
use App\Models\DeliveryOrder;
use App\Models\DeliveryOrderItem;
use App\Models\Item;
use App\Models\JournalEntry;
use App\Models\JournalItem;
use App\Models\PaymentMethod;
use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\SalesReceipt;
use App\Models\StockMutation;
use App\Models\Tax;
use App\Models\Warehouse;
use App\Models\WarehouseItemStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    /**
     * Helper resolve akun GL otomatis untuk Penjualan
     */
    protected function getSalesAccounts($company)
    {
        $settings = $company->settings;
        $cId = $company->id;

        $receivableAcc = $settings?->account_receivable_id 
            ?? Account::where('company_id', $cId)->where('category', 'like', '%Piutang%')->value('id')
            ?? Account::where('company_id', $cId)->where('code', 'like', '1-101%')->value('id');

        $salesAcc = $settings?->account_sales_id
            ?? Account::where('company_id', $cId)->where('category', 'like', '%Pendapatan%')->value('id')
            ?? Account::where('company_id', $cId)->where('code', 'like', '4-%')->value('id');

        $discountAcc = $settings?->account_sales_discount_id
            ?? Account::where('company_id', $cId)->where('code', 'like', '4-401%')->value('id')
            ?? $salesAcc;

        $inventoryAcc = $settings?->account_inventory_id
            ?? Account::where('company_id', $cId)->where('category', 'like', '%Persediaan%')->value('id')
            ?? Account::where('company_id', $cId)->where('code', 'like', '1-102%')->value('id');

        $cogsAcc = $settings?->account_cogs_id
            ?? Account::where('company_id', $cId)->where('category', 'like', '%HPP%')->value('id')
            ?? Account::where('company_id', $cId)->where('code', 'like', '5-%')->value('id');

        return [
            'receivable' => $receivableAcc,
            'sales' => $salesAcc,
            'discount' => $discountAcc,
            'inventory' => $inventoryAcc,
            'cogs' => $cogsAcc,
        ];
    }

    // =========================================================================
    // 1. PESANAN PENJUALAN (SALES ORDERS - SO)
    // =========================================================================

    public function orders(Request $request)
    {
        $company = $this->getActiveCompany();

        $query = SalesOrder::where('company_id', $company->id)
            ->with(['customer', 'warehouse', 'creator', 'items.item']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('so_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->orderBy('date', 'desc')->orderBy('id', 'desc')->paginate(15)->withQueryString();
        $customers = Contact::where('company_id', $company->id)->whereIn('type', ['customer', 'other'])->orderBy('name')->get();

        // Metrik Ringkasan SO
        $totalOrders = SalesOrder::where('company_id', $company->id)->count();
        $activeOrders = SalesOrder::where('company_id', $company->id)->whereIn('status', ['ordered', 'partially_delivered'])->count();
        $totalOrderValue = SalesOrder::where('company_id', $company->id)->whereIn('status', ['ordered', 'partially_delivered'])->sum('total_amount');

        return view('sales.orders.index', compact(
            'company', 'orders', 'customers', 'totalOrders', 'activeOrders', 'totalOrderValue'
        ));
    }

    public function createOrder(Request $request)
    {
        $company = $this->getActiveCompany();

        $customers = Contact::where('company_id', $company->id)->whereIn('type', ['customer', 'other'])->orderBy('name')->get();
        $warehouses = Warehouse::where('company_id', $company->id)->where('is_active', true)->orderBy('name')->get();
        $taxes = Tax::where('company_id', $company->id)->get();
        $items = Item::where('company_id', $company->id)->where('is_active', true)->with('unit')->orderBy('name')->get();

        // Generate nomor SO otomatis: SO/YYYYMM/0001
        $prefix = 'SO/' . date('Ym') . '/';
        $countThisMonth = SalesOrder::where('company_id', $company->id)
            ->where('so_number', 'like', "{$prefix}%")
            ->count();
        $soNumber = $prefix . str_pad($countThisMonth + 1, 4, '0', STR_PAD_LEFT);

        return view('sales.orders.create', compact(
            'company', 'customers', 'warehouses', 'taxes', 'items', 'soNumber'
        ));
    }

    public function storeOrder(Request $request)
    {
        $company = $this->getActiveCompany();

        $validated = $request->validate([
            'so_number' => 'required|string|max:50',
            'customer_id' => 'required|exists:contacts,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'date' => 'required|date',
            'due_date' => 'nullable|date',
            'tax_id' => 'nullable|exists:taxes,id',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        $exists = SalesOrder::where('company_id', $company->id)
            ->where('so_number', $validated['so_number'])
            ->exists();
        if ($exists) {
            return back()->with('error', "Nomor SO '{$validated['so_number']}' sudah digunakan.")->withInput();
        }

        DB::beginTransaction();
        try {
            $subtotal = 0;
            $itemsData = [];

            foreach ($validated['items'] as $row) {
                $qty = (float) $row['quantity'];
                $price = (float) $row['unit_price'];
                $disc = isset($row['discount_percent']) ? (float) $row['discount_percent'] : 0;
                $rowSub = ($qty * $price) * (1 - ($disc / 100));
                $subtotal += $rowSub;

                $itemsData[] = [
                    'item_id' => $row['item_id'],
                    'quantity' => $qty,
                    'delivered_qty' => 0,
                    'unit_price' => $price,
                    'discount_percent' => $disc,
                    'subtotal' => $rowSub,
                    'notes' => $row['notes'] ?? null,
                ];
            }

            $discountAmount = isset($validated['discount_amount']) ? (float) $validated['discount_amount'] : 0;
            $afterDiscount = max(0, $subtotal - $discountAmount);

            $taxAmount = 0;
            if (!empty($validated['tax_id'])) {
                $tax = Tax::find($validated['tax_id']);
                if ($tax && $tax->rate > 0) {
                    $taxAmount = $afterDiscount * ((float) $tax->rate / 100);
                }
            }

            $totalAmount = $afterDiscount + $taxAmount;

            $order = SalesOrder::create([
                'company_id' => $company->id,
                'customer_id' => $validated['customer_id'],
                'warehouse_id' => $validated['warehouse_id'],
                'so_number' => $validated['so_number'],
                'date' => $validated['date'],
                'due_date' => $validated['due_date'] ?? null,
                'status' => 'ordered',
                'subtotal' => $subtotal,
                'tax_id' => $validated['tax_id'] ?? null,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            foreach ($itemsData as $itemRow) {
                $order->items()->create($itemRow);
            }

            DB::commit();
            return redirect()->route('sales.orders')->with('success', "Pesanan Penjualan {$order->so_number} berhasil dibuat.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat SO: ' . $e->getMessage())->withInput();
        }
    }

    public function showOrder(int $id)
    {
        $company = $this->getActiveCompany();
        $order = SalesOrder::where('company_id', $company->id)
            ->with(['customer', 'warehouse', 'tax', 'creator', 'items.item.unit', 'deliveryOrders.items', 'invoices'])
            ->findOrFail($id);

        return view('sales.orders.show', compact('company', 'order'));
    }

    public function destroyOrder(int $id)
    {
        $company = $this->getActiveCompany();
        $order = SalesOrder::where('company_id', $company->id)->findOrFail($id);

        if ($order->deliveryOrders()->count() > 0 || $order->invoices()->count() > 0) {
            return back()->with('error', "SO {$order->so_number} tidak dapat dihapus karena sudah memiliki surat jalan atau faktur penjualan.");
        }

        $order->items()->delete();
        $order->delete();

        return redirect()->route('sales.orders')->with('success', "SO {$order->so_number} berhasil dihapus.");
    }

    // =========================================================================
    // 2. SURAT JALAN / PENGIRIMAN BARANG (DELIVERY ORDERS - DO)
    // =========================================================================

    public function deliveryOrders(Request $request)
    {
        $company = $this->getActiveCompany();

        $query = DeliveryOrder::where('company_id', $company->id)
            ->with(['customer', 'warehouse', 'salesOrder', 'creator', 'items.item']);

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('do_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $deliveryOrders = $query->orderBy('date', 'desc')->orderBy('id', 'desc')->paginate(15)->withQueryString();
        $customers = Contact::where('company_id', $company->id)->whereIn('type', ['customer', 'other'])->orderBy('name')->get();

        return view('sales.delivery_orders.index', compact('company', 'deliveryOrders', 'customers'));
    }

    public function createDeliveryOrder(Request $request)
    {
        $company = $this->getActiveCompany();

        $soId = $request->input('so_id');
        $selectedSo = $soId ? SalesOrder::where('company_id', $company->id)->with('items.item.unit', 'customer')->find($soId) : null;

        $customers = Contact::where('company_id', $company->id)->whereIn('type', ['customer', 'other'])->orderBy('name')->get();
        $warehouses = Warehouse::where('company_id', $company->id)->where('is_active', true)->orderBy('name')->get();
        $items = Item::where('company_id', $company->id)->where('type', 'inventory')->where('is_active', true)->with('unit')->orderBy('name')->get();
        $openOrders = SalesOrder::where('company_id', $company->id)
            ->whereIn('status', ['ordered', 'partially_delivered'])
            ->with('customer')
            ->orderBy('so_number')
            ->get();

        // Generate nomor DO otomatis: DO/YYYYMM/0001
        $prefix = 'DO/' . date('Ym') . '/';
        $countThisMonth = DeliveryOrder::where('company_id', $company->id)
            ->where('do_number', 'like', "{$prefix}%")
            ->count();
        $doNumber = $prefix . str_pad($countThisMonth + 1, 4, '0', STR_PAD_LEFT);

        return view('sales.delivery_orders.create', compact(
            'company', 'selectedSo', 'customers', 'warehouses', 'items', 'openOrders', 'doNumber'
        ));
    }

    public function storeDeliveryOrder(Request $request)
    {
        $company = $this->getActiveCompany();

        $validated = $request->validate([
            'do_number' => 'required|string|max:50',
            'customer_id' => 'required|exists:contacts,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'date' => 'required|date',
            'shipping_address' => 'nullable|string',
            'sales_order_id' => 'nullable|exists:sales_orders,id',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
        ]);

        $exists = DeliveryOrder::where('company_id', $company->id)
            ->where('do_number', $validated['do_number'])
            ->exists();
        if ($exists) {
            return back()->with('error', "Nomor Surat Jalan '{$validated['do_number']}' sudah digunakan.")->withInput();
        }

        DB::beginTransaction();
        try {
            $totalCogsAmount = 0;
            $itemsData = [];

            foreach ($validated['items'] as $row) {
                $item = Item::where('company_id', $company->id)->findOrFail($row['item_id']);
                $qty = (float) $row['quantity'];
                $cost = (float) $item->cost_price;
                $rowCogs = $qty * $cost;
                $totalCogsAmount += $rowCogs;

                $itemsData[] = [
                    'item_id' => $item->id,
                    'sales_order_item_id' => $row['sales_order_item_id'] ?? null,
                    'quantity' => $qty,
                    'cost_price' => $cost,
                    'subtotal_cogs' => $rowCogs,
                    'notes' => $row['notes'] ?? null,
                ];
            }

            $deliveryOrder = DeliveryOrder::create([
                'company_id' => $company->id,
                'customer_id' => $validated['customer_id'],
                'warehouse_id' => $validated['warehouse_id'],
                'sales_order_id' => $validated['sales_order_id'] ?? null,
                'do_number' => $validated['do_number'],
                'shipping_address' => $validated['shipping_address'] ?? null,
                'date' => $validated['date'],
                'status' => 'delivered',
                'total_cogs_amount' => $totalCogsAmount,
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            // Simpan detail items, kurangi stok gudang & catat mutasi stok
            foreach ($itemsData as $dItem) {
                $deliveryOrder->items()->create($dItem);

                // 1. Kurangi stok gudang
                $stock = WarehouseItemStock::firstOrCreate(
                    ['company_id' => $company->id, 'warehouse_id' => $validated['warehouse_id'], 'item_id' => $dItem['item_id']],
                    ['quantity' => 0]
                );
                $newQty = max(0, (float) $stock->quantity - $dItem['quantity']);
                $stock->update(['quantity' => $newQty]);

                // 2. Catat kartu mutasi stok (Keluar)
                StockMutation::create([
                    'company_id' => $company->id,
                    'item_id' => $dItem['item_id'],
                    'warehouse_id' => $validated['warehouse_id'],
                    'date' => $validated['date'],
                    'time' => now()->toTimeString(),
                    'type' => 'sales',
                    'reference_number' => $deliveryOrder->do_number,
                    'qty_in' => 0,
                    'qty_out' => $dItem['quantity'],
                    'balance_qty' => $newQty,
                    'cost_per_unit' => $dItem['cost_price'],
                    'notes' => "Pengiriman Barang DO {$deliveryOrder->do_number} ke pelanggan",
                    'created_by' => auth()->id(),
                ]);

                // 3. Jika berasal dari SO, update delivered_qty di sales_order_items
                if (!empty($dItem['sales_order_item_id'])) {
                    $soItem = SalesOrderItem::find($dItem['sales_order_item_id']);
                    if ($soItem) {
                        $soItem->increment('delivered_qty', $dItem['quantity']);
                    }
                }
            }

            // Jika berasal dari SO, periksa apakah SO sudah terkirim seluruhnya atau sebagian
            if (!empty($validated['sales_order_id'])) {
                $so = SalesOrder::with('items')->find($validated['sales_order_id']);
                if ($so) {
                    $allDelivered = true;
                    foreach ($so->items as $si) {
                        if ((float) $si->delivered_qty < (float) $si->quantity) {
                            $allDelivered = false;
                            break;
                        }
                    }
                    $so->update(['status' => $allDelivered ? 'delivered' : 'partially_delivered']);
                }
            }

            // 4. Jurnal Otomatis Double-Entry Pengakuan HPP / COGS (Accurate Standard):
            // [D] Beban Pokok Penjualan (HPP / COGS)
            // [K] Persediaan Barang
            if ($totalCogsAmount > 0) {
                $accounts = $this->getSalesAccounts($company);

                if ($accounts['cogs'] && $accounts['inventory']) {
                    $entryNumber = 'JV/' . date('Ym') . '/' . str_pad(JournalEntry::where('company_id', $company->id)->count() + 1, 4, '0', STR_PAD_LEFT);
                    
                    $journal = JournalEntry::create([
                        'company_id' => $company->id,
                        'entry_number' => $entryNumber,
                        'date' => $validated['date'],
                        'time' => now()->toTimeString(),
                        'reference_number' => $deliveryOrder->do_number,
                        'description' => "Pengakuan HPP Surat Jalan {$deliveryOrder->do_number} (Stok Keluar)",
                        'created_by' => auth()->id(),
                    ]);

                    JournalItem::create([
                        'journal_entry_id' => $journal->id,
                        'account_id' => $accounts['cogs'],
                        'debit' => $totalCogsAmount,
                        'credit' => 0,
                        'memo' => "HPP Pengiriman Barang {$deliveryOrder->do_number}",
                    ]);

                    JournalItem::create([
                        'journal_entry_id' => $journal->id,
                        'account_id' => $accounts['inventory'],
                        'debit' => 0,
                        'credit' => $totalCogsAmount,
                        'memo' => "Persediaan Keluar DO {$deliveryOrder->do_number}",
                    ]);

                    $deliveryOrder->update(['journal_entry_id' => $journal->id]);
                }
            }

            DB::commit();
            return redirect()->route('sales.delivery_orders')->with('success', "Surat jalan {$deliveryOrder->do_number} berhasil dibuat & stok barang telah terpotong.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses surat jalan: ' . $e->getMessage())->withInput();
        }
    }

    public function showDeliveryOrder(int $id)
    {
        $company = $this->getActiveCompany();
        $deliveryOrder = DeliveryOrder::where('company_id', $company->id)
            ->with(['customer', 'warehouse', 'salesOrder', 'creator', 'items.item.unit', 'journalEntry.items.account', 'invoices'])
            ->findOrFail($id);

        return view('sales.delivery_orders.show', compact('company', 'deliveryOrder'));
    }

    // =========================================================================
    // 3. FAKTUR PENJUALAN (SALES INVOICES / SI - PIUTANG USAHA)
    // =========================================================================

    public function invoices(Request $request)
    {
        $company = $this->getActiveCompany();

        $query = SalesInvoice::where('company_id', $company->id)
            ->with(['customer', 'warehouse', 'creator', 'items.item']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $invoices = $query->orderBy('date', 'desc')->orderBy('id', 'desc')->paginate(15)->withQueryString();
        $customers = Contact::where('company_id', $company->id)->whereIn('type', ['customer', 'other'])->orderBy('name')->get();

        // Metrik Ringkasan Piutang Usaha (AR)
        $totalInvoices = SalesInvoice::where('company_id', $company->id)->count();
        $unpaidInvoices = SalesInvoice::where('company_id', $company->id)->whereIn('status', ['unpaid', 'partially_paid'])->count();
        $totalReceivableAmount = SalesInvoice::where('company_id', $company->id)->whereIn('status', ['unpaid', 'partially_paid'])->sum('remaining_amount');

        return view('sales.invoices.index', compact(
            'company', 'invoices', 'customers', 'totalInvoices', 'unpaidInvoices', 'totalReceivableAmount'
        ));
    }

    public function createInvoice(Request $request)
    {
        $company = $this->getActiveCompany();

        $doId = $request->input('do_id');
        $selectedDo = $doId ? DeliveryOrder::where('company_id', $company->id)->with('items.item.unit', 'customer')->find($doId) : null;

        $customers = Contact::where('company_id', $company->id)->whereIn('type', ['customer', 'other'])->orderBy('name')->get();
        $warehouses = Warehouse::where('company_id', $company->id)->where('is_active', true)->orderBy('name')->get();
        $taxes = Tax::where('company_id', $company->id)->get();
        $items = Item::where('company_id', $company->id)->where('is_active', true)->with('unit')->orderBy('name')->get();

        // Daftar Surat Jalan DO yang belum difakturkan
        $uninvoicedDos = DeliveryOrder::where('company_id', $company->id)
            ->where('status', 'delivered')
            ->whereDoesntHave('invoices')
            ->with('customer')
            ->orderBy('do_number')
            ->get();

        // Generate nomor Faktur Penjualan otomatis: SI/YYYYMM/0001
        $prefix = 'SI/' . date('Ym') . '/';
        $countThisMonth = SalesInvoice::where('company_id', $company->id)
            ->where('invoice_number', 'like', "{$prefix}%")
            ->count();
        $invoiceNumber = $prefix . str_pad($countThisMonth + 1, 4, '0', STR_PAD_LEFT);

        return view('sales.invoices.create', compact(
            'company', 'selectedDo', 'customers', 'warehouses', 'taxes', 'items', 'uninvoicedDos', 'invoiceNumber'
        ));
    }

    public function storeInvoice(Request $request)
    {
        $company = $this->getActiveCompany();

        $validated = $request->validate([
            'invoice_number' => 'required|string|max:50',
            'customer_id' => 'required|exists:contacts,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'date' => 'required|date',
            'due_date' => 'nullable|date',
            'payment_term' => 'nullable|string|max:50',
            'delivery_order_id' => 'nullable|exists:delivery_orders,id',
            'sales_order_id' => 'nullable|exists:sales_orders,id',
            'tax_id' => 'nullable|exists:taxes,id',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        $exists = SalesInvoice::where('company_id', $company->id)
            ->where('invoice_number', $validated['invoice_number'])
            ->exists();
        if ($exists) {
            return back()->with('error', "Nomor Faktur '{$validated['invoice_number']}' sudah digunakan.")->withInput();
        }

        DB::beginTransaction();
        try {
            $subtotal = 0;
            $itemsData = [];

            foreach ($validated['items'] as $row) {
                $qty = (float) $row['quantity'];
                $price = (float) $row['unit_price'];
                $disc = isset($row['discount_percent']) ? (float) $row['discount_percent'] : 0;
                $rowSub = ($qty * $price) * (1 - ($disc / 100));
                $subtotal += $rowSub;

                $itemsData[] = [
                    'item_id' => $row['item_id'],
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'discount_percent' => $disc,
                    'subtotal' => $rowSub,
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

            $invoice = SalesInvoice::create([
                'company_id' => $company->id,
                'customer_id' => $validated['customer_id'],
                'warehouse_id' => $validated['warehouse_id'],
                'delivery_order_id' => $validated['delivery_order_id'] ?? null,
                'sales_order_id' => $validated['sales_order_id'] ?? null,
                'invoice_number' => $validated['invoice_number'],
                'date' => $validated['date'],
                'due_date' => $validated['due_date'] ?? null,
                'payment_term' => $validated['payment_term'] ?? 'Net 30',
                'status' => 'unpaid',
                'subtotal' => $subtotal,
                'tax_id' => $validated['tax_id'] ?? null,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'paid_amount' => 0,
                'remaining_amount' => $totalAmount,
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            foreach ($itemsData as $itemRow) {
                $invoice->items()->create($itemRow);
            }

            // Jika ditarik dari DO, tandai status DO jadi 'invoiced'
            if (!empty($validated['delivery_order_id'])) {
                DeliveryOrder::where('id', $validated['delivery_order_id'])->update(['status' => 'invoiced']);
            }

            // Jurnal Otomatis Double-Entry Pengakuan Piutang & Penjualan (Accurate Standard):
            // [D] Piutang Usaha (AR) - Sebesar total tagihan
            // [K] Pendapatan Penjualan - Sebesar nilai jual setelah diskon
            // [K] PPN Keluaran - Sebesar nilai pajak (jika ada)
            $accounts = $this->getSalesAccounts($company);

            if ($accounts['receivable'] && $accounts['sales']) {
                $entryNumber = 'JV/' . date('Ym') . '/' . str_pad(JournalEntry::where('company_id', $company->id)->count() + 1, 4, '0', STR_PAD_LEFT);
                
                $journal = JournalEntry::create([
                    'company_id' => $company->id,
                    'entry_number' => $entryNumber,
                    'date' => $validated['date'],
                    'time' => now()->toTimeString(),
                    'reference_number' => $invoice->invoice_number,
                    'description' => "Faktur Penjualan {$invoice->invoice_number} (Pengakuan Piutang & Omset)",
                    'created_by' => auth()->id(),
                ]);

                // Debit: Piutang Usaha (AR)
                JournalItem::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $accounts['receivable'],
                    'debit' => $totalAmount,
                    'credit' => 0,
                    'memo' => "Piutang Usaha Faktur {$invoice->invoice_number}",
                ]);

                // Kredit: Pendapatan Penjualan
                JournalItem::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $accounts['sales'],
                    'debit' => 0,
                    'credit' => $afterDiscount,
                    'memo' => "Pendapatan Penjualan Faktur {$invoice->invoice_number}",
                ]);

                // Kredit: PPN Keluaran jika ada
                if ($taxAmount > 0 && $taxAccount) {
                    JournalItem::create([
                        'journal_entry_id' => $journal->id,
                        'account_id' => $taxAccount,
                        'debit' => 0,
                        'credit' => $taxAmount,
                        'memo' => "PPN Keluaran Faktur {$invoice->invoice_number}",
                    ]);
                }

                $invoice->update(['journal_entry_id' => $journal->id]);
            }

            DB::commit();
            return redirect()->route('sales.invoices')->with('success', "Faktur penjualan {$invoice->invoice_number} berhasil diterbitkan.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses faktur: ' . $e->getMessage())->withInput();
        }
    }

    public function showInvoice(int $id)
    {
        $company = $this->getActiveCompany();
        $invoice = SalesInvoice::where('company_id', $company->id)
            ->with(['customer', 'warehouse', 'deliveryOrder', 'salesOrder', 'creator', 'items.item.unit', 'receipts.paymentMethod', 'receipts.account', 'journalEntry.items.account'])
            ->findOrFail($id);

        $paymentMethods = PaymentMethod::where('company_id', $company->id)->get();
        $cashAccounts = Account::where('company_id', $company->id)
            ->where(function ($q) {
                $q->where('category', 'like', '%Kas%')
                  ->orWhere('category', 'like', '%Bank%');
            })->orderBy('code')->get();

        return view('sales.invoices.show', compact('company', 'invoice', 'paymentMethods', 'cashAccounts'));
    }

    // =========================================================================
    // 4. PENERIMAAN PEMBAYARAN PELANGGAN (SALES RECEIPTS / PELUNASAN PIUTANG)
    // =========================================================================

    public function receipts(Request $request)
    {
        $company = $this->getActiveCompany();

        $query = SalesReceipt::where('company_id', $company->id)
            ->with(['customer', 'invoice', 'paymentMethod', 'account', 'creator']);

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                  ->orWhereHas('invoice', function ($iq) use ($search) {
                      $iq->where('invoice_number', 'like', "%{$search}%");
                  })
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $receipts = $query->orderBy('date', 'desc')->orderBy('id', 'desc')->paginate(15)->withQueryString();
        $customers = Contact::where('company_id', $company->id)->whereIn('type', ['customer', 'other'])->orderBy('name')->get();

        return view('sales.receipts.index', compact('company', 'receipts', 'customers'));
    }

    public function storeReceipt(Request $request)
    {
        $company = $this->getActiveCompany();

        $validated = $request->validate([
            'sales_invoice_id' => 'required|exists:sales_invoices,id',
            'date' => 'required|date',
            'amount_received' => 'required|numeric|min:0.01',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'account_id' => 'required|exists:accounts,id',
            'discount_given' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $invoice = SalesInvoice::where('company_id', $company->id)->findOrFail($validated['sales_invoice_id']);

        $amountReceived = (float) $validated['amount_received'];
        $discountGiven = isset($validated['discount_given']) ? (float) $validated['discount_given'] : 0;
        $totalCoverage = $amountReceived + $discountGiven;

        if ($totalCoverage > (float) $invoice->remaining_amount + 0.01) {
            return back()->with('error', "Nominal pelunasan (Rp " . number_format($totalCoverage, 0) . ") melebihi sisa piutang faktur (Rp " . number_format($invoice->remaining_amount, 0) . ").")->withInput();
        }

        DB::beginTransaction();
        try {
            // Generate nomor penerimaan: CR/YYYYMM/0001
            $prefix = 'CR/' . date('Ym') . '/';
            $countThisMonth = SalesReceipt::where('company_id', $company->id)
                ->where('receipt_number', 'like', "{$prefix}%")
                ->count();
            $receiptNumber = $prefix . str_pad($countThisMonth + 1, 4, '0', STR_PAD_LEFT);

            $receipt = SalesReceipt::create([
                'company_id' => $company->id,
                'customer_id' => $invoice->customer_id,
                'sales_invoice_id' => $invoice->id,
                'receipt_number' => $receiptNumber,
                'date' => $validated['date'],
                'payment_method_id' => $validated['payment_method_id'] ?? null,
                'account_id' => $validated['account_id'],
                'amount_received' => $amountReceived,
                'discount_given' => $discountGiven,
                'notes' => $validated['notes'] ?? "Pelunasan Faktur {$invoice->invoice_number}",
                'created_by' => auth()->id(),
            ]);

            // Update saldo piutang di SalesInvoice
            $newPaid = (float) $invoice->paid_amount + $totalCoverage;
            $newRemaining = max(0, (float) $invoice->total_amount - $newPaid);
            $newStatus = $newRemaining <= 0.01 ? 'paid' : 'partially_paid';

            $invoice->update([
                'paid_amount' => $newPaid,
                'remaining_amount' => $newRemaining,
                'status' => $newStatus,
            ]);

            // Jurnal Otomatis Pelunasan Piutang (Accurate Standard):
            // [D] Kas / Bank (Account Pembayar) - Sebesar uang masuk
            // [D] Potongan Penjualan - Jika ada diskon pelunasan
            // [K] Piutang Usaha (AR) - Sebesar total coverage
            $accounts = $this->getSalesAccounts($company);

            if ($accounts['receivable']) {
                $entryNumber = 'JV/' . date('Ym') . '/' . str_pad(JournalEntry::where('company_id', $company->id)->count() + 1, 4, '0', STR_PAD_LEFT);
                
                $journal = JournalEntry::create([
                    'company_id' => $company->id,
                    'entry_number' => $entryNumber,
                    'date' => $validated['date'],
                    'time' => now()->toTimeString(),
                    'reference_number' => $receipt->receipt_number,
                    'description' => "Penerimaan Pelunasan Piutang {$invoice->invoice_number} ({$receipt->receipt_number})",
                    'created_by' => auth()->id(),
                ]);

                // Debit: Kas / Bank masuk
                JournalItem::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $validated['account_id'],
                    'debit' => $amountReceived,
                    'credit' => 0,
                    'memo' => "Penerimaan Kas/Bank {$receipt->receipt_number}",
                ]);

                // Debit: Potongan Penjualan jika ada
                if ($discountGiven > 0) {
                    JournalItem::create([
                        'journal_entry_id' => $journal->id,
                        'account_id' => $accounts['discount'],
                        'debit' => $discountGiven,
                        'credit' => 0,
                        'memo' => "Potongan Pelunasan Faktur {$invoice->invoice_number}",
                    ]);
                }

                // Kredit: Piutang Usaha berkurang
                JournalItem::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $accounts['receivable'],
                    'debit' => 0,
                    'credit' => $totalCoverage,
                    'memo' => "Pelunasan Piutang Faktur {$invoice->invoice_number}",
                ]);

                $receipt->update(['journal_entry_id' => $journal->id]);
            }

            DB::commit();
            return redirect()->route('sales.invoices.show', $invoice->id)->with('success', "Penerimaan kas {$receipt->receipt_number} berhasil dicatat & saldo piutang diperbarui.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses penerimaan: ' . $e->getMessage())->withInput();
        }
    }
}
