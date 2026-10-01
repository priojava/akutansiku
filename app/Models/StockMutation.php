<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMutation extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'item_id',
        'warehouse_id',
        'date',
        'time',
        'type',
        'reference_number',
        'qty_in',
        'qty_out',
        'balance_qty',
        'cost_per_unit',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'date' => 'date',
        'qty_in' => 'decimal:2',
        'qty_out' => 'decimal:2',
        'balance_qty' => 'decimal:2',
        'cost_per_unit' => 'decimal:2',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
