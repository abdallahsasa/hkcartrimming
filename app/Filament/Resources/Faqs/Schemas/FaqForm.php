<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('FAQ Details')
                    ->schema([
                        Select::make('service_id')
                            ->relationship('service', 'title')
                            ->label('Related Service')
                            ->searchable()
                            ->preload()
                            ->placeholder('General FAQ')
                            ->helperText('Leave blank to display as a general FAQ.'),

                        Tabs::make('Translations')
                            ->tabs([
                                Tabs\Tab::make('English')
                                    ->icon('heroicon-o-language')
                                    ->schema([
                                        TextInput::make('question')
                                            ->required()
                                            ->maxLength(255),
                                        Textarea::make('answer')
                                            ->required()
                                            ->rows(4)
                                            ->maxLength(1000),
                                    ]),
                                Tabs\Tab::make('Arabic (العربية)')
                                    ->icon('heroicon-o-language')
                                    ->schema([
                                        TextInput::make('question_ar')
                                            ->label('Question (Arabic)')
                                            ->required()
                                            ->maxLength(255),
                                        Textarea::make('answer_ar')
                                            ->label('Answer (Arabic)')
                                            ->required()
                                            ->rows(4)
                                            ->maxLength(1000),
                                    ]),
                            ])
                            ->columnSpanFull(),

                        Grid::make(2)->schema([
                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0)
                                ->required(),
                            Toggle::make('is_active')
                                ->label('Active')
                                ->default(true)
                                ->required(),
                        ]),
                    ]),
            ]);
    }
}
