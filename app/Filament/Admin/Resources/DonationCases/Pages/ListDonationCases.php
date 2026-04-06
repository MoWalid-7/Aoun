<?php

namespace App\Filament\Admin\Resources\DonationCases\Pages;

use App\Filament\Admin\Resources\DonationCases\DonationCaseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDonationCases extends ListRecords
{
    protected static string $resource = DonationCaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
