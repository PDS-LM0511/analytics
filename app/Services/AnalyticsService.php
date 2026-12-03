<?php

namespace App\Services;

use App\Models\Analytic;

class AnalyticsService
{
    /**
     * @param  array<string, mixed>  $metadata
     */
    public static function track(string $eventKey, ?int $productId = null, array $metadata = []): Analytic
    {
        return Analytic::create([
            'user_id' => auth()->id(),
            'session_id' => session()->getId(),
            'product_id' => $productId,
            'event_key' => $eventKey,
            'metadata' => $metadata === [] ? null : $metadata,
        ]);
    }
}
