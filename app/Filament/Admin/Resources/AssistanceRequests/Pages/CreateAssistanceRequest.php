<?php

namespace App\Filament\Admin\Resources\AssistanceRequests\Pages;

use App\Filament\Admin\Resources\AssistanceRequests\AssistanceRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAssistanceRequest extends CreateRecord
{
    protected static string $resource = AssistanceRequestResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
