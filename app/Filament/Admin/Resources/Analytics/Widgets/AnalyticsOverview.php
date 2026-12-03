<?php

namespace App\Filament\Admin\Resources\Analytics\Widgets;

use App\Models\Analytic;
use App\Models\AppException;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AnalyticsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $views = Analytic::query()->where('event_key', 'product_viewed')->count();
        $cartAdds = Analytic::query()->where('event_key', 'cart_added')->count();
        $completedOrders = Analytic::query()->where('event_key', 'order_completed')->count();
        $conversionRate = $views > 0 ? round(($completedOrders / $views) * 100, 2) : 0;

        return [
            Stat::make('Vistas de productos', number_format($views)),
            Stat::make('Añadidos al carrito', number_format($cartAdds)),
            Stat::make('Compras completadas', number_format($completedOrders)),
            Stat::make('Tasa de conversión', $conversionRate.'%'),
            Stat::make('Errores registrados', number_format(AppException::query()->count())),
        ];
    }
}
