<?php

namespace App\Filament\Resources\Transactions\Schemas;

use App\Enums\BookingStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentType;
use App\Models\Bookings;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Str;

class TransactionsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Transaction Information')
                    ->schema([
                        Select::make('booking_id')
                            ->options(Bookings::get()->mapWithKeys(fn($booking) => [
                                $booking->id => "{$booking->user->name} - Room {$booking->room->room_number}"
                            ]))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->label('Tamu')
                            // State untuk otomatis write price pada field total_price
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set) {
                                $booking = Bookings::find($state);
                                if ($booking) {
                                    $set('amount_paid', $booking->total_price);
                                }
                                // End of the state
                            }),
                        Select::make('payment_method')
                            ->options(PaymentMethod::class)
                            ->native(false)
                            ->required()
                            ->label('Metode pembayaran'),
                        // Payment_type harus sinkron dengan payment_method pada saat update state
                        Select::make('payment_type')
                            ->options(PaymentType::class)
                            ->native(false)
                            ->required()
                            ->label('Tipe pembayaran'),
                        Select::make('payment_status')
                            ->options(BookingStatus::class)
                            ->native(false)
                            ->required()
                            ->label('Status pembayaran'),
                    ])
                    ->columns(2),

                Section::make('Payment Detail')
                    ->schema([
                        TextInput::make('transaction_number')
                            ->default(fn() => 'TRX-' . Str::upper(Str::random(8)))
                            ->required()
                            ->label('Transaction Number'),
                        TextInput::make('amount_paid')
                            ->numeric()
                            ->prefix('Rp')
                            ->required()
                            ->readOnly(),
                        DateTimePicker::make('paid_at')
                            ->default(now())
                            ->seconds(false)
                            ->native(false),
                    ])
                    ->columns(2),

            ]);
    }
}
