<?php

namespace App\Filament\Widgets;

use App\Enums\BookingStatus;
use App\Models\Bookings;
use Filament\Actions\BulkActionGroup;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Str;

class TableBookings extends TableWidget
{
    protected static ?string $heading = 'Reservasi terbaru';
    protected static ?int $sort = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Bookings::query())
            ->columns([
                TextColumn::make('id')
                    ->rowIndex()
                    ->label('ID'),
                TextColumn::make('user.name')
                    ->description(fn ($record) => Str::limit($record->user->email))
                    ->label('Tamu'),
                TextColumn::make('status')
                    ->badge()
                    ->label('Status'),
                TextColumn::make('total_price')
                    ->money('IDR')
                    ->weight(FontWeight::SemiBold)
                    ->label('Total'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->label('Dipesan')
            ])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('Tidak ada data terbaru')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        BookingStatus::PENDING->value => 'Diproses',
                        BookingStatus::CONFIRMED->value => 'Dikonfirmasi',
                        BookingStatus::CANCELLED->value => 'Dibatalkan',
                        BookingStatus::COMPLETED->value => 'Selesai'
                    ])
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
