<?php

namespace App\Filament\Admin\Resources\DonationCases\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DonationCaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('target_amount')
                    ->required()
                    ->numeric(),
                TextInput::make('donated_amount')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('remaining_amount')
                    ->required()
                    ->numeric(),
                Select::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Active' => 'Active',
                        'Completed' => 'Completed',
                    ])
                    ->required()
                    ->default('Pending'),
                FileUpload::make('image_path')
                    ->image(),
                Select::make('category')
                    ->options([
                        'medical' => 'Medical',
                        'social' => 'Social',
                        'education' => 'Education',
                        'other' => 'Other',
                    ])
                    ->default('other'),
                Select::make('urgency')
                    ->options([
                        'Low' => 'Low',
                        'Medium' => 'Medium',
                        'High' => 'High',
                    ])
                    ->required()
                    ->default('Medium'),
                TextInput::make('location'),
                Select::make('foundation_id')
                    ->relationship('foundation', 'name')
                    ->required(),
            ]);
    }
}
