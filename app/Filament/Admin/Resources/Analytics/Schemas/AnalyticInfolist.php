<?php

namespace App\Filament\Admin\Resources\Analytics\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AnalyticInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('event_key'),
                TextEntry::make('session_id'),
                TextEntry::make('product.name')->label('Producto'),
                TextEntry::make('user_id'),
                TextEntry::make('metadata')->state(fn ($record): string => json_encode($record->metadata, JSON_PRETTY_PRINT) ?: '—')->columnSpanFull(),
                TextEntry::make('created_at')->dateTime(),
            ]);
    }
}
