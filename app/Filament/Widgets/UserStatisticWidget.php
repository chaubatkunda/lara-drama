<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UserStatisticWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $today = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek();
        $newUserToday = User::where('role', 'user')
            ->whereDate('created_at', $today)
            ->count();

        $newUserThisWeek = User::where('role', 'user')
            ->whereBetween('created_at', [$weekStart, Carbon::now()])
            ->count();

        $totalUser = User::where('role', 'admin')->count();
        return [
            Stat::make('Pngguna Baru Hari ini', $newUserToday)
                ->description('Total Hari ini')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
            Stat::make('Pngguna Baru Minggu ini', $newUserThisWeek)
                ->description('Total Hari ini')
                ->descriptionIcon('heroicon-m-user-plus')
                ->color('primary'),
            Stat::make('Total Pengguna', $totalUser)
                ->description('Total Hari ini')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
        ];
    }
}
