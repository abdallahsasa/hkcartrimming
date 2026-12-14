<?php

namespace App\Filament\Resources\Leads\Tables;

use App\Models\Lead;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class LeadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('phone')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email Address')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Lead::STATUS_NEW => 'danger',
                        Lead::STATUS_CONTACTED => 'warning',
                        Lead::STATUS_CONVERTED => 'success',
                        Lead::STATUS_IGNORED => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => Lead::getStatuses()[$state] ?? $state)
                    ->sortable(),
                TextColumn::make('source')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('page_url')
                    ->label('Page URL')
                    ->searchable()
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Submitted At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options(Lead::getStatuses())
                    ->label('Filter by Status'),
                SelectFilter::make('source')
                    ->options(fn () => Lead::distinct()->whereNotNull('source')->pluck('source', 'source')->toArray())
                    ->label('Filter by Source'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('export_csv')
                        ->label('Export CSV')
                        ->icon('heroicon-o-document-arrow-down')
                        ->action(function (Collection $records) {
                            $headers = [
                                "Content-type" => "text/csv",
                                "Content-Disposition" => "attachment; filename=leads-export-" . now()->format('Y-m-d-His') . ".csv",
                                "Pragma" => "no-cache",
                                "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                                "Expires" => "0"
                            ];

                            $sanitizeCsvCell = static function (?string $value): string {
                                if ($value === null || $value === '') {
                                    return '';
                                }
                                // Neutralize spreadsheet formula injection
                                if (preg_match('/^[=+\-@\t\r]/', $value)) {
                                    return "'" . $value;
                                }

                                return $value;
                            };

                            $callback = function () use ($records, $sanitizeCsvCell) {
                                $file = fopen('php://output', 'w');
                                fputcsv($file, ['ID', 'Name', 'Phone', 'Email', 'Message', 'Source', 'Page URL', 'Status', 'Submitted At']);

                                foreach ($records as $record) {
                                    fputcsv($file, [
                                        $record->id,
                                        $sanitizeCsvCell($record->name),
                                        $sanitizeCsvCell($record->phone),
                                        $sanitizeCsvCell($record->email),
                                        $sanitizeCsvCell($record->message),
                                        $sanitizeCsvCell($record->source),
                                        $sanitizeCsvCell($record->page_url),
                                        $sanitizeCsvCell($record->status),
                                        $record->created_at->format('Y-m-d H:i:s'),
                                    ]);
                                }
                                fclose($file);
                            };

                            return response()->stream($callback, 200, $headers);
                        }),
                ]),
            ]);
    }
}
