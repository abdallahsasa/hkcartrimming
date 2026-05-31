<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestProjects extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => Project::query()->with('service')->latest()->limit(5)
            )
            ->columns([
                TextColumn::make('title')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('service.title')
                    ->label('Service'),
                TextColumn::make('vehicle_brand')
                    ->label('Brand'),
                TextColumn::make('vehicle_model')
                    ->label('Model'),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean(),
                TextColumn::make('completion_date')
                    ->label('Completed')
                    ->date(),
            ])
            ->recordUrl(
                fn (Project $record): string => "/admin/projects/{$record->id}/edit"
            )
            ->recordActions([
                EditAction::make()->url(fn (Project $record): string => "/admin/projects/{$record->id}/edit"),
            ]);
    }
}
