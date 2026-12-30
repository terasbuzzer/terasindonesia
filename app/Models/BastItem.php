<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BastItem extends Model
{
    protected $fillable = [
        'bast_id',
        'item_name',
        'specification',
        'quantity',
        'unit',
        'condition',
        'notes',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
        ];
    }

    public function bast(): BelongsTo
    {
        return $this->belongsTo(Bast::class);
    }
}
