<?php

namespace App\Filament\Resources\Bookings\Schemas;

use App\Enums\BookingStatus;
use App\Models\Rooms;
use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class BookingsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([

                Section::make('Booking Information')
                    ->description('Informasi booking')
                    ->schema([

                        Select::make('user_id')
                            ->options(User::query()->pluck('name', 'id'))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->label('Guest'),

                        Select::make('room_id')
                            ->options(Rooms::query()->pluck('room_number', 'id'))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->label('Room Number')
                            // State untuk otomatis write price pada field total_price
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set) {
                                $room = Rooms::find($state);
                                if ($room) {
                                    $set('total_price', $room->room_price);
                                }
                                // End of the state
                            }),

                        DateTimePicker::make('check_in_date')
                            ->native(false)
                            ->default(now())
                            ->required()
                            ->label('Check In'),

                        DateTimePicker::make('check_out_date')
                            ->native(false)
                            ->required()
                            ->after('check_in_date')
                            ->label('Check Out'),

                    ])
                    ->columns(2),

                Section::make('Booking Status')
                    ->description('Status booking')
                    ->schema([

                        Select::make('status')
                            ->options(BookingStatus::class)
                            ->default(BookingStatus::PENDING)
                            ->required()
                            ->native(false)
                            ->label('Status'),

                        TextInput::make('total_price')
                            ->numeric()
                            ->prefix('Rp')
                            ->readOnly()
                            ->label('Total Price')

                    ])
                    ->columns(2),

            ]);
    }
}
