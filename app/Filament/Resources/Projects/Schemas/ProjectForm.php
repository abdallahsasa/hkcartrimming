<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Schemas\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProjectForm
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
                                Section::make('Case Study / Project Details')
                                    ->schema([
                                        TextInput::make('slug')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique('projects', 'slug', ignoreRecord: true),

                                        Select::make('service_id')
                                            ->relationship('service', 'title')
                                            ->required()
                                            ->searchable()
                                            ->preload(),
                                    ]),

                                Section::make('Vehicle & Location Details')
                                    ->schema([
                                        Grid::make(3)->schema([
                                            TextInput::make('vehicle_brand')
                                                ->required()
                                                ->maxLength(100),
                                            TextInput::make('vehicle_model')
                                                ->required()
                                                ->maxLength(100),
                                            TextInput::make('vehicle_year')
                                                ->numeric(),
                                        ]),
                                        Grid::make(2)->schema([
                                            TextInput::make('location')
                                                ->maxLength(255),
                                            DatePicker::make('completion_date')
                                                ->native(false)
                                                ->maxDate(now()),
                                        ]),
                                    ]),

                                Section::make('Case Study Content')
                                    ->schema([
                                        Tabs::make('Project Translations')
                                            ->tabs([
                                                Tabs\Tab::make('English')
                                                    ->icon('heroicon-o-language')
                                                    ->schema([
                                                        TextInput::make('title')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->live(onBlur: true)
                                                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),
                                                        Textarea::make('problem_description')
                                                            ->label('Before / The Problem')
                                                            ->rows(3)
                                                            ->maxLength(1000),
                                                        RichEditor::make('work_completed')
                                                            ->label('Work Done')
                                                            ->required(),
                                                        Textarea::make('materials_used')
                                                            ->label('Materials & Specs')
                                                            ->rows(2)
                                                            ->maxLength(500),
                                                        Textarea::make('result_summary')
                                                            ->label('After / Results')
                                                            ->rows(2)
                                                            ->maxLength(1000),
                                                    ]),
                                                Tabs\Tab::make('Arabic (العربية)')
                                                    ->icon('heroicon-o-language')
                                                    ->schema([
                                                        TextInput::make('title_ar')
                                                            ->label('Title (Arabic)')
                                                            ->required()
                                                            ->maxLength(255),
                                                        Textarea::make('problem_description_ar')
                                                            ->label('Before / The Problem (Arabic)')
                                                            ->rows(3)
                                                            ->maxLength(1000),
                                                        RichEditor::make('work_completed_ar')
                                                            ->label('Work Done (Arabic)')
                                                            ->required(),
                                                        Textarea::make('materials_used_ar')
                                                            ->label('Materials & Specs (Arabic)')
                                                            ->rows(2)
                                                            ->maxLength(500),
                                                        Textarea::make('result_summary_ar')
                                                            ->label('After / Results (Arabic)')
                                                            ->rows(2)
                                                            ->maxLength(1000),
                                                    ]),
                                            ])
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Grid::make(1)
                            ->columnSpan(1)
                            ->schema([
                                Section::make('Status & Showcase')
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label('Visible on Website')
                                            ->default(true)
                                            ->required(),
                                        Toggle::make('is_featured')
                                            ->label('Featured Project')
                                            ->default(false)
                                            ->required(),
                                    ]),

                                Section::make('Before Images')
                                    ->schema([
                                        SpatieMediaLibraryFileUpload::make('project_before')
                                            ->collection('project_before')
                                            ->multiple()
                                            ->maxFiles(5)
                                            ->image()
                                            ->imageEditor()
                                            ->required(),
                                    ]),

                                Section::make('After Images')
                                    ->schema([
                                        SpatieMediaLibraryFileUpload::make('project_after')
                                            ->collection('project_after')
                                            ->multiple()
                                            ->maxFiles(5)
                                            ->image()
                                            ->imageEditor()
                                            ->required(),
                                    ]),
                            ]),
                    ]),

                Section::make('Project Showcase Gallery')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('project_gallery')
                            ->collection('project_gallery')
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
