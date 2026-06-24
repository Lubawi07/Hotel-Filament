<?php

namespace App\Filament\Resources\Transactions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->rowIndex()
                    ->label('ID'),
                TextColumn::make('booking_id')
                    ->formatStateUsing(function ($state, $record) {
                        return $record->booking->user->name .
                            ' - Room ' .
                            $record->booking->room->room_number;
                    })
                    ->label('Tamu'),
                TextColumn::make('payment_type')
                    ->label('Tipe'),
                TextColumn::make('payment_method')
                    ->label('Metode'),
                TextColumn::make('paid_at')
                    ->dateTime()
                    ->label('Dibayar Tanggal'),
                TextColumn::make('payment_status')
                    ->badge()
                    ->label('Status Pembayaran'),
                TextColumn::make('transaction_number')
                    ->label('Nomor Transaksi'),
                TextColumn::make('amount_paid')
                    ->money('idr')
                    ->label('Total'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->toggleable()
                    ->label('Dibuat'),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->toggleable()
                    ->label('Diupdate')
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
