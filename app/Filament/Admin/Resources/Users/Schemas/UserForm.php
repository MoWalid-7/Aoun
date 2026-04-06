<?php

namespace App\Filament\Admin\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                TextInput::make('password')
                    ->password(),
                Select::make('role')
                    ->options([
                        'admin' => 'Admin',
                        'donor' => 'Donor',
                        'foundation_admin' => 'Foundation admin'
                    ])
                    ->default('donor')
                    ->required(),
                TextInput::make('location'),
                TextInput::make('preferred_donation'),
                TextInput::make('google_id'),
                TextInput::make('facebook_id'),
            ]);
    }
}
