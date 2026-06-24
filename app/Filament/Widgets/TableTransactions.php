<?php

namespace App\Filament\Widgets;

use App\Enums\BookingStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Transactions;

class TableTransactions extends TableWidget
{
    protected static ?string $heading = 'Transaksi terakhir';
    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => Transactions::query())
            ->columns([
                TextColumn::make('id')
                    ->rowIndex()
                    ->label('ID'),
                TextColumn::make('booking_id')
                    ->formatStateUsing(fn($record) => $record->booking->user->name . ' - Room ' . $record->booking->room->room_number)
                    ->label('Tamu'),
                TextColumn::make('payment_method')
                    ->label('Metode'),
                TextColumn::make('payment_status')
                    ->badge()
                    ->label('Status Pembayaran'),
                TextColumn::make('paid_at')
                    ->dateTime()
                    ->label('Dibayar Tanggal'),
            ])
            ->defaultPaginationPageOption(5)
            ->filters([
                SelectFilter::make('payment_status')
                    ->label('Status pembayaran')
                    ->options(BookingStatus::class)
                    ->native(false)
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
