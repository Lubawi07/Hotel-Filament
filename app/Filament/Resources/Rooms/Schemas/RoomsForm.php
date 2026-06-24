<?php

namespace App\Filament\Resources\Rooms\Schemas;

use App\Enums\RoomStatus;
use App\Models\room_types;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RoomsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Room Information')
                    ->description('Informasi dasar kamar')
                    ->schema([
                        TextInput::make('room_number')
                            ->required()
                            ->maxLength(10)
                            ->label('Room Number'),
                        Select::make('room_type_id')
                            ->options(room_types::query()->pluck('type', 'id'))
                            ->preload()
                            ->native(false)
                            ->required()
                            ->label('Room Type'),
                        FileUpload::make('room_image')
                            ->image()
                            ->directory('rooms')
                            ->imageEditor()
                            ->columnSpanFull()
                            ->required()
                            ->label('Room Image')
                    ])
                    ->columns(2),

                Section::make('Room Configuration')
                    ->description('Harga dan status kamar')
                    ->schema([
                        TextInput::make('room_price')
                            ->numeric()
                            ->prefix('Rp')
                            ->columnSpanFull()
                            ->required()
                            ->label('Room Price'),
                        ToggleButtons::make('status')
                            ->options(RoomStatus::class)
                            ->required()
                            ->inline()
                            ->default(RoomStatus::MAINTENANCE)
                            ->label('Status')
                    ])
            ]);
    }
}
