<?php

namespace App\Filament\Widgets;

use App\Models\File;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStatsOverview extends BaseWidget
{
    // The widget will auto-refresh its data every 5 seconds
    protected ?string $pollingInterval = '5s';

    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->description('Registered users in the system')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
                
            Stat::make('Total Files', File::count())
                ->description('All documents managed')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),
                
            Stat::make('Pending Approvals', File::where('status', 'pending_approval')->count())
                ->description('Files waiting for approval')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
        ];
    }
}
