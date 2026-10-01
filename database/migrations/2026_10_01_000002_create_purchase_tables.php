<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Pesanan Pembelian (Purchase Orders - PO)
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained('contacts')->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->string('po_number', 50);
            $table->date('date');
            $table->date('due_date')->nullable();
            $table->enum('status', ['draft', 'ordered', 'partially_received', 'received', 'closed', 'cancelled'])->default('ordered');
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->foreignId('tax_id')->nullable()->constrained('taxes')->nullOnDelete();
            $table->decimal('tax_amount', 18, 2)->default(0);
            $table->decimal('discount_amount', 18, 2)->default(0);
            $table->decimal('total_amount', 18, 2)->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['company_id', 'po_number']);
            $table->index(['company_id', 'vendor_id', 'date']);
        });

        // 2. Rincian Pesanan Pembelian (Purchase Order Items)
        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->decimal('quantity', 14, 2)->default(1);
            $table->decimal('received_qty', 14, 2)->default(0);
            $table->decimal('unit_price', 18, 2)->default(0);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        // 3. Penerimaan Barang Gudang (Goods Receipt / Receive Items - RI)
        Schema::create('receive_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained('contacts')->cascadeOnDelete();
            $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_orders')->nullOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->string('ri_number', 50);
            $table->string('delivery_order_number', 100)->nullable(); // No Surat Jalan Vendor
            $table->date('date');
            $table->enum('status', ['received', 'invoiced', 'cancelled'])->default('received');
            $table->decimal('total_amount', 18, 2)->default(0);
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['company_id', 'ri_number']);
            $table->index(['company_id', 'vendor_id', 'date']);
        });

        // 4. Rincian Penerimaan Barang (Receive Item Items)
        Schema::create('receive_item_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receive_item_id')->constrained('receive_items')->cascadeOnDelete();
            $table->foreignId('purchase_order_item_id')->nullable()->constrained('purchase_order_items')->nullOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->decimal('quantity', 14, 2)->default(1);
            $table->decimal('cost_price', 18, 2)->default(0);
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        // 5. Faktur Pembelian (Purchase Invoices / Bills - PI)
        Schema::create('purchase_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained('contacts')->cascadeOnDelete();
            $table->foreignId('receive_item_id')->nullable()->constrained('receive_items')->nullOnDelete();
            $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_orders')->nullOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->string('invoice_number', 50);
            $table->string('vendor_invoice_number', 100)->nullable(); // Nomor Faktur Asli dari Supplier
            $table->date('date');
            $table->date('due_date')->nullable();
            $table->string('payment_term', 50)->default('Net 30'); // COD, Net 30, Net 60
            $table->enum('status', ['unpaid', 'partially_paid', 'paid', 'cancelled'])->default('unpaid');
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->foreignId('tax_id')->nullable()->constrained('taxes')->nullOnDelete();
            $table->decimal('tax_amount', 18, 2)->default(0);
            $table->decimal('discount_amount', 18, 2)->default(0);
            $table->decimal('total_amount', 18, 2)->default(0);
            $table->decimal('paid_amount', 18, 2)->default(0);
            $table->decimal('remaining_amount', 18, 2)->default(0);
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['company_id', 'invoice_number']);
            $table->index(['company_id', 'vendor_id', 'status', 'due_date']);
        });

        // 6. Rincian Faktur Pembelian (Purchase Invoice Items)
        Schema::create('purchase_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_invoice_id')->constrained('purchase_invoices')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->decimal('quantity', 14, 2)->default(1);
            $table->decimal('unit_price', 18, 2)->default(0);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        // 7. Pembayaran Pembelian (Purchase Payments / Pelunasan Hutang Vendor)
        Schema::create('purchase_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained('contacts')->cascadeOnDelete();
            $table->foreignId('purchase_invoice_id')->constrained('purchase_invoices')->cascadeOnDelete();
            $table->string('payment_number', 50);
            $table->date('date');
            $table->foreignId('payment_method_id')->nullable()->constrained('payment_methods')->nullOnDelete();
            $table->foreignId('account_id')->nullable()->constrained('accounts')->nullOnDelete(); // Kas / Bank Pembayar
            $table->decimal('amount_paid', 18, 2)->default(0);
            $table->decimal('discount_taken', 18, 2)->default(0); // Potongan pelunasan cepat
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['company_id', 'payment_number']);
            $table->index(['company_id', 'vendor_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_payments');
        Schema::dropIfExists('purchase_invoice_items');
        Schema::dropIfExists('purchase_invoices');
        Schema::dropIfExists('receive_item_items');
        Schema::dropIfExists('receive_items');
        Schema::dropIfExists('purchase_order_items');
        Schema::dropIfExists('purchase_orders');
    }
};
