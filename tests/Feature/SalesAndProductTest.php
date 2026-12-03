<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Database\Seeders\AccountingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesAndProductTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AccountingSeeder::class);
    }

    public function test_product_and_sales_pos_workflow(): void
    {
        $user = User::first();
        $company = Company::first();
        $this->actingAs($user);

        // 1. Test Seed Sample Products
        $seedResp = $this->post(route('products.seed_samples'));
        $seedResp->assertRedirect(route('products.index'));
        $this->assertGreaterThanOrEqual(6, Product::where('company_id', $company->id)->count());

        // 2. Test Create Custom Product
        $createProdResp = $this->post(route('products.store'), [
            'name' => 'Kopi Robusta Spesial',
            'sku' => 'BEV-ROBUSTA-TEST',
            'category' => 'Minuman',
            'unit' => 'cup',
            'purchase_price' => 5000,
            'sale_price' => 15000,
            'stock' => 50,
            'min_stock' => 10,
        ]);
        $createProdResp->assertRedirect(route('products.index'));
        $prod = Product::where('company_id', $company->id)->where('sku', 'BEV-ROBUSTA-TEST')->first();
        $this->assertNotNull($prod);
        $this->assertEquals(50, $prod->stock);

        // 3. Test POS View
        $posViewResp = $this->get(route('sales.pos'));
        $posViewResp->assertStatus(200);
        $posViewResp->assertSee('Kasir Cepat');
        $posViewResp->assertSee('BEV-ROBUSTA-TEST');

        // 4. Test POS Sale Transaction (Cash with Change)
        $saleResp = $this->postJson(route('sales.store'), [
            'items' => [
                [
                    'product_id' => $prod->id,
                    'product_name' => $prod->name,
                    'quantity' => 2,
                    'unit_price' => 15000,
                    'unit' => 'cup',
                ]
            ],
            'payment_type' => 'cash',
            'paid_amount' => 50000, // 2 x 15000 = 30000, kembalian 20000
            'discount_amount' => 0,
            'tax_amount' => 0,
        ]);

        $saleResp->assertStatus(200);
        $saleResp->assertJson(['success' => true]);
        $saleData = $saleResp->json();
        $this->assertEquals(30000, $saleData['total_amount']);
        $this->assertEquals(20000, $saleData['change_amount']);

        // Verify stock decreased by 2
        $this->assertEquals(48, $prod->fresh()->stock);

        // Verify sale record created
        $sale = Sale::find($saleData['sale_id']);
        $this->assertNotNull($sale);
        $this->assertEquals('paid', $sale->payment_status);
        $this->assertNotNull($sale->journal_entry_id); // Automatic accounting journal!

        // 5. Test Invoice View & Thermal View
        $invoiceResp = $this->get(route('sales.show', $sale->id));
        $invoiceResp->assertStatus(200);
        $invoiceResp->assertSee('FAKTUR PENJUALAN');
        $invoiceResp->assertSee($sale->invoice_number);

        $thermalResp = $this->get(route('sales.thermal', $sale->id));
        $thermalResp->assertStatus(200);
        $thermalResp->assertSee($sale->invoice_number);
        $thermalResp->assertSee('TERIMA KASIH');

        // 6. Test Sales History Index View
        $indexResp = $this->get(route('sales.index'));
        $indexResp->assertStatus(200);
        $indexResp->assertSee($sale->invoice_number);

        // 7. Test Purchases Index View
        $purchaseIndexResp = $this->get(route('purchases.index'));
        $purchaseIndexResp->assertStatus(200);
        $purchaseIndexResp->assertSee('Pembelian Stok & Hutang Usaha');

        // 8. Test Store Purchase (Hutang Tempo)
        $purchaseStoreResp = $this->post(route('purchases.store'), [
            'date' => date('Y-m-d'),
            'supplier_name' => 'Supplier Test',
            'payment_type' => 'credit',
            'items' => [
                [
                    'product_id' => $prod->id,
                    'product_name' => $prod->name,
                    'quantity' => 10,
                    'unit_cost' => 5000,
                    'unit' => 'cup',
                ]
            ]
        ]);
        $purchaseStoreResp->assertRedirect(route('purchases.index'));

        // Stock should increase by 10 (from 48 to 58)
        $this->assertEquals(58, $prod->fresh()->stock);
    }
}
