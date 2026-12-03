<?php

namespace App\Filament\Admin\Resources\AppExceptions\Pages;

use App\Filament\Admin\Resources\AppExceptions\AppExceptionResource;
use Filament\Resources\Pages\ListRecords;

class ListAppExceptions extends ListRecords
{
    protected static string $resource = AppExceptionResource::class;

}
