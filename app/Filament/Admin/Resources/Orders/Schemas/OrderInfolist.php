<?php

namespace App\Filament\Admin\Resources\Orders\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')->label('Pedido'),
                TextEntry::make('user.name')->label('Cliente'),
                TextEntry::make('total')->money('EUR'),
                TextEntry::make('status')->badge(),
                TextEntry::make('created_at')->dateTime(),
            ]);
    }
}
