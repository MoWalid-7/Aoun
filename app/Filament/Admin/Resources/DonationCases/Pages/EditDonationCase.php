<?php

namespace App\Filament\Admin\Resources\DonationCases\Pages;

use App\Filament\Admin\Resources\DonationCases\DonationCaseResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDonationCase extends EditRecord
{
    protected static string $resource = DonationCaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
