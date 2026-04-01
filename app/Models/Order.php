<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'reference',
        'customer_name',
        'email',
        'phone',
        'service',
        'turnaround',
        'quoted_price',
        'status',
        'instructions',
        'admin_notes',
        'design_file_path',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
