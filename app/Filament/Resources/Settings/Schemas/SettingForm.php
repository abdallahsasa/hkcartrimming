<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('System Setting Details')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('key')
                                ->label('Setting Key')
                                ->disabled(fn (string $context) => $context === 'edit')
                                ->required()
                                ->maxLength(255)
                                ->helperText('The unique identifier for this setting (e.g., "phone_number", "google_analytics_id").'),
                            TextInput::make('group')
                                ->label('Group / Category')
                                ->placeholder('e.g., General, Contact, SEO')
                                ->maxLength(255),
                        ]),
                        Textarea::make('value')
                            ->label('Setting Value')
                            ->rows(5)
                            ->columnSpanFull()
                            ->helperText('The value of this configuration key. For google_analytics_code, enter a Measurement ID such as G-XXXXXXXXXX.'),
                    ]),
            ]);
    }
}
