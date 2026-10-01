<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Kategori Barang
        Schema::create('item_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('code', 30)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'name']);
        });

        // 2. Satuan Barang (Unit of Measure)
        Schema::create('item_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name', 50); // e.g. Pieces, Kotak, Kilogram
            $table->string('symbol', 20); // e.g. Pcs, Box, Kg
            $table->timestamps();

            $table->unique(['company_id', 'symbol']);
        });

        // 3. Multi-Gudang (Warehouses)
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('code', 30);
            $table->string('name', 100);
            $table->text('address')->nullable();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['company_id', 'code']);
        });

        // 4. Master Barang & Jasa (Items)
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('item_categories')->nullOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained('item_units')->nullOnDelete();
            $table->string('code', 50); // SKU / Kode Barang
            $table->string('barcode', 100)->nullable();
            $table->string('name', 200);
            $table->enum('type', ['inventory', 'non_inventory', 'service'])->default('inventory');
            $table->decimal('cost_price', 18, 2)->default(0); // Harga Beli Standar / Pokok
            $table->decimal('selling_price', 18, 2)->default(0); // Harga Jual
            $table->decimal('min_stock', 14, 2)->default(0); // Peringatan Stok Minimum
            $table->string('image')->nullable();
            
            // Pemetaan Akun GL Per Item (Bisa inherit dari Company Setting jika null)
            $table->foreignId('account_inventory_id')->nullable()->constrained('accounts')->nullOnDelete();
            $table->foreignId('account_cogs_id')->nullable()->constrained('accounts')->nullOnDelete();
            $table->foreignId('account_sales_id')->nullable()->constrained('accounts')->nullOnDelete();

            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['company_id', 'code']);
            $table->index(['company_id', 'barcode']);
            $table->index(['company_id', 'name']);
        });

        // 5. Saldo Stok Real-time per Gudang (Warehouse Item Stock)
        Schema::create('warehouse_item_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->decimal('quantity', 14, 2)->default(0);
            $table->timestamps();

            $table->unique(['warehouse_id', 'item_id']);
        });

        // 6. Kartu Stok / Log Mutasi (Stock Mutations Audit Trail)
        Schema::create('stock_mutations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->date('date');
            $table->time('time')->default('00:00:00');
            $table->enum('type', ['initial', 'in', 'out', 'transfer_in', 'transfer_out', 'adjustment', 'pos', 'sales', 'purchase', 'return'])->default('in');
            $table->string('reference_number', 60)->nullable(); // No Dokumen RI, DO, ADJ, POS, etc.
            $table->decimal('qty_in', 14, 2)->default(0);
            $table->decimal('qty_out', 14, 2)->default(0);
            $table->decimal('balance_qty', 14, 2)->default(0);
            $table->decimal('cost_per_unit', 18, 2)->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['company_id', 'item_id', 'warehouse_id', 'date']);
        });

        // 7. Penyesuaian Persediaan / Stock Opname Header
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->string('adjustment_number', 50);
            $table->date('date');
            $table->string('reason', 150)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['company_id', 'adjustment_number']);
        });

        // 8. Rincian Penyesuaian Persediaan (Stock Adjustment Items)
        Schema::create('stock_adjustment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_adjustment_id')->constrained('stock_adjustments')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->decimal('system_qty', 14, 2)->default(0);
            $table->decimal('physical_qty', 14, 2)->default(0);
            $table->decimal('difference_qty', 14, 2)->default(0);
            $table->decimal('cost_price', 18, 2)->default(0);
            $table->decimal('total_difference_amount', 18, 2)->default(0);
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_adjustment_items');
        Schema::dropIfExists('stock_adjustments');
        Schema::dropIfExists('stock_mutations');
        Schema::dropIfExists('warehouse_item_stocks');
        Schema::dropIfExists('items');
        Schema::dropIfExists('warehouses');
        Schema::dropIfExists('item_units');
        Schema::dropIfExists('item_categories');
    }
};
