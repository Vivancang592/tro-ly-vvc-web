<?php

namespace App\Filament\Widgets;

use App\Models\Click;
use App\Models\Download;
use Filament\Widgets\ChartWidget;

class DownloadsChart extends ChartWidget
{
    protected ?string $heading = 'Lượt tải và lượt bấm 30 ngày gần nhất';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $start = now()->subDays(29)->startOfDay();

        $downloads = Download::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $clicks = Click::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $labels = [];
        $downloadSeries = [];
        $clickSeries = [];

        for ($i = 0; $i < 30; $i++) {
            $day = $start->copy()->addDays($i);
            $key = $day->toDateString();

            $labels[] = $day->format('d/m');
            $downloadSeries[] = (int) ($downloads[$key] ?? 0);
            $clickSeries[] = (int) ($clicks[$key] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Lượt tải',
                    'data' => $downloadSeries,
                    'borderColor' => '#2563EB',
                    'backgroundColor' => 'rgba(37, 99, 235, 0.12)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Lượt bấm',
                    'data' => $clickSeries,
                    'borderColor' => '#38BDF8',
                    'backgroundColor' => 'rgba(56, 189, 248, 0.12)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
