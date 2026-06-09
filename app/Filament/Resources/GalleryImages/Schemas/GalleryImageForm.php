<?php

namespace App\Filament\Resources\GalleryImages\Schemas;

use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Schemas\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GalleryImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->schema([
                    Section::make('Gallery details')
                        ->columnSpan(2)
                        ->schema([
                            Select::make('service_id')
                                ->relationship('service', 'title')
                                ->label('Related Service')
                                ->searchable()
                                ->preload(),
                            Select::make('project_id')
                                ->relationship('project', 'title')
                                ->label('Related Project')
                                ->searchable()
                                ->preload(),

                            Tabs::make('Translations')
                                ->tabs([
                                    Tabs\Tab::make('English')
                                        ->icon('heroicon-o-language')
                                        ->schema([
                                            TextInput::make('title')
                                                ->maxLength(255),
                                            TextInput::make('alt_text')
                                                ->label('Alt Text')
                                                ->maxLength(255)
                                                ->helperText('SEO image alt tag (English).'),
                                        ]),
                                    Tabs\Tab::make('Arabic (العربية)')
                                        ->icon('heroicon-o-language')
                                        ->schema([
                                            TextInput::make('title_ar')
                                                ->label('Title (Arabic)')
                                                ->maxLength(255),
                                            TextInput::make('alt_text_ar')
                                                ->label('Alt Text (Arabic)')
                                                ->maxLength(255)
                                                ->helperText('SEO image alt tag (Arabic).'),
                                        ]),
                                ])
                                ->columnSpanFull(),
                        ]),
                    Grid::make(1)
                        ->columnSpan(1)
                        ->schema([
                            Section::make('Image')
                                ->schema([
                                    SpatieMediaLibraryFileUpload::make('gallery')
                                        ->collection('gallery')
                                        ->image()
                                        ->imageEditor()
                                        ->required(),
                                ]),
                            Section::make('Visibility')
                                ->schema([
                                    Toggle::make('is_active')
                                        ->label('Active')
                                        ->default(true)
                                        ->required(),
                                    TextInput::make('sort_order')
                                        ->label('Sort Order')
                                        ->numeric()
                                        ->default(0)
                                        ->required(),
                                ]),
                        ]),
                ]),
            ]);
    }
}
