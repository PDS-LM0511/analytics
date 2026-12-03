<?php

namespace App\Filament\Admin\Resources\Analytics\Tables;

use Filament\Forms\Components\DatePicker;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AnalyticsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('event_key')->searchable()->sortable(),
                TextColumn::make('product.name')->label('Producto')->searchable()->placeholder('—'),
                TextColumn::make('session_id')->searchable()->limit(18),
                TextColumn::make('user_id')->label('Usuario')->searchable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('event_key')->options([
                    'product_searched' => 'Búsqueda',
                    'product_viewed' => 'Producto visto',
                    'cart_added' => 'Añadido al carrito',
                    'checkout_started' => 'Checkout iniciado',
                    'order_completed' => 'Pedido completado',
                ]),
                SelectFilter::make('product')->relationship('product', 'name')->searchable()->preload(),
                Filter::make('created_at')
                    ->schema([
                        DatePicker::make('created_from')->label('Desde'),
                        DatePicker::make('created_until')->label('Hasta'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['created_from'] ?? null, fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date))
                        ->when($data['created_until'] ?? null, fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date))),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
