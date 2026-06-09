<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Schemas\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->schema([
                    Section::make('Customer Review Details')
                        ->columnSpan(2)
                        ->schema([
                            Grid::make(2)->schema([
                                TextInput::make('customer_name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('vehicle')
                                    ->placeholder('e.g. Golf GTI / Audi A4')
                                    ->maxLength(255),
                            ]),
                            Select::make('rating')
                                ->label('Rating')
                                ->options([
                                    5 => '⭐⭐⭐⭐⭐ (5 Stars)',
                                    4 => '⭐⭐⭐⭐ (4 Stars)',
                                    3 => '⭐⭐⭐ (3 Stars)',
                                    2 => '⭐⭐ (2 Stars)',
                                    1 => '⭐ (1 Star)',
                                ])
                                ->default(5)
                                ->required(),
                            
                            Tabs::make('Review Translations')
                                ->tabs([
                                    Tabs\Tab::make('English')
                                        ->icon('heroicon-o-language')
                                        ->schema([
                                            Textarea::make('review')
                                                ->required()
                                                ->rows(4)
                                                ->maxLength(2000),
                                        ]),
                                    Tabs\Tab::make('Arabic (العربية)')
                                        ->icon('heroicon-o-language')
                                        ->schema([
                                            Textarea::make('review_ar')
                                                ->label('Review (Arabic)')
                                                ->rows(4)
                                                ->maxLength(2000),
                                        ]),
                                ])
                                ->columnSpanFull(),
                        ]),
                    Grid::make(1)
                        ->columnSpan(1)
                        ->schema([
                            Section::make('Avatar')
                                ->schema([
                                    SpatieMediaLibraryFileUpload::make('testimonial_image')
                                        ->collection('testimonial_image')
                                        ->label('Customer Photo')
                                        ->image()
                                        ->avatar()
                                        ->alignCenter(),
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
