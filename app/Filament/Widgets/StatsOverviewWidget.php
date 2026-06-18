<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $stats = cache()->remember('admin.widget.stats_overview', 120, function (): array {
            return [
                'totalArticles' => Article::count(),
                'publishedArticles' => Article::published()->count(),
                'draftArticles' => Article::where('status', 'draft')->count(),
                'totalCategories' => Category::count(),
                'totalUsers' => User::count(),
                'todayArticles' => Article::whereDate('created_at', today())->count(),
            ];
        });

        $totalArticles = $stats['totalArticles'];
        $publishedArticles = $stats['publishedArticles'];
        $draftArticles = $stats['draftArticles'];
        $totalCategories = $stats['totalCategories'];
        $totalUsers = $stats['totalUsers'];
        $todayArticles = $stats['todayArticles'];

        return [
            Stat::make('Total Articles', $totalArticles)
                ->description('All articles in the system')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary')
                ->chart([7, 12, 15, 18, 21, 24, $totalArticles])
                ->extraAttributes([
                    'class' => 'fi-wi-stats-overview-stat',
                ]),

            Stat::make('Published Articles', $publishedArticles)
                ->description('Live on the website')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->extraAttributes([
                    'class' => 'fi-wi-stats-overview-stat',
                ]),

            Stat::make('Draft Articles', $draftArticles)
                ->description('Pending publication')
                ->descriptionIcon('heroicon-m-pencil-square')
                ->color('warning')
                ->extraAttributes([
                    'class' => 'fi-wi-stats-overview-stat',
                ]),

            Stat::make('Categories', $totalCategories)
                ->description('Active categories')
                ->descriptionIcon('heroicon-m-tag')
                ->color('info')
                ->extraAttributes([
                    'class' => 'fi-wi-stats-overview-stat',
                ]),

            Stat::make('Total Users', $totalUsers)
                ->description('Registered users')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary')
                ->extraAttributes([
                    'class' => 'fi-wi-stats-overview-stat',
                ]),

            Stat::make('Today\'s Articles', $todayArticles)
                ->description('Created today')
                ->descriptionIcon('heroicon-m-calendar')
                ->color($todayArticles > 0 ? 'success' : 'gray')
                ->extraAttributes([
                    'class' => 'fi-wi-stats-overview-stat',
                ]),
        ];
    }
}
