<?php

namespace App\Filament\Admin\Resources\AppExceptions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AppExceptionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('exception_class'),
                TextEntry::make('url')->columnSpanFull(),
                TextEntry::make('message')->columnSpanFull(),
                TextEntry::make('trace')->copyable()->columnSpanFull(),
                TextEntry::make('user_id'),
                TextEntry::make('created_at')->dateTime(),
            ]);
    }
}
