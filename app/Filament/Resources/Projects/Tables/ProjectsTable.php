<?php

namespace App\Filament\Resources\Projects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('project_after')
                    ->collection('project_after')
                    ->label('After Trim')
                    ->circular()
                    ->width(40)
                    ->height(40),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('service.title')
                    ->label('Service')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('vehicle_brand')
                    ->label('Brand')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vehicle_model')
                    ->label('Model')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vehicle_year')
                    ->label('Year')
                    ->numeric()
                    ->sortable(),
                ToggleColumn::make('is_active')
                    ->label('Active'),
                ToggleColumn::make('is_featured')
                    ->label('Featured'),
                TextColumn::make('completion_date')
                    ->date()
                    ->sortable(),
            ])
            ->defaultSort('completion_date', 'desc')
            ->filters([
                SelectFilter::make('service_id')
                    ->relationship('service', 'title')
                    ->label('Filter by Service')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
