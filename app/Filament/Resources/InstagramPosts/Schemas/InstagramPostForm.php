<?php

namespace App\Filament\Resources\InstagramPosts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class InstagramPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Instagram Post Details')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('instagram_id')
                                ->label('Instagram ID')
                                ->disabled(),
                            TextInput::make('media_type')
                                ->label('Media Type')
                                ->disabled(),
                        ]),
                        Textarea::make('caption')
                            ->rows(4)
                            ->disabled(),
                        TextInput::make('permalink')
                            ->label('Post URL')
                            ->url()
                            ->disabled(),
                        TextInput::make('media_url')
                            ->label('Image URL')
                            ->url()
                            ->disabled(),
                        DateTimePicker::make('timestamp')
                            ->label('Posted At')
                            ->disabled(),
                    ]),
            ]);
    }
}
