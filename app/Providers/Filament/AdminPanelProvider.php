<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('Kabar Jogja Admin')
            ->brandLogo(asset('images/logo-kj.png'))
            ->brandLogoHeight('5rem')
            ->favicon(asset('images/logo-rbtv.png'))
            ->colors([
                'primary' => Color::rgb('rgb(37, 99, 235)'),    // Blue-600
                'danger' => Color::rgb('rgb(220, 38, 38)'),     // Red-600
                'gray' => Color::rgb('rgb(75, 85, 99)'),        // Gray-600
                'info' => Color::rgb('rgb(14, 165, 233)'),      // Sky-500
                'success' => Color::rgb('rgb(34, 197, 94)'),    // Green-500
                'warning' => Color::rgb('rgb(245, 158, 11)'),   // Amber-500
            ])
            ->font('Inter')
            ->maxContentWidth('full')
            ->globalSearch(false)
            ->sidebarCollapsibleOnDesktop()
            ->unsavedChangesAlerts()
            ->databaseNotifications()
            ->navigationGroups([
                'Content Management',
                'Media',
                'System',
                'Settings',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                \App\Filament\Widgets\WriterWorkflowWidget::class,
                \App\Filament\Widgets\SupervisorWorkflowWidget::class,
                \App\Filament\Widgets\RedakturWorkflowWidget::class,
                \App\Filament\Widgets\StatsOverviewWidget::class,
                \App\Filament\Widgets\ArticlesChartWidget::class,
                \App\Filament\Widgets\LatestArticlesWidget::class,
                AccountWidget::class,
                // FilamentInfoWidget::class,
            ])
            ->databaseNotificationsPolling('30s')
            ->plugins([
                \Jeffgreco13\FilamentBreezy\BreezyCore::make()
                    ->myProfile(
                        shouldRegisterUserMenu: true,
                        shouldRegisterNavigation: false,
                        hasAvatars: false,
                        slug: 'my-profile'
                    )
                    ->enableTwoFactorAuthentication(
                        force: false,
                    ),
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->viteTheme('resources/css/filament/admin/theme.css');
    }
}
