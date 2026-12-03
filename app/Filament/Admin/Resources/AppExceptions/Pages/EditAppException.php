<?php

namespace App\Filament\Admin\Resources\AppExceptions\Pages;

use App\Filament\Admin\Resources\AppExceptions\AppExceptionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAppException extends EditRecord
{
    protected static string $resource = AppExceptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
