<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestLeads extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => Lead::query()->latest()->limit(5)
            )
            ->columns([
                TextColumn::make('name')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('phone'),
                TextColumn::make('email')
                    ->label('Email Address')
                    ->placeholder('N/A'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Lead::STATUS_NEW => 'danger',
                        Lead::STATUS_CONTACTED => 'warning',
                        Lead::STATUS_CONVERTED => 'success',
                        Lead::STATUS_IGNORED => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => Lead::getStatuses()[$state] ?? $state),
                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime(),
            ])
            ->recordUrl(
                fn (Lead $record): string => "/admin/leads/{$record->id}/edit"
            )
            ->recordActions([
                EditAction::make()->url(fn (Lead $record): string => "/admin/leads/{$record->id}/edit"),
            ]);
    }
}
