<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Pembelian / Faktur Masuk dari Supplier (Purchases)
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('purchase_number', 50);
            $table->date('date');
            $table->time('time')->default('00:00:00');
            $table->foreignId('contact_id')->nullable()->constrained('contacts')->nullOnDelete(); // Supplier / Vendor
            $table->foreignId('payment_method_id')->nullable()->constrained('payment_methods')->nullOnDelete();
            $table->string('payment_type', 30)->default('cash'); // cash, transfer, credit (tempo/hutang)
            $table->enum('payment_status', ['paid', 'unpaid', 'partial'])->default('paid');
            $table->date('due_date')->nullable(); // Jatuh tempo hutang ke supplier
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->decimal('discount_amount', 18, 2)->default(0);
            $table->decimal('tax_amount', 18, 2)->default(0);
            $table->decimal('total_amount', 18, 2)->default(0);
            $table->decimal('paid_amount', 18, 2)->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['company_id', 'purchase_number']);
            $table->index(['company_id', 'date']);
            $table->index(['company_id', 'payment_status']);
        });

        // 2. Tabel Detail Item Pembelian Stok
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('product_name');
            $table->decimal('quantity', 12, 2)->default(1);
            $table->string('unit')->default('pcs');
            $table->decimal('unit_cost', 18, 2)->default(0); // Harga beli per unit
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
        Schema::dropIfExists('purchases');
    }
};

