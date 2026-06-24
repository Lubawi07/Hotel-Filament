<?php

namespace App\Filament\Widgets;

use App\Models\Bookings;
use App\Models\Transactions;
use App\Models\Rooms;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    // protected ?string $heading = 'Dashboard Overview';
    // protected ?string $description = 'Summary of current system statistics.';
    protected function getStats(): array
    {

        $userCount = User::count();
        $bookingCount = Bookings::count();
        $transactionCount = Transactions::count();
        $roomCount = Rooms::count();
        $monthIncome = Transactions::query()
            ->where('payment_status', 'selesai')
            ->whereBetween('paid_at', [
                now()->startOfMonth(),
                now()->endOfMonth()
            ])
            // ->whereMonth('paid_at', now()->month)
            // ->whereYear('paid_at', now()->year)
            ->sum('amount_paid');

        return [
            // User model
            Stat::make('Total user', $userCount)
                ->icon(Heroicon::User),
            // Booking model
            Stat::make('Total reservasi', $bookingCount)
                ->icon(Heroicon::CalendarDays),
            // Payment model
            Stat::make('Total transaksi', $transactionCount)
                ->icon(Heroicon::CreditCard),
            // Room model
            Stat::make('Total ruangan', $roomCount)
                ->icon(Heroicon::HomeModern),
            // Pendapatan perbulan
            Stat::make(
                'Pendapatan Bulan Ini',
                'Rp ' . number_format($monthIncome, 0, ',', '.')
            )
                ->icon(Heroicon::Banknotes)
                ->description($monthIncome== 0 ? "Tidak ada data baru" : "{$monthIncome} data masuk")
                ->descriptionColor($monthIncome == 0 ? 'danger' : 'success')
        ];
    }

    protected function getColumns(): int|array
    {
        return 3; //Set widget in 5 items on 1 row
    }

}
