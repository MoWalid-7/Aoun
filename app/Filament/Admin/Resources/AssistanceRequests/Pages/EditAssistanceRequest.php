<?php

namespace App\Filament\Admin\Resources\AssistanceRequests\Pages;

use App\Filament\Admin\Resources\AssistanceRequests\AssistanceRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAssistanceRequest extends EditRecord
{
    protected static string $resource = AssistanceRequestResource::class;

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
