<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Contact;
use App\Models\Item;
use App\Models\JournalEntry;
use App\Models\JournalItem;
use App\Models\PaymentMethod;
use App\Models\PurchaseInvoice;
use App\Models\PurchaseInvoiceItem;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchasePayment;
use App\Models\ReceiveItem;
use App\Models\ReceiveItemItem;
use App\Models\StockMutation;
use App\Models\Tax;
use App\Models\Warehouse;
use App\Models\WarehouseItemStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    /**
     * Helper resolve akun GL otomatis
     */
    protected function getPurchaseAccounts($company)
    {
        $settings = $company->settings;
        $cId = $company->id;

        $inventoryAcc = $settings?->account_inventory_id 
            ?? Account::where('company_id', $cId)->where('category', 'like', '%Persediaan%')->value('id')
            ?? Account::where('company_id', $cId)->where('code', 'like', '1-102%')->value('id');

        $unbilledAcc = $settings?->account_unbilled_purchases_id
            ?? Account::where('company_id', $cId)->where('code', 'like', '2-20101%')->value('id')
            ?? Account::where('company_id', $cId)->where('name', 'like', '%Belum Tertagih%')->value('id')
            ?? Account::where('company_id', $cId)->where('category', 'like', '%Hutang%')->value('id');

        $payableAcc = $settings?->account_payable_id
            ?? Account::where('company_id', $cId)->where('code', 'like', '2-20100%')->value('id')
            ?? Account::where('company_id', $cId)->where('category', 'like', '%Hutang%')->value('id');

        return [
            'inventory' => $inventoryAcc,
            'unbilled' => $unbilledAcc,
            'payable' => $payableAcc,
        ];
    }

    // =========================================================================
    // 1. PESANAN PEMBELIAN (PURCHASE ORDERS - PO)
    // =========================================================================

    public function orders(Request $request)
    {
        $company = $this->getActiveCompany();

        $query = PurchaseOrder::where('company_id', $company->id)
            ->with(['vendor', 'warehouse', 'creator', 'items.item']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('po_number', 'like', "%{$search}%")
                  ->orWhereHas('vendor', function ($vq) use ($search) {
                      $vq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->orderBy('date', 'desc')->orderBy('id', 'desc')->paginate(15)->withQueryString();
        $vendors = Contact::where('company_id', $company->id)->whereIn('type', ['vendor', 'other'])->orderBy('name')->get();

        // Metrik Ringkasan PO
        $totalOrders = PurchaseOrder::where('company_id', $company->id)->count();
        $activeOrders = PurchaseOrder::where('company_id', $company->id)->whereIn('status', ['ordered', 'partially_received'])->count();
        $totalOrderValue = PurchaseOrder::where('company_id', $company->id)->whereIn('status', ['ordered', 'partially_received'])->sum('total_amount');

        return view('purchase.orders.index', compact(
            'company', 'orders', 'vendors', 'totalOrders', 'activeOrders', 'totalOrderValue'
        ));
    }

    public function createOrder(Request $request)
    {
        $company = $this->getActiveCompany();

        $vendors = Contact::where('company_id', $company->id)->whereIn('type', ['vendor', 'other'])->orderBy('name')->get();
        $warehouses = Warehouse::where('company_id', $company->id)->where('is_active', true)->orderBy('name')->get();
        $taxes = Tax::where('company_id', $company->id)->get();
        $items = Item::where('company_id', $company->id)->where('is_active', true)->with('unit')->orderBy('name')->get();

        // Generate nomor PO otomatis: PO/YYYYMM/0001
        $prefix = 'PO/' . date('Ym') . '/';
        $countThisMonth = PurchaseOrder::where('company_id', $company->id)
            ->where('po_number', 'like', "{$prefix}%")
            ->count();
        $poNumber = $prefix . str_pad($countThisMonth + 1, 4, '0', STR_PAD_LEFT);

        return view('purchase.orders.create', compact(
            'company', 'vendors', 'warehouses', 'taxes', 'items', 'poNumber'
        ));
    }

    public function storeOrder(Request $request)
    {
        $company = $this->getActiveCompany();

        $validated = $request->validate([
            'po_number' => 'required|string|max:50',
            'vendor_id' => 'required|exists:contacts,id',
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

        $exists = PurchaseOrder::where('company_id', $company->id)
            ->where('po_number', $validated['po_number'])
            ->exists();
        if ($exists) {
            return back()->with('error', "Nomor PO '{$validated['po_number']}' sudah digunakan.")->withInput();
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
                    'received_qty' => 0,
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

            $order = PurchaseOrder::create([
                'company_id' => $company->id,
                'vendor_id' => $validated['vendor_id'],
                'warehouse_id' => $validated['warehouse_id'],
                'po_number' => $validated['po_number'],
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
            return redirect()->route('purchase.orders')->with('success', "Pesanan Pembelian {$order->po_number} berhasil dibuat.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat PO: ' . $e->getMessage())->withInput();
        }
    }

    public function showOrder(int $id)
    {
        $company = $this->getActiveCompany();
        $order = PurchaseOrder::where('company_id', $company->id)
            ->with(['vendor', 'warehouse', 'tax', 'creator', 'items.item.unit', 'receiveItems.items', 'invoices'])
            ->findOrFail($id);

        return view('purchase.orders.show', compact('company', 'order'));
    }

    public function destroyOrder(int $id)
    {
        $company = $this->getActiveCompany();
        $order = PurchaseOrder::where('company_id', $company->id)->findOrFail($id);

        if ($order->receiveItems()->count() > 0 || $order->invoices()->count() > 0) {
            return back()->with('error', "PO {$order->po_number} tidak dapat dihapus karena sudah memiliki penerimaan barang atau tagihan faktur.");
        }

        $order->items()->delete();
        $order->delete();

        return redirect()->route('purchase.orders')->with('success', "PO {$order->po_number} berhasil dihapus.");
    }

    // =========================================================================
    // 2. PENERIMAAN BARANG GUDANG (RECEIVE ITEMS - RI)
    // =========================================================================

    public function receiveItems(Request $request)
    {
        $company = $this->getActiveCompany();

        $query = ReceiveItem::where('company_id', $company->id)
            ->with(['vendor', 'warehouse', 'purchaseOrder', 'creator', 'items.item']);

        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ri_number', 'like', "%{$search}%")
                  ->orWhere('delivery_order_number', 'like', "%{$search}%")
                  ->orWhereHas('vendor', function ($vq) use ($search) {
                      $vq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $receiveItems = $query->orderBy('date', 'desc')->orderBy('id', 'desc')->paginate(15)->withQueryString();
        $vendors = Contact::where('company_id', $company->id)->whereIn('type', ['vendor', 'other'])->orderBy('name')->get();

        return view('purchase.receive_items.index', compact('company', 'receiveItems', 'vendors'));
    }

    public function createReceiveItem(Request $request)
    {
        $company = $this->getActiveCompany();

        $poId = $request->input('po_id');
        $selectedPo = $poId ? PurchaseOrder::where('company_id', $company->id)->with('items.item.unit')->find($poId) : null;

        $vendors = Contact::where('company_id', $company->id)->whereIn('type', ['vendor', 'other'])->orderBy('name')->get();
        $warehouses = Warehouse::where('company_id', $company->id)->where('is_active', true)->orderBy('name')->get();
        $items = Item::where('company_id', $company->id)->where('type', 'inventory')->where('is_active', true)->with('unit')->orderBy('name')->get();
        $openOrders = PurchaseOrder::where('company_id', $company->id)
            ->whereIn('status', ['ordered', 'partially_received'])
            ->with('vendor')
            ->orderBy('po_number')
            ->get();

        // Generate nomor RI otomatis: RI/YYYYMM/0001
        $prefix = 'RI/' . date('Ym') . '/';
        $countThisMonth = ReceiveItem::where('company_id', $company->id)
            ->where('ri_number', 'like', "{$prefix}%")
            ->count();
        $riNumber = $prefix . str_pad($countThisMonth + 1, 4, '0', STR_PAD_LEFT);

        return view('purchase.receive_items.create', compact(
            'company', 'selectedPo', 'vendors', 'warehouses', 'items', 'openOrders', 'riNumber'
        ));
    }

    public function storeReceiveItem(Request $request)
    {
        $company = $this->getActiveCompany();

        $validated = $request->validate([
            'ri_number' => 'required|string|max:50',
            'vendor_id' => 'required|exists:contacts,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'date' => 'required|date',
            'delivery_order_number' => 'nullable|string|max:100',
            'purchase_order_id' => 'nullable|exists:purchase_orders,id',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.cost_price' => 'nullable|numeric|min:0',
        ]);

        $exists = ReceiveItem::where('company_id', $company->id)
            ->where('ri_number', $validated['ri_number'])
            ->exists();
        if ($exists) {
            return back()->with('error', "Nomor Penerimaan '{$validated['ri_number']}' sudah digunakan.")->withInput();
        }

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            $itemsData = [];

            foreach ($validated['items'] as $row) {
                $item = Item::where('company_id', $company->id)->findOrFail($row['item_id']);
                $qty = (float) $row['quantity'];
                $cost = isset($row['cost_price']) && (float) $row['cost_price'] > 0 
                    ? (float) $row['cost_price'] 
                    : (float) $item->cost_price;
                $rowTotal = $qty * $cost;
                $totalAmount += $rowTotal;

                $itemsData[] = [
                    'item_id' => $item->id,
                    'purchase_order_item_id' => $row['purchase_order_item_id'] ?? null,
                    'quantity' => $qty,
                    'cost_price' => $cost,
                    'subtotal' => $rowTotal,
                    'notes' => $row['notes'] ?? null,
                ];
            }

            $receiveItem = ReceiveItem::create([
                'company_id' => $company->id,
                'vendor_id' => $validated['vendor_id'],
                'warehouse_id' => $validated['warehouse_id'],
                'purchase_order_id' => $validated['purchase_order_id'] ?? null,
                'ri_number' => $validated['ri_number'],
                'delivery_order_number' => $validated['delivery_order_number'] ?? null,
                'date' => $validated['date'],
                'status' => 'received',
                'total_amount' => $totalAmount,
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            // Simpan detail items, update stok gudang & catat mutasi stok
            foreach ($itemsData as $rItem) {
                $receiveItem->items()->create($rItem);

                // 1. Tambah stok gudang
                $stock = WarehouseItemStock::firstOrCreate(
                    ['company_id' => $company->id, 'warehouse_id' => $validated['warehouse_id'], 'item_id' => $rItem['item_id']],
                    ['quantity' => 0]
                );
                $newQty = (float) $stock->quantity + $rItem['quantity'];
                $stock->update(['quantity' => $newQty]);

                // 2. Catat kartu mutasi stok
                StockMutation::create([
                    'company_id' => $company->id,
                    'item_id' => $rItem['item_id'],
                    'warehouse_id' => $validated['warehouse_id'],
                    'date' => $validated['date'],
                    'time' => now()->toTimeString(),
                    'type' => 'purchase',
                    'reference_number' => $receiveItem->ri_number,
                    'qty_in' => $rItem['quantity'],
                    'qty_out' => 0,
                    'balance_qty' => $newQty,
                    'cost_per_unit' => $rItem['cost_price'],
                    'notes' => "Penerimaan Barang RI {$receiveItem->ri_number} dari vendor",
                    'created_by' => auth()->id(),
                ]);

                // 3. Jika berasal dari PO, update received_qty di purchase_order_items
                if (!empty($rItem['purchase_order_item_id'])) {
                    $poItem = PurchaseOrderItem::find($rItem['purchase_order_item_id']);
                    if ($poItem) {
                        $poItem->increment('received_qty', $rItem['quantity']);
                    }
                }
            }

            // Jika berasal dari PO, periksa status PO apakah sudah diterima semua atau sebagian
            if (!empty($validated['purchase_order_id'])) {
                $po = PurchaseOrder::with('items')->find($validated['purchase_order_id']);
                if ($po) {
                    $allReceived = true;
                    foreach ($po->items as $pi) {
                        if ((float) $pi->received_qty < (float) $pi->quantity) {
                            $allReceived = false;
                            break;
                        }
                    }
                    $po->update(['status' => $allReceived ? 'received' : 'partially_received']);
                }
            }

            // 4. Jurnal Otomatis Double-Entry (Accurate Standard):
            // [D] Persediaan Barang
            // [K] Hutang Belum Ditagih (Unbilled Purchases)
            if ($totalAmount > 0) {
                $accounts = $this->getPurchaseAccounts($company);

                if ($accounts['inventory'] && $accounts['unbilled']) {
                    $entryNumber = 'JV/' . date('Ym') . '/' . str_pad(JournalEntry::where('company_id', $company->id)->count() + 1, 4, '0', STR_PAD_LEFT);
                    
                    $journal = JournalEntry::create([
                        'company_id' => $company->id,
                        'entry_number' => $entryNumber,
                        'date' => $validated['date'],
                        'time' => now()->toTimeString(),
                        'reference_number' => $receiveItem->ri_number,
                        'description' => "Penerimaan Barang {$receiveItem->ri_number} (Stok Masuk)",
                        'created_by' => auth()->id(),
                    ]);

                    JournalItem::create([
                        'journal_entry_id' => $journal->id,
                        'account_id' => $accounts['inventory'],
                        'debit' => $totalAmount,
                        'credit' => 0,
                        'memo' => "Persediaan Masuk {$receiveItem->ri_number}",
                    ]);

                    JournalItem::create([
                        'journal_entry_id' => $journal->id,
                        'account_id' => $accounts['unbilled'],
                        'debit' => 0,
                        'credit' => $totalAmount,
                        'memo' => "Hutang Belum Ditagih {$receiveItem->ri_number}",
                    ]);

                    $receiveItem->update(['journal_entry_id' => $journal->id]);
                }
            }

            DB::commit();
            return redirect()->route('purchase.receive_items')->with('success', "Penerimaan barang {$receiveItem->ri_number} berhasil dicatat & stok bertambah.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses penerimaan barang: ' . $e->getMessage())->withInput();
        }
    }

    public function showReceiveItem(int $id)
    {
        $company = $this->getActiveCompany();
        $receiveItem = ReceiveItem::where('company_id', $company->id)
            ->with(['vendor', 'warehouse', 'purchaseOrder', 'creator', 'items.item.unit', 'journalEntry.items.account', 'invoices'])
            ->findOrFail($id);

        return view('purchase.receive_items.show', compact('company', 'receiveItem'));
    }

    // =========================================================================
    // 3. FAKTUR PEMBELIAN (PURCHASE INVOICES / BILLS - PI)
    // =========================================================================

    public function invoices(Request $request)
    {
        $company = $this->getActiveCompany();

        $query = PurchaseInvoice::where('company_id', $company->id)
            ->with(['vendor', 'warehouse', 'creator', 'items.item']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('vendor_invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('vendor', function ($vq) use ($search) {
                      $vq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $invoices = $query->orderBy('date', 'desc')->orderBy('id', 'desc')->paginate(15)->withQueryString();
        $vendors = Contact::where('company_id', $company->id)->whereIn('type', ['vendor', 'other'])->orderBy('name')->get();

        // Metrik Ringkasan Hutang Usaha (AP)
        $totalInvoices = PurchaseInvoice::where('company_id', $company->id)->count();
        $unpaidInvoices = PurchaseInvoice::where('company_id', $company->id)->whereIn('status', ['unpaid', 'partially_paid'])->count();
        $totalPayableAmount = PurchaseInvoice::where('company_id', $company->id)->whereIn('status', ['unpaid', 'partially_paid'])->sum('remaining_amount');

        return view('purchase.invoices.index', compact(
            'company', 'invoices', 'vendors', 'totalInvoices', 'unpaidInvoices', 'totalPayableAmount'
        ));
    }

    public function createInvoice(Request $request)
    {
        $company = $this->getActiveCompany();

        $riId = $request->input('ri_id');
        $selectedRi = $riId ? ReceiveItem::where('company_id', $company->id)->with('items.item.unit', 'vendor')->find($riId) : null;

        $vendors = Contact::where('company_id', $company->id)->whereIn('type', ['vendor', 'other'])->orderBy('name')->get();
        $warehouses = Warehouse::where('company_id', $company->id)->where('is_active', true)->orderBy('name')->get();
        $taxes = Tax::where('company_id', $company->id)->get();
        $items = Item::where('company_id', $company->id)->where('is_active', true)->with('unit')->orderBy('name')->get();

        // Daftar RI yang belum difakturkan
        $uninvoicedRis = ReceiveItem::where('company_id', $company->id)
            ->where('status', 'received')
            ->whereDoesntHave('invoices')
            ->with('vendor')
            ->orderBy('ri_number')
            ->get();

        // Generate nomor Faktur Pembelian otomatis: PI/YYYYMM/0001
        $prefix = 'PI/' . date('Ym') . '/';
        $countThisMonth = PurchaseInvoice::where('company_id', $company->id)
            ->where('invoice_number', 'like', "{$prefix}%")
            ->count();
        $invoiceNumber = $prefix . str_pad($countThisMonth + 1, 4, '0', STR_PAD_LEFT);

        return view('purchase.invoices.create', compact(
            'company', 'selectedRi', 'vendors', 'warehouses', 'taxes', 'items', 'uninvoicedRis', 'invoiceNumber'
        ));
    }

    public function storeInvoice(Request $request)
    {
        $company = $this->getActiveCompany();

        $validated = $request->validate([
            'invoice_number' => 'required|string|max:50',
            'vendor_invoice_number' => 'nullable|string|max:100',
            'vendor_id' => 'required|exists:contacts,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'date' => 'required|date',
            'due_date' => 'nullable|date',
            'payment_term' => 'nullable|string|max:50',
            'receive_item_id' => 'nullable|exists:receive_items,id',
            'purchase_order_id' => 'nullable|exists:purchase_orders,id',
            'tax_id' => 'nullable|exists:taxes,id',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        $exists = PurchaseInvoice::where('company_id', $company->id)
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
                        ?? Account::where('company_id', $company->id)->where('code', 'like', '1-10401%')->value('id');
                }
            }

            $totalAmount = $afterDiscount + $taxAmount;

            $invoice = PurchaseInvoice::create([
                'company_id' => $company->id,
                'vendor_id' => $validated['vendor_id'],
                'warehouse_id' => $validated['warehouse_id'],
                'receive_item_id' => $validated['receive_item_id'] ?? null,
                'purchase_order_id' => $validated['purchase_order_id'] ?? null,
                'invoice_number' => $validated['invoice_number'],
                'vendor_invoice_number' => $validated['vendor_invoice_number'] ?? null,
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

            // Jika ada referensi RI, update status RI menjadi 'invoiced'
            if (!empty($validated['receive_item_id'])) {
                ReceiveItem::where('id', $validated['receive_item_id'])->update(['status' => 'invoiced']);
            }

            // Jurnal Otomatis Double-Entry (Accurate Standard):
            // 1. Jika berasal dari Penerimaan Barang (RI):
            //    [D] Hutang Belum Ditagih (Unbilled Purchases)
            //    [D] PPN Masukan (Klaim Pajak Masukan jika ada)
            //    [K] Hutang Usaha (Accounts Payable)
            // 2. Jika faktur langsung tanpa RI sebelumnya:
            //    [D] Persediaan Barang
            //    [D] PPN Masukan
            //    [K] Hutang Usaha
            $accounts = $this->getPurchaseAccounts($company);

            if ($accounts['payable']) {
                $entryNumber = 'JV/' . date('Ym') . '/' . str_pad(JournalEntry::where('company_id', $company->id)->count() + 1, 4, '0', STR_PAD_LEFT);
                
                $journal = JournalEntry::create([
                    'company_id' => $company->id,
                    'entry_number' => $entryNumber,
                    'date' => $validated['date'],
                    'time' => now()->toTimeString(),
                    'reference_number' => $invoice->invoice_number,
                    'description' => "Faktur Tagihan Pembelian {$invoice->invoice_number} (Hutang Usaha)",
                    'created_by' => auth()->id(),
                ]);

                // Sisi Debit:
                $debitAcc = !empty($validated['receive_item_id']) ? $accounts['unbilled'] : $accounts['inventory'];

                JournalItem::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $debitAcc,
                    'debit' => $afterDiscount,
                    'credit' => 0,
                    'memo' => !empty($validated['receive_item_id']) ? "Pelunasan Hutang Belum Ditagih {$invoice->invoice_number}" : "Persediaan Pembelian Langsung {$invoice->invoice_number}",
                ]);

                if ($taxAmount > 0 && $taxAccount) {
                    JournalItem::create([
                        'journal_entry_id' => $journal->id,
                        'account_id' => $taxAccount,
                        'debit' => $taxAmount,
                        'credit' => 0,
                        'memo' => "PPN Masukan Faktur {$invoice->invoice_number}",
                    ]);
                }

                // Sisi Kredit: Hutang Usaha (AP)
                JournalItem::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $accounts['payable'],
                    'debit' => 0,
                    'credit' => $totalAmount,
                    'memo' => "Hutang Usaha Faktur {$invoice->invoice_number}",
                ]);

                $invoice->update(['journal_entry_id' => $journal->id]);
            }

            DB::commit();
            return redirect()->route('purchase.invoices')->with('success', "Faktur pembelian {$invoice->invoice_number} berhasil dicatat & hutang diakui.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses faktur: ' . $e->getMessage())->withInput();
        }
    }

    public function showInvoice(int $id)
    {
        $company = $this->getActiveCompany();
        $invoice = PurchaseInvoice::where('company_id', $company->id)
            ->with(['vendor', 'warehouse', 'receiveItem', 'purchaseOrder', 'creator', 'items.item.unit', 'payments.paymentMethod', 'payments.account', 'journalEntry.items.account'])
            ->findOrFail($id);

        $paymentMethods = PaymentMethod::where('company_id', $company->id)->get();
        $cashAccounts = Account::where('company_id', $company->id)
            ->where(function ($q) {
                $q->where('category', 'like', '%Kas%')
                  ->orWhere('category', 'like', '%Bank%');
            })->orderBy('code')->get();

        return view('purchase.invoices.show', compact('company', 'invoice', 'paymentMethods', 'cashAccounts'));
    }

    // =========================================================================
    // 4. PEMBAYARAN PEMBELIAN (PELUNASAN HUTANG VENDOR)
    // =========================================================================

    public function payments(Request $request)
    {
        $company = $this->getActiveCompany();

        $query = PurchasePayment::where('company_id', $company->id)
            ->with(['vendor', 'invoice', 'paymentMethod', 'account', 'creator']);

        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('payment_number', 'like', "%{$search}%")
                  ->orWhereHas('invoice', function ($iq) use ($search) {
                      $iq->where('invoice_number', 'like', "%{$search}%");
                  })
                  ->orWhereHas('vendor', function ($vq) use ($search) {
                      $vq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $payments = $query->orderBy('date', 'desc')->orderBy('id', 'desc')->paginate(15)->withQueryString();
        $vendors = Contact::where('company_id', $company->id)->whereIn('type', ['vendor', 'other'])->orderBy('name')->get();

        return view('purchase.payments.index', compact('company', 'payments', 'vendors'));
    }

    public function storePayment(Request $request)
    {
        $company = $this->getActiveCompany();

        $validated = $request->validate([
            'purchase_invoice_id' => 'required|exists:purchase_invoices,id',
            'date' => 'required|date',
            'amount_paid' => 'required|numeric|min:0.01',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'account_id' => 'required|exists:accounts,id',
            'discount_taken' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $invoice = PurchaseInvoice::where('company_id', $company->id)->findOrFail($validated['purchase_invoice_id']);

        $amountPaid = (float) $validated['amount_paid'];
        $discountTaken = isset($validated['discount_taken']) ? (float) $validated['discount_taken'] : 0;
        $totalCoverage = $amountPaid + $discountTaken;

        if ($totalCoverage > (float) $invoice->remaining_amount + 0.01) {
            return back()->with('error', "Nominal pembayaran (Rp " . number_format($totalCoverage, 0) . ") melebihi sisa hutang faktur (Rp " . number_format($invoice->remaining_amount, 0) . ").")->withInput();
        }

        DB::beginTransaction();
        try {
            // Generate nomor pelunasan: PAY/YYYYMM/0001
            $prefix = 'PAY/' . date('Ym') . '/';
            $countThisMonth = PurchasePayment::where('company_id', $company->id)
                ->where('payment_number', 'like', "{$prefix}%")
                ->count();
            $paymentNumber = $prefix . str_pad($countThisMonth + 1, 4, '0', STR_PAD_LEFT);

            $payment = PurchasePayment::create([
                'company_id' => $company->id,
                'vendor_id' => $invoice->vendor_id,
                'purchase_invoice_id' => $invoice->id,
                'payment_number' => $paymentNumber,
                'date' => $validated['date'],
                'payment_method_id' => $validated['payment_method_id'] ?? null,
                'account_id' => $validated['account_id'],
                'amount_paid' => $amountPaid,
                'discount_taken' => $discountTaken,
                'notes' => $validated['notes'] ?? "Pelunasan Faktur {$invoice->invoice_number}",
                'created_by' => auth()->id(),
            ]);

            // Update saldo hutang di PurchaseInvoice
            $newPaid = (float) $invoice->paid_amount + $totalCoverage;
            $newRemaining = max(0, (float) $invoice->total_amount - $newPaid);
            $newStatus = $newRemaining <= 0.01 ? 'paid' : 'partially_paid';

            $invoice->update([
                'paid_amount' => $newPaid,
                'remaining_amount' => $newRemaining,
                'status' => $newStatus,
            ]);

            // Jurnal Otomatis Double-Entry (Pelunasan Hutang):
            // [D] Hutang Usaha (AP) - Sebesar total coverage (bayar + diskon)
            // [K] Kas / Bank (Account Pembayar) - Sebesar uang keluar
            // [K] Potongan Pembelian (jika ada diskon pelunasan)
            $accounts = $this->getPurchaseAccounts($company);

            if ($accounts['payable']) {
                $entryNumber = 'JV/' . date('Ym') . '/' . str_pad(JournalEntry::where('company_id', $company->id)->count() + 1, 4, '0', STR_PAD_LEFT);
                
                $journal = JournalEntry::create([
                    'company_id' => $company->id,
                    'entry_number' => $entryNumber,
                    'date' => $validated['date'],
                    'time' => now()->toTimeString(),
                    'reference_number' => $payment->payment_number,
                    'description' => "Pelunasan Hutang Vendor {$invoice->invoice_number} ({$payment->payment_number})",
                    'created_by' => auth()->id(),
                ]);

                // Debit: Hutang Usaha berkurang
                JournalItem::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $accounts['payable'],
                    'debit' => $totalCoverage,
                    'credit' => 0,
                    'memo' => "Pelunasan Hutang Faktur {$invoice->invoice_number}",
                ]);

                // Kredit: Kas / Bank keluar
                JournalItem::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $validated['account_id'],
                    'debit' => 0,
                    'credit' => $amountPaid,
                    'memo' => "Pembayaran Kas/Bank {$payment->payment_number}",
                ]);

                // Kredit: Potongan Pembelian jika ada
                if ($discountTaken > 0) {
                    $discAcc = Account::where('company_id', $company->id)->where('code', 'like', '5-50100%')->value('id')
                        ?? $accounts['payable'];
                    JournalItem::create([
                        'journal_entry_id' => $journal->id,
                        'account_id' => $discAcc,
                        'debit' => 0,
                        'credit' => $discountTaken,
                        'memo' => "Potongan Pelunasan Cepat Faktur {$invoice->invoice_number}",
                    ]);
                }

                $payment->update(['journal_entry_id' => $journal->id]);
            }

            DB::commit();
            return redirect()->route('purchase.invoices.show', $invoice->id)->with('success', "Pembayaran {$payment->payment_number} berhasil dicatat & saldo hutang diperbarui.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage())->withInput();
        }
    }
}
