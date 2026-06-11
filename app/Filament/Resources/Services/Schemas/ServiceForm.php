<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Schemas\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->schema([
                        Section::make('General Information')
                            ->columnSpan(2)
                            ->schema([
                                TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique('services', 'slug', ignoreRecord: true)
                                    ->helperText('The URL-friendly slug used for navigation (e.g. car-seat-upholstery).'),
                                
                                Tabs::make('Translations')
                                    ->tabs([
                                        Tabs\Tab::make('English')
                                            ->icon('heroicon-o-language')
                                            ->schema([
                                                TextInput::make('title')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),
                                                Textarea::make('short_description')
                                                    ->rows(3)
                                                    ->required()
                                                    ->maxLength(500)
                                                    ->helperText('A brief summary of the service displayed on listings.'),
                                                RichEditor::make('description')
                                                    ->required(),
                                            ]),
                                        Tabs\Tab::make('Arabic (العربية)')
                                            ->icon('heroicon-o-language')
                                            ->schema([
                                                TextInput::make('title_ar')
                                                    ->label('Title (Arabic)')
                                                    ->required()
                                                    ->maxLength(255),
                                                Textarea::make('short_description_ar')
                                                    ->label('Short Description (Arabic)')
                                                    ->rows(3)
                                                    ->required()
                                                    ->maxLength(500)
                                                    ->helperText('A brief summary of the service displayed on listings in Arabic.'),
                                                RichEditor::make('description_ar')
                                                    ->label('Description (Arabic)')
                                                    ->required(),
                                            ]),
                                    ])
                                    ->columnSpanFull(),
                            ]),

                        Grid::make(1)
                            ->columnSpan(1)
                            ->schema([
                                Section::make('Status & Order')
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label('Active Status')
                                            ->default(true)
                                            ->required(),
                                        TextInput::make('sort_order')
                                            ->label('Sort Order')
                                            ->numeric()
                                            ->default(0)
                                            ->required(),
                                    ]),

                                Section::make('Featured Image')
                                    ->schema([
                                        SpatieMediaLibraryFileUpload::make('featured_image')
                                            ->collection('service_featured')
                                            ->image()
                                            ->imageEditor()
                                            ->required(),
                                    ]),
                            ]),
                    ]),

                Section::make('Service Gallery')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('service_gallery')
                            ->collection('service_gallery')
                            ->multiple()
                            ->image()
                            ->imageEditor()
                            ->reorderable(),
                    ])
                    ->columnSpanFull(),

                Section::make('SEO Metadata')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Tabs::make('SEO Translations')
                            ->tabs([
                                Tabs\Tab::make('English SEO')
                                    ->schema([
                                        TextInput::make('meta_title')
                                            ->maxLength(255),
                                        Textarea::make('meta_description')
                                            ->rows(3)
                                            ->maxLength(255),
                                    ]),
                                Tabs\Tab::make('Arabic SEO')
                                    ->schema([
                                        TextInput::make('meta_title_ar')
                                            ->label('Meta Title (Arabic)')
                                            ->maxLength(255),
                                        Textarea::make('meta_description_ar')
                                            ->label('Meta Description (Arabic)')
                                            ->rows(3)
                                            ->maxLength(255),
                                    ]),
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
