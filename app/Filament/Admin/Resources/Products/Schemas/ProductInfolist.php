<?php

namespace App\Filament\Admin\Resources\Products\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('slug'),
                TextEntry::make('category.name')->label('Categoría'),
                TextEntry::make('description')->columnSpanFull(),
                TextEntry::make('price')->money('EUR'),
                TextEntry::make('stock')->numeric(),
                ImageEntry::make('image')->disk('public'),
                TextEntry::make('is_active')->badge(),
            ]);
    }
}
