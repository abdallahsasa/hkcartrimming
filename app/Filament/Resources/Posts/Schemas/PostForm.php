<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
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

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->schema([
                        Grid::make(1)
                            ->columnSpan(2)
                            ->schema([
                                Section::make('Article Content')
                                    ->schema([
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
                                                        
                                                        TextInput::make('slug')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->unique('posts', 'slug', ignoreRecord: true),

                                                        Textarea::make('excerpt')
                                                            ->label('Summary / Excerpt')
                                                            ->rows(3)
                                                            ->maxLength(500)
                                                            ->required(),

                                                        RichEditor::make('content')
                                                            ->label('Body Content')
                                                            ->required(),
                                                    ]),

                                                Tabs\Tab::make('Arabic (العربية)')
                                                    ->icon('heroicon-o-language')
                                                    ->schema([
                                                        TextInput::make('title_ar')
                                                            ->label('Title (Arabic)')
                                                            ->maxLength(255),

                                                        Textarea::make('excerpt_ar')
                                                            ->label('Summary / Excerpt (Arabic)')
                                                            ->rows(3)
                                                            ->maxLength(500),

                                                        RichEditor::make('content_ar')
                                                            ->label('Body Content (Arabic)'),
                                                    ]),
                                            ])
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Grid::make(1)
                            ->columnSpan(1)
                            ->schema([
                                Section::make('Publishing Settings')
                                    ->schema([
                                        Toggle::make('is_published')
                                            ->label('Published')
                                            ->default(false)
                                            ->required(),

                                        DateTimePicker::make('published_at')
                                            ->label('Publish Date')
                                            ->native(false)
                                            ->default(now()),
                                    ]),

                                Section::make('Featured Image')
                                    ->schema([
                                        SpatieMediaLibraryFileUpload::make('post_featured')
                                            ->collection('post_featured')
                                            ->label('Cover Photo')
                                            ->image()
                                            ->imageEditor()
                                            ->required(),
                                    ]),
                            ]),
                    ]),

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
