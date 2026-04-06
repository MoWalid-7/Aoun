<?php

namespace App\Filament\Admin\Resources\AssistanceRequests;

use App\Filament\Admin\Resources\AssistanceRequests\Pages\CreateAssistanceRequest;
use App\Filament\Admin\Resources\AssistanceRequests\Pages\EditAssistanceRequest;
use App\Filament\Admin\Resources\AssistanceRequests\Pages\ListAssistanceRequests;
use App\Filament\Admin\Resources\AssistanceRequests\Schemas\AssistanceRequestForm;
use App\Filament\Admin\Resources\AssistanceRequests\Tables\AssistanceRequestsTable;
use App\Models\AssistanceRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AssistanceRequestResource extends Resource
{
    protected static ?string $model = AssistanceRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return AssistanceRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssistanceRequestsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssistanceRequests::route('/'),
            'create' => CreateAssistanceRequest::route('/create'),
            'edit' => EditAssistanceRequest::route('/{record}/edit'),
        ];
    }
}
