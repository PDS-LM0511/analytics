<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;

class FunnelChart extends ChartWidget
{
    protected ?string $heading = 'Embudo de conversión';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $events = ['product_viewed', 'cart_added', 'checkout_started', 'order_completed'];
        $counts = Analytic::query()
            ->whereIn('event_key', $events)
            ->selectRaw('event_key, COUNT(*) as total')
            ->groupBy('event_key')
            ->pluck('total', 'event_key');

        return [
            'labels' => ['Producto visto', 'Añadido al carrito', 'Checkout iniciado', 'Pedido completado'],
            'datasets' => [
                [
                    'label' => 'Eventos',
                    'data' => collect($events)->map(fn (string $event): int => (int) ($counts[$event] ?? 0))->all(),
                    'backgroundColor' => ['#6366f1', '#818cf8', '#a5b4fc', '#c7d2fe'],
                ],
            ],
        ];
    }
}
