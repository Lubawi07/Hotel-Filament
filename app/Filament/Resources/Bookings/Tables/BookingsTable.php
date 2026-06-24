<?php

namespace App\Filament\Resources\Bookings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID'),
                TextColumn::make('user.name')
                    ->searchable()
                    ->label('Tamu'),
                TextColumn::make('room.room_number')
                    ->formatStateUsing(fn($state)=> "Room {$state}")
                    ->label('Nomor Kamar'),
                TextColumn::make('check_in_date')
                    ->datetime()
                    ->label('Masuk'),
                TextColumn::make('check_out_date')
                    ->dateTime()
                    ->label('Keluar'),
                TextColumn::make('status')
                    ->badge()
                    ->label('Status'),
                TextColumn::make('total_price')
                    ->money('IDR')
                    ->weight(FontWeight::SemiBold)
                    ->label('Total'),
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
