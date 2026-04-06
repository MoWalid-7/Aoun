<?php

namespace App\Filament\Admin\Resources\Donations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DonationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('donation_case_id')
                    ->relationship('donationCase', 'title')
                    ->required(),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                TextInput::make('transaction_id'),
                Select::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Success' => 'Success',
                        'Failed' => 'Failed',
                    ])
                    ->required()
                    ->default('Pending'),
            ]);
    }
}
