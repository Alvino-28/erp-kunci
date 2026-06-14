<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'opening_stock',
        'received_qty',
        'duplicate_qty',
        'current_stock',
        'minimum_stock',
        'last_adjusted_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'opening_stock' => 'integer',
            'received_qty' => 'integer',
            'duplicate_qty' => 'integer',
            'current_stock' => 'integer',
            'minimum_stock' => 'integer',
            'last_adjusted_at' => 'datetime',
        ];
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
