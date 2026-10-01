<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Shift Kasir POS (Cash Drawer & Reconciliation)
        Schema::create('pos_shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->decimal('opening_cash', 18, 2)->default(0); // Modal Awal Kasir
            $table->decimal('expected_cash', 18, 2)->default(0); // Total Kas Seharusnya (Modal + Penjualan Tunai)
            $table->decimal('actual_cash', 18, 2)->nullable(); // Kas Fisik yang Dihitung saat Tutup Kasir
            $table->decimal('cash_difference', 18, 2)->default(0); // Selisih (+ Lebih / - Kurang)
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'status']);
            $table->index(['user_id', 'status']);
        });

        // 2. Transaksi Kasir POS (Fast Retail Checkout)
        Schema::create('pos_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('pos_shift_id')->nullable()->constrained('pos_shifts')->nullOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('contacts')->nullOnDelete();
            $table->string('transaction_number', 50); // POS/YYYYMM/0001
            $table->date('date');
            $table->time('time');
            
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->decimal('discount_amount', 18, 2)->default(0);
            $table->foreignId('tax_id')->nullable()->constrained('taxes')->nullOnDelete();
            $table->decimal('tax_amount', 18, 2)->default(0);
            $table->decimal('total_amount', 18, 2)->default(0);
            $table->decimal('paid_amount', 18, 2)->default(0);
            $table->decimal('change_amount', 18, 2)->default(0); // Kembalian
            $table->decimal('total_cogs_amount', 18, 2)->default(0); // Total HPP

            $table->string('payment_method', 50)->default('cash'); // cash, qris, transfer, card
            $table->foreignId('account_id')->nullable()->constrained('accounts')->nullOnDelete(); // Akun Kas/Bank Masuk
            $table->enum('status', ['completed', 'voided'])->default('completed');
            
            // Jurnal Otomatis (Double Entry)
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'transaction_number']);
            $table->index(['company_id', 'date']);
            $table->index(['pos_shift_id']);
        });

        // 3. Detail Rincian Item Transaksi Kasir POS
        Schema::create('pos_transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pos_transaction_id')->constrained('pos_transactions')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->decimal('quantity', 14, 2);
            $table->decimal('cost_price', 18, 2)->default(0); // HPP satuan saat transaksi
            $table->decimal('unit_price', 18, 2)->default(0); // Harga Jual satuan
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->decimal('subtotal_cogs', 18, 2)->default(0);
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->index(['pos_transaction_id', 'item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_transaction_items');
        Schema::dropIfExists('pos_transactions');
        Schema::dropIfExists('pos_shifts');
    }
};
