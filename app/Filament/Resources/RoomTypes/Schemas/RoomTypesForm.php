<?php

namespace App\Filament\Resources\RoomTypes\Schemas;

use App\Enums\RoomTypes;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RoomTypesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Tipe Kamar')
                    ->schema([
                        Select::make('type')
                            ->options(RoomTypes::class)
                            ->native(false)
                            ->required()
                            ->label('Tipe kamar'),
                        TextInput::make('capacity')
                            ->numeric()
                            ->suffix('org')
                            ->required()
                            ->label('Kapasitas'),
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull()
                            ->required()
                            ->label('Deskripsi'),
                        // Toggle::make('status')
                        //     ->label('Active')
                        //     ->default(true),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
