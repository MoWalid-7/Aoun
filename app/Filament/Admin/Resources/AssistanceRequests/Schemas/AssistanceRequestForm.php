<?php

namespace App\Filament\Admin\Resources\AssistanceRequests\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AssistanceRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('foundation_id')
                    ->relationship('foundation', 'name')
                    ->required(),
                Textarea::make('details')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('file_paths')
                    ->required(),
                Select::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Approved' => 'Approved',
                        'Rejected' => 'Rejected',
                    ])
                    ->required()
                    ->default('Pending'),
            ]);
    }
}
