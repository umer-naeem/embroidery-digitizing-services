<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderFile extends Model
{
    protected $fillable = [
        'order_id',
        'disk',
        'path',
        'original_name',
        'mime',
        'size',
        'kind',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function isDelivery(): bool
    {
        return str_starts_with((string) $this->kind, 'delivery_');
    }
}
