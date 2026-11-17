<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $company = $this->getActiveCompany();

        $query = Product::where('company_id', $company->id);

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status === 'low_stock') {
                $query->where('is_service', false)
                      ->whereColumn('stock', '<=', 'min_stock');
            }
        }

        $products = $query->orderBy('name')->paginate(15)->withQueryString();

        // Data Ringkasan & Kategori
        $totalProducts = Product::where('company_id', $company->id)->count();
        $totalLowStock = Product::where('company_id', $company->id)
            ->where('is_service', false)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();
        $inventoryValue = Product::where('company_id', $company->id)
            ->where('is_service', false)
            ->selectRaw('SUM(stock * purchase_price) as total_val')
            ->value('total_val') ?? 0;

        $categories = Product::where('company_id', $company->id)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->pluck('category');

        return view('products.index', compact('company', 'products', 'totalProducts', 'totalLowStock', 'inventoryValue', 'categories'));
    }

    public function store(Request $request)
    {
        $company = $this->getActiveCompany();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:50',
            'barcode' => 'nullable|string|max:50',
            'category' => 'nullable|string|max:100',
            'unit' => 'required|string|max:30',
            'purchase_price' => 'nullable|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'stock' => 'nullable|numeric|min:0',
            'min_stock' => 'nullable|numeric|min:0',
            'is_service' => 'nullable|boolean',
            'description' => 'nullable|string',
        ]);

        $sku = !empty($validated['sku']) 
            ? strtoupper(trim($validated['sku'])) 
            : 'PRD-' . strtoupper(Str::random(6));

        Product::create([
            'company_id' => $company->id,
            'sku' => $sku,
            'barcode' => $validated['barcode'] ?? null,
            'name' => $validated['name'],
            'category' => $validated['category'] ?? 'Umum',
            'unit' => $validated['unit'] ?? 'pcs',
            'purchase_price' => $validated['purchase_price'] ?? 0,
            'sale_price' => $validated['sale_price'],
            'stock' => $validated['stock'] ?? 0,
            'min_stock' => $validated['min_stock'] ?? 5,
            'is_service' => $request->has('is_service'),
            'is_active' => true,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('products.index')->with('success', "Produk '{$validated['name']}' berhasil ditambahkan ke katalog!");
    }

    public function update(Request $request, $id)
    {
        $company = $this->getActiveCompany();
        $product = Product::where('company_id', $company->id)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:50',
            'barcode' => 'nullable|string|max:50',
            'category' => 'nullable|string|max:100',
            'unit' => 'required|string|max:30',
            'purchase_price' => 'nullable|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'stock' => 'nullable|numeric|min:0',
            'min_stock' => 'nullable|numeric|min:0',
            'is_service' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'description' => 'nullable|string',
        ]);

        $product->update([
            'name' => $validated['name'],
            'sku' => $validated['sku'] ?? $product->sku,
            'barcode' => $validated['barcode'] ?? null,
            'category' => $validated['category'] ?? 'Umum',
            'unit' => $validated['unit'] ?? 'pcs',
            'purchase_price' => $validated['purchase_price'] ?? 0,
            'sale_price' => $validated['sale_price'],
            'stock' => $validated['stock'] ?? $product->stock,
            'min_stock' => $validated['min_stock'] ?? 5,
            'is_service' => $request->has('is_service'),
            'is_active' => $request->has('is_active'),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('products.index')->with('success', "Data produk '{$product->name}' berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $company = $this->getActiveCompany();
        $product = Product::where('company_id', $company->id)->findOrFail($id);

        if ($product->saleItems()->count() > 0) {
            $product->update(['is_active' => false]);
            return redirect()->route('products.index')->with('success', "Produk '{$product->name}' telah dinonaktifkan karena memiliki riwayat transaksi.");
        }

        $product->delete();
        return redirect()->route('products.index')->with('success', "Produk berhasil dihapus!");
    }

    /**
     * Isi cepat contoh produk siap pakai untuk demonstrasi / usaha baru
     */
    public function seedSamples()
    {
        $company = $this->getActiveCompany();

        $samples = [
            [
                'name' => 'Kopi Susu Gula Aren',
                'sku' => 'BEV-KOPISUSU',
                'category' => 'Minuman',
                'unit' => 'cup',
                'purchase_price' => 8000,
                'sale_price' => 22000,
                'stock' => 50,
                'min_stock' => 10,
                'is_service' => false,
            ],
            [
                'name' => 'Croissant Butter Perancis',
                'sku' => 'FOD-CROISSANT',
                'category' => 'Makanan',
                'unit' => 'pcs',
                'purchase_price' => 12000,
                'sale_price' => 28000,
                'stock' => 25,
                'min_stock' => 5,
                'is_service' => false,
            ],
            [
                'name' => 'Matcha Latte Green Tea',
                'sku' => 'BEV-MATCHA',
                'category' => 'Minuman',
                'unit' => 'cup',
                'purchase_price' => 11000,
                'sale_price' => 26000,
                'stock' => 40,
                'min_stock' => 10,
                'is_service' => false,
            ],
            [
                'name' => 'Kaos Polos Cotton Combed 30s',
                'sku' => 'APP-TSHIRT-BLK',
                'category' => 'Pakaian & Ritel',
                'unit' => 'pcs',
                'purchase_price' => 38000,
                'sale_price' => 75000,
                'stock' => 35,
                'min_stock' => 8,
                'is_service' => false,
            ],
            [
                'name' => 'Jasa Pembuatan Laporan Keuangan',
                'sku' => 'SRV-ACC-REPORT',
                'category' => 'Jasa & Konsultasi',
                'unit' => 'layanan',
                'purchase_price' => 0,
                'sale_price' => 500000,
                'stock' => 0,
                'min_stock' => 0,
                'is_service' => true,
            ],
            [
                'name' => 'Air Mineral Botol 600ml',
                'sku' => 'BEV-MINERAL',
                'category' => 'Minuman',
                'unit' => 'botol',
                'purchase_price' => 2500,
                'sale_price' => 5000,
                'stock' => 100,
                'min_stock' => 20,
                'is_service' => false,
            ],
        ];

        foreach ($samples as $s) {
            Product::firstOrCreate(
                ['company_id' => $company->id, 'sku' => $s['sku']],
                array_merge($s, ['company_id' => $company->id, 'is_active' => true])
            );
        }

        return redirect()->route('products.index')->with('success', '6 produk contoh berhasil ditambahkan! Anda sekarang bisa langsung mencoba fitur Kasir / POS.');
    }
}

