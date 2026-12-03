<?php

namespace App\Filament\Admin\Resources\AppExceptions\Pages;

use App\Filament\Admin\Resources\AppExceptions\AppExceptionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAppException extends ViewRecord
{
    protected static string $resource = AppExceptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
