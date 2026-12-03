<?php

namespace App\Filament\Admin\Resources\AppExceptions;

use App\Filament\Admin\Resources\AppExceptions\Pages\ListAppExceptions;
use App\Filament\Admin\Resources\AppExceptions\Pages\ViewAppException;
use App\Filament\Admin\Resources\AppExceptions\Schemas\AppExceptionForm;
use App\Filament\Admin\Resources\AppExceptions\Schemas\AppExceptionInfolist;
use App\Filament\Admin\Resources\AppExceptions\Tables\AppExceptionsTable;
use App\Models\AppException;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AppExceptionResource extends Resource
{
    protected static ?string $model = AppException::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'exception_class';

    public static function form(Schema $schema): Schema
    {
        return AppExceptionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AppExceptionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AppExceptionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAppExceptions::route('/'),
            'view' => ViewAppException::route('/{record}'),
        ];
    }
}
