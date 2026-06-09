<?php

namespace App\Filament\Resources\Leads\Schemas;

use App\Models\Lead;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->schema([
                    Section::make('Inquiry Details')
                        ->columnSpan(2)
                        ->schema([
                            Grid::make(2)->schema([
                                TextInput::make('name')
                                    ->disabled()
                                    ->required(),
                                TextInput::make('phone')
                                    ->tel()
                                    ->disabled()
                                    ->required(),
                            ]),
                            TextInput::make('email')
                                ->label('Email Address')
                                ->email()
                                ->disabled(),
                            Textarea::make('message')
                                ->rows(6)
                                ->disabled()
                                ->required()
                                ->columnSpanFull(),
                        ]),
                    Grid::make(1)
                        ->columnSpan(1)
                        ->schema([
                            Section::make('Lead Status')
                                ->schema([
                                    Select::make('status')
                                        ->options(Lead::getStatuses())
                                        ->required()
                                        ->default(Lead::STATUS_NEW),
                                ]),
                            Section::make('Referrer Meta')
                                ->schema([
                                    TextInput::make('source')
                                        ->label('Referral Source')
                                        ->placeholder('e.g. Website Footer / Contact Page')
                                        ->disabled(),
                                    TextInput::make('page_url')
                                        ->label('Submission Page URL')
                                        ->url()
                                        ->disabled(),
                                ]),
                        ]),
                ]),
            ]);
    }
}
