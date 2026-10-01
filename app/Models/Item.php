<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'category_id',
        'unit_id',
        'code',
        'barcode',
        'name',
        'type',
        'cost_price',
        'selling_price',
        'min_stock',
        'image',
        'account_inventory_id',
        'account_cogs_id',
        'account_sales_id',
        'description',
        'is_active',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'min_stock' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ItemCategory::class, 'category_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(ItemUnit::class, 'unit_id');
    }

    public function accountInventory(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_inventory_id');
    }

    public function accountCogs(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_cogs_id');
    }

    public function accountSales(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_sales_id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(WarehouseItemStock::class);
    }

    public function mutations(): HasMany
    {
        return $this->hasMany(StockMutation::class);
    }

    /**
     * Hitung total kuantitas stok dari semua gudang
     */
    public function getTotalStockAttribute(): float
    {
        if ($this->type !== 'inventory') {
            return 0;
        }
        return (float) $this->stocks()->sum('quantity');
    }
}
