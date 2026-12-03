<?php

namespace App\Filament\Admin\Resources\AppExceptions\Pages;

use App\Filament\Admin\Resources\AppExceptions\AppExceptionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAppException extends CreateRecord
{
    protected static string $resource = AppExceptionResource::class;
}
