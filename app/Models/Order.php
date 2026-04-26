<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'reference',
        'customer_name',
        'email',
        'phone',
        'design_name',
        'width',
        'height',
        'fabric_type',
        'service_type',
        'delivery_time',
        'tracking_step',
        'service',
        'turnaround',
        'quoted_price',
        'status',
        'instructions',
        'admin_notes',
        'design_file_path',
    ];

    protected function casts(): array
    {
        return [
            'quoted_price' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(OrderFile::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(OrderMessage::class)->orderBy('created_at');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class)->latest();
    }

    public function deliveryFiles(): HasMany
    {
        return $this->files()->where('kind', 'like', 'delivery_%');
    }

    public function serviceTypeLabel(): string
    {
        if ($this->service_type) {
            return (string) config("embroidery.order_service_types.{$this->service_type}.label", $this->service_type);
        }

        return (string) config("embroidery.services.{$this->service}.name", $this->service);
    }

    public function fabricTypeLabel(): string
    {
        if (! $this->fabric_type) {
            return '—';
        }

        return (string) config("embroidery.fabric_types.{$this->fabric_type}.label", $this->fabric_type);
    }

    public function deliveryLabel(): string
    {
        if ($this->delivery_time) {
            return (string) config("embroidery.delivery_options.{$this->delivery_time}.label", $this->delivery_time);
        }

        $legacy = [
            'standard' => 'Standard',
            'rush' => 'Rush',
            'same-day' => 'Same day',
        ];

        return $legacy[$this->turnaround] ?? (string) str($this->turnaround)->replace(['-', '_'], ' ')->title();
    }

    public function statusLabel(): string
    {
        return str($this->status)->replace('-', ' ')->title()->toString();
    }

    /** @return list<array{key:string,label:string,done:bool,current:bool}> */
    public function trackingTimeline(): array
    {
        $steps = config('embroidery.tracking_steps', []);
        $keys = array_keys($steps);
        $currentIndex = array_search($this->tracking_step, $keys, true);
        if ($currentIndex === false) {
            $currentIndex = 0;
        }

        $out = [];
        foreach ($keys as $i => $key) {
            $out[] = [
                'key' => $key,
                'label' => $steps[$key]['label'] ?? $key,
                'done' => $i < $currentIndex,
                'current' => $i === $currentIndex,
            ];
        }

        return $out;
    }
}
