<?php

namespace App\Filament\Admin\Resources\DonationCases\Pages;

use App\Filament\Admin\Resources\DonationCases\DonationCaseResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDonationCase extends CreateRecord
{
    protected static string $resource = DonationCaseResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
