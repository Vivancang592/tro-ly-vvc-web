<?php

namespace App\Filament\Widgets;

use App\Models\Click;
use App\Models\Download;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $sevenDaysAgo = now()->subDays(7);

        $totalDownloads = Download::query()->count();
        $recentDownloads = Download::query()->where('created_at', '>=', $sevenDaysAgo)->count();
        $totalClicks = Click::query()->count();
        $recentClicks = Click::query()->where('created_at', '>=', $sevenDaysAgo)->count();

        return [
            Stat::make('Tổng lượt tải', number_format($totalDownloads, 0, ',', '.'))
                ->description('Toàn bộ thời gian')
                ->descriptionIcon('heroicon-m-arrow-down-tray')
                ->color('primary'),
            Stat::make('Lượt tải 7 ngày', number_format($recentDownloads, 0, ',', '.'))
                ->description('7 ngày gần nhất')
                ->descriptionIcon('heroicon-m-clock')
                ->color('success'),
            Stat::make('Tổng lượt bấm', number_format($totalClicks, 0, ',', '.'))
                ->description('Toàn bộ thời gian')
                ->descriptionIcon('heroicon-m-cursor-arrow-rays')
                ->color('primary'),
            Stat::make('Lượt bấm 7 ngày', number_format($recentClicks, 0, ',', '.'))
                ->description('7 ngày gần nhất')
                ->descriptionIcon('heroicon-m-clock')
                ->color('success'),
        ];
    }
}
