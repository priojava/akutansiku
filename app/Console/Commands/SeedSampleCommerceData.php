<?php

namespace App\Console\Commands;

use App\Models\Account;
use App\Models\Company;
use App\Models\Contact;
use App\Models\JournalEntry;
use App\Models\JournalItem;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SeedSampleCommerceData extends Command
{
    protected $signature = 'app:seed-sample-commerce {company_id?}';
    protected $description = 'Isi 2 contoh data lengkap produk POS, penjualan, pembelian, hutang dan piutang';

    public function handle(): int
    {
        $companyId = $this->argument('company_id');

        $companies = $companyId && $companyId !== 'all' 
            ? Company::where('id', $companyId)->get() 
            : Company::all();

        if ($companies->isEmpty()) {
            $this->error('Perusahaan tidak ditemukan.');
            return 1;
        }

        foreach ($companies as $company) {
            $this->info("Menyiapkan 2 set data contoh untuk: {$company->name} (ID: {$company->id})");
            $this->seedForCompany($company);
        }

        $this->info("Berhasil! Semua perusahaan telah memiliki 2 Set Data Contoh Bisnis.");
        return 0;
    }

    private function seedForCompany(Company $company): void
    {

        // Kontak Pelanggan & Supplier
        $supplierKafe = Contact::firstOrCreate(
            ['company_id' => $company->id, 'name' => 'PT Sukses Mandiri Pangan (Supplier Bahan Baku)'],
            ['type' => 'vendor', 'phone' => '0812-9988-7711', 'address' => 'Kawasan Industri Pangan, Jakarta']
        );

        $clientKantor = Contact::firstOrCreate(
            ['company_id' => $company->id, 'name' => 'PT Digital Karya Bangsa (Klien Kantor)'],
            ['type' => 'customer', 'phone' => '0821-3344-5566', 'address' => 'Gedung Cyber 2 Lt. 15, Jakarta Selatan']
        );

        $distributorBeras = Contact::firstOrCreate(
            ['company_id' => $company->id, 'name' => 'CV Berkah Pangan Nusantara (Distributor Beras)'],
            ['type' => 'vendor', 'phone' => '0813-7766-5544', 'address' => 'Pasar Induk Cipinang Blok C-12']
        );

        $warungMitra = Contact::firstOrCreate(
            ['company_id' => $company->id, 'name' => 'Warung Kelontong Bu Aminah (Mitra Grosir)'],
            ['type' => 'customer', 'phone' => '0857-1122-3344', 'address' => 'Jl. Mawar No. 45, Bekasi']
        );

        // ==========================================
        // SET 1: BISNIS KAFE & RITEL
        // ==========================================
        $prodKopi = Product::updateOrCreate(
            ['company_id' => $company->id, 'sku' => 'BEV-KOPISUSU'],
            [
                'name' => 'Kopi Susu Gula Aren 250ml',
                'category' => 'Minuman',
                'unit' => 'cup',
                'purchase_price' => 8000,
                'sale_price' => 22000,
                'stock' => 50,
                'min_stock' => 10,
                'is_service' => false,
                'is_active' => true,
            ]
        );

        $prodCroissant = Product::updateOrCreate(
            ['company_id' => $company->id, 'sku' => 'FOD-CROISSANT'],
            [
                'name' => 'Croissant Butter Perancis',
                'category' => 'Makanan',
                'unit' => 'pcs',
                'purchase_price' => 12000,
                'sale_price' => 28000,
                'stock' => 25,
                'min_stock' => 5,
                'is_service' => false,
                'is_active' => true,
            ]
        );

        // 1.A. Pembelian Stok Kulakan Tempo (Timbul Hutang ke Supplier)
        $purchaseKafe = Purchase::updateOrCreate(
            ['company_id' => $company->id, 'purchase_number' => 'PO-' . date('Ymd') . '-KAFE01'],
            [
                'date' => Carbon::now()->subDays(3),
                'time' => '09:30:00',
                'contact_id' => $supplierKafe->id,
                'payment_type' => 'credit',
                'payment_status' => 'unpaid',
                'due_date' => Carbon::now()->addDays(27),
                'subtotal' => 1500000,
                'total_amount' => 1500000,
                'paid_amount' => 0,
                'notes' => 'Kulakan biji kopi arabika & susu UHT (Tempo 30 hari)',
            ]
        );

        PurchaseItem::firstOrCreate(
            ['purchase_id' => $purchaseKafe->id, 'product_id' => $prodKopi->id],
            [
                'product_name' => $prodKopi->name,
                'quantity' => 100,
                'unit' => 'cup',
                'unit_cost' => 8000,
                'subtotal' => 800000,
            ]
        );

        PurchaseItem::firstOrCreate(
            ['purchase_id' => $purchaseKafe->id, 'product_id' => $prodCroissant->id],
            [
                'product_name' => $prodCroissant->name,
                'quantity' => 25,
                'unit' => 'pcs',
                'unit_cost' => 12000,
                'subtotal' => 700000,
            ]
        );

        // 1.B. Penjualan Kasir POS (Lunas Tunai)
        $saleKafeCash = Sale::updateOrCreate(
            ['company_id' => $company->id, 'invoice_number' => 'INV-' . date('Ymd') . '-CASH01'],
            [
                'date' => Carbon::today(),
                'time' => '10:15:00',
                'contact_id' => null, // Walk-in
                'payment_type' => 'cash',
                'payment_status' => 'paid',
                'subtotal' => 72000,
                'total_amount' => 72000,
                'paid_amount' => 100000,
                'change_amount' => 28000,
                'notes' => 'Pembayaran Kasir POS Tunai Uang Rp 100.000',
            ]
        );

        SaleItem::firstOrCreate(
            ['sale_id' => $saleKafeCash->id, 'product_id' => $prodKopi->id],
            [
                'product_name' => $prodKopi->name,
                'quantity' => 2,
                'unit' => 'cup',
                'unit_price' => 22000,
                'cost_price' => 8000,
                'subtotal' => 44000,
            ]
        );

        SaleItem::firstOrCreate(
            ['sale_id' => $saleKafeCash->id, 'product_id' => $prodCroissant->id],
            [
                'product_name' => $prodCroissant->name,
                'quantity' => 1,
                'unit' => 'pcs',
                'unit_price' => 28000,
                'cost_price' => 12000,
                'subtotal' => 28000,
            ]
        );

        // 1.C. Penjualan Tempo / Kredit (Timbul Piutang Usaha)
        $saleKafeCredit = Sale::updateOrCreate(
            ['company_id' => $company->id, 'invoice_number' => 'INV-' . date('Ymd') . '-PIUT01'],
            [
                'date' => Carbon::today(),
                'time' => '11:00:00',
                'contact_id' => $clientKantor->id,
                'payment_type' => 'credit',
                'payment_status' => 'unpaid',
                'due_date' => Carbon::now()->addDays(14),
                'subtotal' => 660000,
                'total_amount' => 660000,
                'paid_amount' => 0,
                'change_amount' => 0,
                'notes' => 'Pesanan katering meeting 30 cup kopi (Jatuh tempo 14 hari)',
            ]
        );

        SaleItem::firstOrCreate(
            ['sale_id' => $saleKafeCredit->id, 'product_id' => $prodKopi->id],
            [
                'product_name' => $prodKopi->name,
                'quantity' => 30,
                'unit' => 'cup',
                'unit_price' => 22000,
                'cost_price' => 8000,
                'subtotal' => 660000,
            ]
        );

        // ==========================================
        // SET 2: BISNIS TOKO SEMBAKO & GROSIR
        // ==========================================
        $prodBeras = Product::updateOrCreate(
            ['company_id' => $company->id, 'sku' => 'SMB-BERAS-5KG'],
            [
                'name' => 'Beras Pandan Wangi Premium 5kg',
                'category' => 'Sembako',
                'unit' => 'sak',
                'purchase_price' => 68000,
                'sale_price' => 78000,
                'stock' => 45,
                'min_stock' => 10,
                'is_service' => false,
                'is_active' => true,
            ]
        );

        $prodMinyak = Product::updateOrCreate(
            ['company_id' => $company->id, 'sku' => 'SMB-MINYAK-2L'],
            [
                'name' => 'Minyak Goreng Sawit 2 Liter',
                'category' => 'Sembako',
                'unit' => 'pouch',
                'purchase_price' => 31000,
                'sale_price' => 36000,
                'stock' => 60,
                'min_stock' => 15,
                'is_service' => false,
                'is_active' => true,
            ]
        );

        // 2.A. Pembelian Stok Kulakan Beras & Minyak (Hutang ke Distributor)
        $purchaseSembako = Purchase::updateOrCreate(
            ['company_id' => $company->id, 'purchase_number' => 'PO-' . date('Ymd') . '-SMBK01'],
            [
                'date' => Carbon::now()->subDays(5),
                'time' => '08:00:00',
                'contact_id' => $distributorBeras->id,
                'payment_type' => 'credit',
                'payment_status' => 'unpaid',
                'due_date' => Carbon::now()->addDays(25),
                'subtotal' => 3400000,
                'total_amount' => 3400000,
                'paid_amount' => 0,
                'notes' => 'Kulakan 50 sak Beras 5kg dari Distributor (Hutang tempo)',
            ]
        );

        PurchaseItem::firstOrCreate(
            ['purchase_id' => $purchaseSembako->id, 'product_id' => $prodBeras->id],
            [
                'product_name' => $prodBeras->name,
                'quantity' => 50,
                'unit' => 'sak',
                'unit_cost' => 68000,
                'subtotal' => 3400000,
            ]
        );

        // 2.B. Penjualan Kasir POS (Lunas QRIS)
        $saleSembakoQRIS = Sale::updateOrCreate(
            ['company_id' => $company->id, 'invoice_number' => 'INV-' . date('Ymd') . '-QRIS01'],
            [
                'date' => Carbon::today(),
                'time' => '13:20:00',
                'contact_id' => null,
                'payment_type' => 'qris',
                'payment_status' => 'paid',
                'subtotal' => 150000,
                'total_amount' => 150000,
                'paid_amount' => 150000,
                'change_amount' => 0,
                'notes' => 'Belanja eceran 1 beras 5kg + 2 minyak goreng via QRIS',
            ]
        );

        SaleItem::firstOrCreate(
            ['sale_id' => $saleSembakoQRIS->id, 'product_id' => $prodBeras->id],
            [
                'product_name' => $prodBeras->name,
                'quantity' => 1,
                'unit' => 'sak',
                'unit_price' => 78000,
                'cost_price' => 68000,
                'subtotal' => 78000,
            ]
        );

        SaleItem::firstOrCreate(
            ['sale_id' => $saleSembakoQRIS->id, 'product_id' => $prodMinyak->id],
            [
                'product_name' => $prodMinyak->name,
                'quantity' => 2,
                'unit' => 'pouch',
                'unit_price' => 36000,
                'cost_price' => 31000,
                'subtotal' => 72000,
            ]
        );

        // 2.C. Penjualan Grosir Tempo (Piutang Sebagian / Partial)
        $saleSembakoGrosir = Sale::updateOrCreate(
            ['company_id' => $company->id, 'invoice_number' => 'INV-' . date('Ymd') . '-GROSIR01'],
            [
                'date' => Carbon::today(),
                'time' => '14:00:00',
                'contact_id' => $warungMitra->id,
                'payment_type' => 'credit',
                'payment_status' => 'partial',
                'due_date' => Carbon::now()->addDays(10),
                'subtotal' => 1170000,
                'total_amount' => 1170000,
                'paid_amount' => 300000, // DP Rp 300rb, sisa piutang Rp 870rb
                'change_amount' => 0,
                'notes' => 'Pasokan grosir 15 sak beras (DP Rp 300.000, sisa piutang Rp 870.000 tempo 10 hari)',
            ]
        );

        SaleItem::firstOrCreate(
            ['sale_id' => $saleSembakoGrosir->id, 'product_id' => $prodBeras->id],
            [
                'product_name' => $prodBeras->name,
                'quantity' => 15,
                'unit' => 'sak',
                'unit_price' => 78000,
                'cost_price' => 68000,
                'subtotal' => 1170000,
            ]
        );
    }
}
