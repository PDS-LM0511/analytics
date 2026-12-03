<?php

namespace App\Filament\Admin\Resources\AppExceptions\Schemas;

use Filament\Schemas\Schema;

class AppExceptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }
}
