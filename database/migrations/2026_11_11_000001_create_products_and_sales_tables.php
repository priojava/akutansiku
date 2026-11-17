<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Master Produk & Layanan (Katalog Barang / Jasa)
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('sku')->nullable();
            $table->string('barcode')->nullable();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('unit')->default('pcs'); // pcs, box, cup, kg, porsi, unit, dll
            $table->decimal('purchase_price', 18, 2)->default(0); // Harga modal / HPP beli
            $table->decimal('sale_price', 18, 2)->default(0); // Harga jual ke pelanggan
            $table->decimal('stock', 12, 2)->default(0); // Jumlah stok fisik saat ini
            $table->decimal('min_stock', 12, 2)->default(0); // Peringatan stok menipis
            $table->boolean('is_service')->default(false); // true = Jasa / Non-Stok
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'name']);
            $table->index(['company_id', 'category']);
        });

        // 2. Tabel Penjualan / Invoices & Transaksi Kasir
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('invoice_number', 50);
            $table->date('date');
            $table->time('time')->default('00:00:00');
            $table->foreignId('contact_id')->nullable()->constrained('contacts')->nullOnDelete(); // Pelanggan
            $table->foreignId('payment_method_id')->nullable()->constrained('payment_methods')->nullOnDelete();
            $table->string('payment_type', 30)->default('cash'); // cash, transfer, qris, credit (tempo)
            $table->enum('payment_status', ['paid', 'unpaid', 'partial'])->default('paid');
            $table->date('due_date')->nullable(); // Jatuh tempo jika piutang
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->decimal('discount_amount', 18, 2)->default(0);
            $table->decimal('tax_amount', 18, 2)->default(0);
            $table->decimal('total_amount', 18, 2)->default(0);
            $table->decimal('paid_amount', 18, 2)->default(0);
            $table->decimal('change_amount', 18, 2)->default(0); // Uang kembalian tunai
            $table->text('notes')->nullable();
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['company_id', 'invoice_number']);
            $table->index(['company_id', 'date']);
            $table->index(['company_id', 'payment_status']);
        });

        // 3. Tabel Detail Item Penjualan
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('product_name');
            $table->decimal('quantity', 12, 2)->default(1);
            $table->string('unit')->default('pcs');
            $table->decimal('unit_price', 18, 2)->default(0);
            $table->decimal('cost_price', 18, 2)->default(0);
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
        Schema::dropIfExists('products');
    }
};

