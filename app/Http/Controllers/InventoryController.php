<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\ItemUnit;
use App\Models\JournalEntry;
use App\Models\JournalItem;
use App\Models\StockAdjustment;
use App\Models\StockAdjustmentItem;
use App\Models\StockMutation;
use App\Models\Warehouse;
use App\Models\WarehouseItemStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    /**
     * Memastikan data master dasar (Gudang Utama, Satuan, Kategori) tersedia untuk perusahaan
     */
    protected function ensureDefaultInventoryData($companyId): void
    {
        // 1. Gudang Utama Default
        if (Warehouse::where('company_id', $companyId)->count() === 0) {
            Warehouse::create([
                'company_id' => $companyId,
                'code' => 'G-UTAMA',
                'name' => 'Gudang Utama',
                'address' => 'Kantor / Gudang Pusat',
                'is_default' => true,
                'is_active' => true,
            ]);
        }

        // 2. Satuan Standar
        if (ItemUnit::where('company_id', $companyId)->count() === 0) {
            $units = [
                ['name' => 'Pieces', 'symbol' => 'Pcs'],
                ['name' => 'Box / Dus', 'symbol' => 'Box'],
                ['name' => 'Kilogram', 'symbol' => 'Kg'],
                ['name' => 'Pack', 'symbol' => 'Pack'],
                ['name' => 'Unit', 'symbol' => 'Unit'],
            ];
            foreach ($units as $u) {
                ItemUnit::create(array_merge($u, ['company_id' => $companyId]));
            }
        }

        // 3. Kategori Standar
        if (ItemCategory::where('company_id', $companyId)->count() === 0) {
            ItemCategory::create([
                'company_id' => $companyId,
                'name' => 'Umum',
                'code' => 'UMUM',
                'description' => 'Kategori produk umum',
            ]);
        }
    }

    /**
     * Daftar Master Barang & Jasa
     */
    public function items(Request $request)
    {
        $company = $this->getActiveCompany();
        $this->ensureDefaultInventoryData($company->id);

        $query = Item::where('company_id', $company->id)
            ->with(['category', 'unit', 'stocks.warehouse']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $items = $query->orderBy('name')->paginate(20)->withQueryString();

        // Kategori, Satuan, Gudang, dan Akun untuk modal tambah/edit
        $categories = ItemCategory::where('company_id', $company->id)->orderBy('name')->get();
        $units = ItemUnit::where('company_id', $company->id)->orderBy('name')->get();
        $warehouses = Warehouse::where('company_id', $company->id)->where('is_active', true)->orderBy('name')->get();

        // Akun-akun GL terkait untuk dropdown pemetaan akun
        $inventoryAccounts = Account::where('company_id', $company->id)
            ->where(function ($q) {
                $q->where('category', 'like', '%Persediaan%')
                  ->orWhere('category', 'like', '%Harta Lancar%');
            })->orderBy('code')->get();

        $cogsAccounts = Account::where('company_id', $company->id)
            ->where('category', 'like', '%HPP%')
            ->orderBy('code')->get();

        $salesAccounts = Account::where('company_id', $company->id)
            ->where('category', 'like', '%Pendapatan%')
            ->orderBy('code')->get();

        // Ringkasan Statistik
        $allItems = Item::where('company_id', $company->id)->with('stocks')->get();
        $totalItems = $allItems->count();
        $totalInventoryItems = $allItems->where('type', 'inventory')->count();
        
        $totalStockValue = 0;
        $lowStockCount = 0;
        foreach ($allItems as $itm) {
            if ($itm->type === 'inventory') {
                $stockQty = $itm->stocks->sum('quantity');
                $totalStockValue += ($stockQty * (float) $itm->cost_price);
                if ($itm->min_stock > 0 && $stockQty <= $itm->min_stock) {
                    $lowStockCount++;
                }
            }
        }

        return view('inventory.items.index', compact(
            'company', 'items', 'categories', 'units', 'warehouses',
            'inventoryAccounts', 'cogsAccounts', 'salesAccounts',
            'totalItems', 'totalInventoryItems', 'totalStockValue', 'lowStockCount'
        ));
    }

    /**
     * Simpan Master Barang Baru
     */
    public function storeItem(Request $request)
    {
        $company = $this->getActiveCompany();

        $validated = $request->validate([
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:200',
            'barcode' => 'nullable|string|max:100',
            'type' => 'required|in:inventory,non_inventory,service',
            'category_id' => 'nullable|exists:item_categories,id',
            'unit_id' => 'nullable|exists:item_units,id',
            'cost_price' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'min_stock' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'account_inventory_id' => 'nullable|exists:accounts,id',
            'account_cogs_id' => 'nullable|exists:accounts,id',
            'account_sales_id' => 'nullable|exists:accounts,id',
            // Saldo Awal (Opsional saat buat baru)
            'initial_stock' => 'nullable|numeric|min:0',
            'warehouse_id' => 'nullable|exists:warehouses,id',
        ]);

        // Cek duplikasi kode SKU dalam satu company
        $exists = Item::where('company_id', $company->id)->where('code', $validated['code'])->exists();
        if ($exists) {
            return back()->with('error', "Kode SKU '{$validated['code']}' sudah digunakan.")->withInput();
        }

        DB::beginTransaction();
        try {
            $item = Item::create([
                'company_id' => $company->id,
                'category_id' => $validated['category_id'] ?? null,
                'unit_id' => $validated['unit_id'] ?? null,
                'code' => strtoupper(trim($validated['code'])),
                'barcode' => $validated['barcode'] ? trim($validated['barcode']) : null,
                'name' => trim($validated['name']),
                'type' => $validated['type'],
                'cost_price' => $validated['cost_price'] ?? 0,
                'selling_price' => $validated['selling_price'] ?? 0,
                'min_stock' => $validated['min_stock'] ?? 0,
                'description' => $validated['description'] ?? null,
                'account_inventory_id' => $validated['account_inventory_id'] ?? null,
                'account_cogs_id' => $validated['account_cogs_id'] ?? null,
                'account_sales_id' => $validated['account_sales_id'] ?? null,
                'is_active' => true,
            ]);

            // Jika ada saldo awal stok untuk barang tipe persediaan
            if ($item->type === 'inventory' && !empty($validated['initial_stock']) && (float) $validated['initial_stock'] > 0) {
                $whId = $validated['warehouse_id'] ?? Warehouse::where('company_id', $company->id)->where('is_default', true)->value('id');
                if (!$whId) {
                    $whId = Warehouse::where('company_id', $company->id)->first()->id;
                }

                $qty = (float) $validated['initial_stock'];

                // Buat record saldo stok gudang
                WarehouseItemStock::updateOrCreate(
                    ['company_id' => $company->id, 'warehouse_id' => $whId, 'item_id' => $item->id],
                    ['quantity' => $qty]
                );

                // Catat mutasi stok saldo awal
                StockMutation::create([
                    'company_id' => $company->id,
                    'item_id' => $item->id,
                    'warehouse_id' => $whId,
                    'date' => now()->toDateString(),
                    'time' => now()->toTimeString(),
                    'type' => 'initial',
                    'reference_number' => 'INIT-' . $item->code,
                    'qty_in' => $qty,
                    'qty_out' => 0,
                    'balance_qty' => $qty,
                    'cost_per_unit' => $item->cost_price,
                    'notes' => 'Saldo awal barang saat registrasi produk',
                    'created_by' => auth()->id(),
                ]);
            }

            DB::commit();
            return redirect()->route('inventory.items')->with('success', "Barang '{$item->name}' berhasil ditambahkan.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menambahkan barang: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Update Master Barang
     */
    public function updateItem(Request $request, int $id)
    {
        $company = $this->getActiveCompany();
        $item = Item::where('company_id', $company->id)->findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:200',
            'barcode' => 'nullable|string|max:100',
            'type' => 'required|in:inventory,non_inventory,service',
            'category_id' => 'nullable|exists:item_categories,id',
            'unit_id' => 'nullable|exists:item_units,id',
            'cost_price' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'min_stock' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'account_inventory_id' => 'nullable|exists:accounts,id',
            'account_cogs_id' => 'nullable|exists:accounts,id',
            'account_sales_id' => 'nullable|exists:accounts,id',
        ]);

        $exists = Item::where('company_id', $company->id)
            ->where('code', $validated['code'])
            ->where('id', '!=', $item->id)
            ->exists();
        if ($exists) {
            return back()->with('error', "Kode SKU '{$validated['code']}' sudah digunakan barang lain.")->withInput();
        }

        $item->update([
            'category_id' => $validated['category_id'] ?? null,
            'unit_id' => $validated['unit_id'] ?? null,
            'code' => strtoupper(trim($validated['code'])),
            'barcode' => $validated['barcode'] ? trim($validated['barcode']) : null,
            'name' => trim($validated['name']),
            'type' => $validated['type'],
            'cost_price' => $validated['cost_price'] ?? 0,
            'selling_price' => $validated['selling_price'] ?? 0,
            'min_stock' => $validated['min_stock'] ?? 0,
            'description' => $validated['description'] ?? null,
            'account_inventory_id' => $validated['account_inventory_id'] ?? null,
            'account_cogs_id' => $validated['account_cogs_id'] ?? null,
            'account_sales_id' => $validated['account_sales_id'] ?? null,
        ]);

        return redirect()->route('inventory.items')->with('success', "Barang '{$item->name}' berhasil diperbarui.");
    }

    /**
     * Hapus Barang
     */
    public function destroyItem(int $id)
    {
        $company = $this->getActiveCompany();
        $item = Item::where('company_id', $company->id)->findOrFail($id);

        // Jika sudah ada riwayat mutasi stok, jangan dihapus sembarangan
        if ($item->mutations()->count() > 0) {
            return back()->with('error', "Barang '{$item->name}' memiliki riwayat transaksi/mutasi stok dan tidak dapat dihapus. Anda dapat menonaktifkannya.");
        }

        $name = $item->name;
        $item->stocks()->delete();
        $item->delete();

        return redirect()->route('inventory.items')->with('success', "Barang '{$name}' berhasil dihapus.");
    }

    /**
     * Toggle status aktif barang
     */
    public function toggleActiveItem(int $id)
    {
        $company = $this->getActiveCompany();
        $item = Item::where('company_id', $company->id)->findOrFail($id);
        $item->update(['is_active' => !$item->is_active]);

        $status = $item->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Barang '{$item->name}' berhasil {$status}.");
    }

    /**
     * Kategori Barang
     */
    public function categories(Request $request)
    {
        $company = $this->getActiveCompany();
        $this->ensureDefaultInventoryData($company->id);

        $categories = ItemCategory::where('company_id', $company->id)
            ->withCount('items')
            ->orderBy('name')
            ->get();

        return view('inventory.categories.index', compact('company', 'categories'));
    }

    public function storeCategory(Request $request)
    {
        $company = $this->getActiveCompany();
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:30',
            'description' => 'nullable|string',
        ]);

        ItemCategory::create([
            'company_id' => $company->id,
            'name' => trim($validated['name']),
            'code' => $validated['code'] ? strtoupper(trim($validated['code'])) : null,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('inventory.categories')->with('success', 'Kategori barang berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, int $id)
    {
        $company = $this->getActiveCompany();
        $category = ItemCategory::where('company_id', $company->id)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:30',
            'description' => 'nullable|string',
        ]);

        $category->update([
            'name' => trim($validated['name']),
            'code' => $validated['code'] ? strtoupper(trim($validated['code'])) : null,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('inventory.categories')->with('success', 'Kategori barang berhasil diperbarui.');
    }

    public function destroyCategory(int $id)
    {
        $company = $this->getActiveCompany();
        $category = ItemCategory::where('company_id', $company->id)->withCount('items')->findOrFail($id);

        if ($category->items_count > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh barang.');
        }

        $category->delete();
        return redirect()->route('inventory.categories')->with('success', 'Kategori barang berhasil dihapus.');
    }

    /**
     * Satuan Barang (UOM)
     */
    public function units(Request $request)
    {
        $company = $this->getActiveCompany();
        $this->ensureDefaultInventoryData($company->id);

        $units = ItemUnit::where('company_id', $company->id)
            ->withCount('items')
            ->orderBy('name')
            ->get();

        return view('inventory.units.index', compact('company', 'units'));
    }

    public function storeUnit(Request $request)
    {
        $company = $this->getActiveCompany();
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'symbol' => 'required|string|max:20',
        ]);

        ItemUnit::create([
            'company_id' => $company->id,
            'name' => trim($validated['name']),
            'symbol' => trim($validated['symbol']),
        ]);

        return redirect()->route('inventory.units')->with('success', 'Satuan barang berhasil ditambahkan.');
    }

    public function updateUnit(Request $request, int $id)
    {
        $company = $this->getActiveCompany();
        $unit = ItemUnit::where('company_id', $company->id)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'symbol' => 'required|string|max:20',
        ]);

        $unit->update([
            'name' => trim($validated['name']),
            'symbol' => trim($validated['symbol']),
        ]);

        return redirect()->route('inventory.units')->with('success', 'Satuan barang berhasil diperbarui.');
    }

    public function destroyUnit(int $id)
    {
        $company = $this->getActiveCompany();
        $unit = ItemUnit::where('company_id', $company->id)->withCount('items')->findOrFail($id);

        if ($unit->items_count > 0) {
            return back()->with('error', 'Satuan tidak dapat dihapus karena masih digunakan oleh barang.');
        }

        $unit->delete();
        return redirect()->route('inventory.units')->with('success', 'Satuan barang berhasil dihapus.');
    }

    /**
     * Multi-Gudang (Warehouses)
     */
    public function warehouses(Request $request)
    {
        $company = $this->getActiveCompany();
        $this->ensureDefaultInventoryData($company->id);

        $warehouses = Warehouse::where('company_id', $company->id)
            ->withCount(['itemStocks as items_count' => function ($q) {
                $q->where('quantity', '>', 0);
            }])
            ->orderBy('is_default', 'desc')
            ->orderBy('name')
            ->get();

        return view('inventory.warehouses.index', compact('company', 'warehouses'));
    }

    public function storeWarehouse(Request $request)
    {
        $company = $this->getActiveCompany();
        $validated = $request->validate([
            'code' => 'required|string|max:30',
            'name' => 'required|string|max:100',
            'address' => 'nullable|string',
            'is_default' => 'nullable|boolean',
        ]);

        $exists = Warehouse::where('company_id', $company->id)->where('code', $validated['code'])->exists();
        if ($exists) {
            return back()->with('error', "Kode gudang '{$validated['code']}' sudah digunakan.")->withInput();
        }

        if (!empty($validated['is_default'])) {
            Warehouse::where('company_id', $company->id)->update(['is_default' => false]);
        }

        Warehouse::create([
            'company_id' => $company->id,
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'address' => $validated['address'] ?? null,
            'is_default' => !empty($validated['is_default']),
            'is_active' => true,
        ]);

        return redirect()->route('inventory.warehouses')->with('success', 'Gudang berhasil ditambahkan.');
    }

    public function updateWarehouse(Request $request, int $id)
    {
        $company = $this->getActiveCompany();
        $warehouse = Warehouse::where('company_id', $company->id)->findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:30',
            'name' => 'required|string|max:100',
            'address' => 'nullable|string',
            'is_default' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        if (!empty($validated['is_default'])) {
            Warehouse::where('company_id', $company->id)->where('id', '!=', $warehouse->id)->update(['is_default' => false]);
        }

        $warehouse->update([
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'address' => $validated['address'] ?? null,
            'is_default' => !empty($validated['is_default']),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('inventory.warehouses')->with('success', 'Gudang berhasil diperbarui.');
    }

    public function destroyWarehouse(int $id)
    {
        $company = $this->getActiveCompany();
        $warehouse = Warehouse::where('company_id', $company->id)->findOrFail($id);

        if ($warehouse->is_default) {
            return back()->with('error', 'Gudang utama default tidak boleh dihapus.');
        }

        if ($warehouse->mutations()->count() > 0) {
            return back()->with('error', 'Gudang memiliki riwayat transaksi/mutasi dan tidak dapat dihapus. Anda dapat menonaktifkannya.');
        }

        $warehouse->itemStocks()->delete();
        $warehouse->delete();

        return redirect()->route('inventory.warehouses')->with('success', 'Gudang berhasil dihapus.');
    }

    /**
     * Kartu Stok Real-time (Stock Card / Mutations Log)
     */
    public function stockCard(Request $request)
    {
        $company = $this->getActiveCompany();
        $this->ensureDefaultInventoryData($company->id);

        $items = Item::where('company_id', $company->id)
            ->where('type', 'inventory')
            ->orderBy('name')
            ->get();

        $warehouses = Warehouse::where('company_id', $company->id)->orderBy('name')->get();

        $selectedItemId = $request->input('item_id', $items->first()?->id);
        $selectedWarehouseId = $request->input('warehouse_id');
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $selectedItem = $selectedItemId ? Item::where('company_id', $company->id)->find($selectedItemId) : null;

        $mutations = collect();
        $openingBalance = 0;
        $totalIn = 0;
        $totalOut = 0;
        $endingBalance = 0;

        if ($selectedItem) {
            // Hitung saldo awal sebelum periode
            $preQuery = StockMutation::where('company_id', $company->id)
                ->where('item_id', $selectedItem->id)
                ->where('date', '<', $startDate);

            if ($selectedWarehouseId) {
                $preQuery->where('warehouse_id', $selectedWarehouseId);
            }

            $openingBalance = (float) $preQuery->sum('qty_in') - (float) $preQuery->sum('qty_out');

            // Query mutasi dalam periode
            $query = StockMutation::where('company_id', $company->id)
                ->where('item_id', $selectedItem->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->with(['warehouse', 'creator']);

            if ($selectedWarehouseId) {
                $query->where('warehouse_id', $selectedWarehouseId);
            }

            $mutations = $query->orderBy('date')->orderBy('time')->orderBy('id')->get();

            $totalIn = $mutations->sum('qty_in');
            $totalOut = $mutations->sum('qty_out');
            $endingBalance = $openingBalance + $totalIn - $totalOut;
        }

        return view('inventory.stock_card.index', compact(
            'company', 'items', 'warehouses', 'selectedItem',
            'selectedItemId', 'selectedWarehouseId', 'startDate', 'endDate',
            'openingBalance', 'mutations', 'totalIn', 'totalOut', 'endingBalance'
        ));
    }

    /**
     * Riwayat Penyesuaian Stok (Stock Adjustments / Opname)
     */
    public function adjustments(Request $request)
    {
        $company = $this->getActiveCompany();
        $this->ensureDefaultInventoryData($company->id);

        $adjustments = StockAdjustment::where('company_id', $company->id)
            ->with(['warehouse', 'creator', 'items.item'])
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('inventory.adjustments.index', compact('company', 'adjustments'));
    }

    /**
     * Form Buat Penyesuaian Stok Baru
     */
    public function createAdjustment(Request $request)
    {
        $company = $this->getActiveCompany();
        $this->ensureDefaultInventoryData($company->id);

        $warehouses = Warehouse::where('company_id', $company->id)->where('is_active', true)->get();
        $selectedWarehouseId = $request->input('warehouse_id', $warehouses->first()?->id);

        $items = Item::where('company_id', $company->id)
            ->where('type', 'inventory')
            ->where('is_active', true)
            ->with(['stocks' => function ($q) use ($selectedWarehouseId) {
                if ($selectedWarehouseId) {
                    $q->where('warehouse_id', $selectedWarehouseId);
                }
            }, 'unit'])
            ->orderBy('name')
            ->get();

        // Generate nomor penyesuaian otomatis
        $prefix = 'ADJ/' . date('Ym') . '/';
        $countThisMonth = StockAdjustment::where('company_id', $company->id)
            ->where('adjustment_number', 'like', "{$prefix}%")
            ->count();
        $adjustmentNumber = $prefix . str_pad($countThisMonth + 1, 4, '0', STR_PAD_LEFT);

        return view('inventory.adjustments.create', compact(
            'company', 'warehouses', 'selectedWarehouseId', 'items', 'adjustmentNumber'
        ));
    }

    /**
     * Simpan Penyesuaian Stok & Buat Jurnal Otomatis
     */
    public function storeAdjustment(Request $request)
    {
        $company = $this->getActiveCompany();

        $validated = $request->validate([
            'adjustment_number' => 'required|string|max:50',
            'warehouse_id' => 'required|exists:warehouses,id',
            'date' => 'required|date',
            'reason' => 'nullable|string|max:150',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.physical_qty' => 'required|numeric|min:0',
        ]);

        $exists = StockAdjustment::where('company_id', $company->id)
            ->where('adjustment_number', $validated['adjustment_number'])
            ->exists();
        if ($exists) {
            return back()->with('error', "Nomor Penyesuaian '{$validated['adjustment_number']}' sudah digunakan.")->withInput();
        }

        DB::beginTransaction();
        try {
            $adjustment = StockAdjustment::create([
                'company_id' => $company->id,
                'warehouse_id' => $validated['warehouse_id'],
                'adjustment_number' => $validated['adjustment_number'],
                'date' => $validated['date'],
                'reason' => $validated['reason'] ?? 'Stock Opname Fisik',
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $totalDifferenceValue = 0;
            $hasAdjustments = false;

            foreach ($validated['items'] as $row) {
                $item = Item::where('company_id', $company->id)->findOrFail($row['item_id']);
                
                // Ambil stok sistem saat ini di gudang terpilih
                $whStock = WarehouseItemStock::firstOrCreate(
                    ['company_id' => $company->id, 'warehouse_id' => $validated['warehouse_id'], 'item_id' => $item->id],
                    ['quantity' => 0]
                );

                $systemQty = (float) $whStock->quantity;
                $physicalQty = (float) $row['physical_qty'];
                $diffQty = $physicalQty - $systemQty;

                if (abs($diffQty) < 0.0001) {
                    continue; // Tidak ada selisih
                }

                $hasAdjustments = true;
                $costPrice = (float) $item->cost_price;
                $diffAmount = $diffQty * $costPrice;
                $totalDifferenceValue += $diffAmount;

                // Simpan item rincian
                StockAdjustmentItem::create([
                    'stock_adjustment_id' => $adjustment->id,
                    'item_id' => $item->id,
                    'system_qty' => $systemQty,
                    'physical_qty' => $physicalQty,
                    'difference_qty' => $diffQty,
                    'cost_price' => $costPrice,
                    'total_difference_amount' => $diffAmount,
                    'notes' => $row['notes'] ?? null,
                ]);

                // Update saldo stok di gudang menjadi sama dengan fisik
                $whStock->update(['quantity' => $physicalQty]);

                // Catat di kartu mutasi stok
                StockMutation::create([
                    'company_id' => $company->id,
                    'item_id' => $item->id,
                    'warehouse_id' => $validated['warehouse_id'],
                    'date' => $validated['date'],
                    'time' => now()->toTimeString(),
                    'type' => 'adjustment',
                    'reference_number' => $adjustment->adjustment_number,
                    'qty_in' => $diffQty > 0 ? $diffQty : 0,
                    'qty_out' => $diffQty < 0 ? abs($diffQty) : 0,
                    'balance_qty' => $physicalQty,
                    'cost_per_unit' => $costPrice,
                    'notes' => "Penyesuaian Opname Fisik: Selisih " . ($diffQty > 0 ? "+{$diffQty}" : $diffQty),
                    'created_by' => auth()->id(),
                ]);
            }

            // Jika ada selisih nilai finansial, buat Jurnal Otomatis Double Entry
            if ($hasAdjustments && abs($totalDifferenceValue) > 0.01) {
                $settings = $company->settings;
                
                // Cari akun persediaan
                $inventoryAccId = $settings?->account_inventory_id 
                    ?? Account::where('company_id', $company->id)->where('category', 'like', '%Persediaan%')->value('id');

                // Cari akun selisih stok / HPP / Beban Lain
                $stockDiffAccId = $settings?->account_rounding_diff_id
                    ?? $settings?->account_cogs_id
                    ?? Account::where('company_id', $company->id)->where('category', 'like', '%HPP%')->value('id')
                    ?? Account::where('company_id', $company->id)->where('category', 'like', '%Beban%')->value('id');

                if ($inventoryAccId && $stockDiffAccId) {
                    $entryNumber = 'JV/' . date('Ym') . '/' . str_pad(JournalEntry::where('company_id', $company->id)->count() + 1, 4, '0', STR_PAD_LEFT);
                    
                    $journal = JournalEntry::create([
                        'company_id' => $company->id,
                        'entry_number' => $entryNumber,
                        'date' => $validated['date'],
                        'time' => now()->toTimeString(),
                        'reference_number' => $adjustment->adjustment_number,
                        'description' => "Jurnal Otomatis Penyesuaian Persediaan (Opname) {$adjustment->adjustment_number}",
                        'created_by' => auth()->id(),
                    ]);

                    $absAmount = abs($totalDifferenceValue);

                    if ($totalDifferenceValue > 0) {
                        // Fisik > Sistem (Surplus): Persediaan bertambah di DEBIT, Pendapatan Selisih di KREDIT
                        JournalItem::create([
                            'journal_entry_id' => $journal->id,
                            'account_id' => $inventoryAccId,
                            'debit' => $absAmount,
                            'credit' => 0,
                            'memo' => "Surplus Persediaan {$adjustment->adjustment_number}",
                        ]);
                        JournalItem::create([
                            'journal_entry_id' => $journal->id,
                            'account_id' => $stockDiffAccId,
                            'debit' => 0,
                            'credit' => $absAmount,
                            'memo' => "Pendapatan Selisih Stok {$adjustment->adjustment_number}",
                        ]);
                    } else {
                        // Fisik < Sistem (Defisit): Beban Kerusakan/HPP di DEBIT, Persediaan berkurang di KREDIT
                        JournalItem::create([
                            'journal_entry_id' => $journal->id,
                            'account_id' => $stockDiffAccId,
                            'debit' => $absAmount,
                            'credit' => 0,
                            'memo' => "Beban Selisih / Kerusakan Stok {$adjustment->adjustment_number}",
                        ]);
                        JournalItem::create([
                            'journal_entry_id' => $journal->id,
                            'account_id' => $inventoryAccId,
                            'debit' => 0,
                            'credit' => $absAmount,
                            'memo' => "Penurunan Persediaan {$adjustment->adjustment_number}",
                        ]);
                    }

                    $adjustment->update(['journal_entry_id' => $journal->id]);
                }
            }

            DB::commit();
            return redirect()->route('inventory.adjustments')->with('success', "Penyesuaian stok {$adjustment->adjustment_number} berhasil diproses.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses penyesuaian: ' . $e->getMessage())->withInput();
        }
    }
}
