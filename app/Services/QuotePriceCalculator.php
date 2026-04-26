<?php

namespace App\Services;

class QuotePriceCalculator
{
    public function estimate(?int $stitchEstimate, ?string $size, string $complexity): float
    {
        $base = (float) config('embroidery.quote_pricing.base_fee', 25);
        $perThousand = (float) config('embroidery.quote_pricing.per_thousand_stitches', 1.25);
        $complexityKey = match ($complexity) {
            'medium' => 'medium_multiplier',
            'complex' => 'complex_multiplier',
            default => 'simple_multiplier',
        };
        $mult = (float) config("embroidery.quote_pricing.{$complexityKey}", 1);

        $stitches = max(0, (int) ($stitchEstimate ?? 0));
        $stitchComponent = ($stitches / 1000) * $perThousand;

        $sizeBump = 0.0;
        if ($size) {
            $sizeBump = (float) (config('embroidery.quote_pricing.size_bumps.'.$size) ?? 0);
        }

        $raw = ($base + $stitchComponent + $sizeBump) * $mult;

        return round(max((float) config('embroidery.quote_pricing.minimum', 15), $raw), 2);
    }
}
