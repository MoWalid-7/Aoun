<?php

namespace App\Filament\Admin\Resources\DonationCases;

use App\Filament\Admin\Resources\DonationCases\Pages\CreateDonationCase;
use App\Filament\Admin\Resources\DonationCases\Pages\EditDonationCase;
use App\Filament\Admin\Resources\DonationCases\Pages\ListDonationCases;
use App\Filament\Admin\Resources\DonationCases\Schemas\DonationCaseForm;
use App\Filament\Admin\Resources\DonationCases\Tables\DonationCasesTable;
use App\Models\DonationCase;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DonationCaseResource extends Resource
{
    protected static ?string $model = DonationCase::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return DonationCaseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DonationCasesTable::configure($table);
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
            'index' => ListDonationCases::route('/'),
            'create' => CreateDonationCase::route('/create'),
            'edit' => EditDonationCase::route('/{record}/edit'),
        ];
    }
}
