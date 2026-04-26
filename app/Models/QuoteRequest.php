<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteRequest extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'stitch_estimate',
        'size',
        'complexity',
        'estimated_price',
        'quoted_price',
        'status',
        'admin_note',
        'design_paths',
    ];

    protected function casts(): array
    {
        return [
            'estimated_price' => 'decimal:2',
            'quoted_price' => 'decimal:2',
            'design_paths' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
