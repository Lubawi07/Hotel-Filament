<?php

namespace App\Filament\Resources\Rooms\Tables;

use App\Enums\RoomStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

use Filament\Tables\Table;

class RoomsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->rowIndex()
                    ->label('ID'),
                ImageColumn::make('room_image')
                    ->label('Gambar')
                    // ->square()
                    ->imageWidth(200)
                    ->imageHeight(100),
                TextColumn::make('room_number')
                    ->formatStateUsing(fn($state)=> "Room {$state}")
                    ->label('Kamar No'),
                TextColumn::make('room_type.type')
                    ->label('Tipe Kamar'),
                TextColumn::make('room_price')
                    ->money('IDR')
                    ->weight(FontWeight::SemiBold)
                    ->label('Harga'),
                TextColumn::make('status')
                    ->badge()
                    ->label('Status'),
            ])
            ->filters([
                //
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
