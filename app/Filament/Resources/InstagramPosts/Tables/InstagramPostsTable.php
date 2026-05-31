<?php

namespace App\Filament\Resources\InstagramPosts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InstagramPostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('media_url')
                    ->label('Thumbnail')
                    ->square()
                    ->width(50)
                    ->height(50),
                TextColumn::make('caption')
                    ->searchable()
                    ->limit(60)
                    ->wrap(),
                TextColumn::make('media_type')
                    ->label('Type')
                    ->badge()
                    ->color('info'),
                TextColumn::make('permalink')
                    ->label('Instagram Link')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn ($record) => $record->permalink)
                    ->openUrlInNewTab()
                    ->color('primary')
                    ->placeholder('No link'),
                TextColumn::make('timestamp')
                    ->label('Posted At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('timestamp', 'desc')
            ->filters([
                //
            ])
            ->headerActions([
                Action::make('sync_instagram')
                    ->label('Sync Feed Now')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->action(function () {
                        try {
                            \Illuminate\Support\Facades\Artisan::call('instagram:sync');
                            \Filament\Notifications\Notification::make()
                                ->title('Instagram feed synced successfully.')
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            \Filament\Notifications\Notification::make()
                                ->title('Instagram sync failed')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
