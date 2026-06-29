<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class ArticlesChartWidget extends ChartWidget
{
    protected static ?int $sort = 5;

    protected ?string $pollingInterval = null;

    public function getHeading(): string
    {
        return __('articles_published_last_7_days');
    }

    protected function getData(): array
    {
        $startDate = Carbon::today()->subDays(6);
        $endDate = Carbon::today()->endOfDay();

        $countsByDay = Article::query()
            ->whereNotNull('published_at')
            ->whereBetween('published_at', [$startDate, $endDate])
            ->selectRaw('DATE(published_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $data = [];
        $labels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dayKey = $date->toDateString();
            $labels[] = $date->format('d M');
            $data[] = (int) ($countsByDay[$dayKey] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => __('published_articles'),
                    'data' => $data,
                    'borderColor' => '#2563eb',
                    'backgroundColor' => 'rgba(37, 99, 235, 0.1)',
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
