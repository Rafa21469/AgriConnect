<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\AdminFeeRevenueOverview;
use App\Filament\Widgets\AdminReportExportWidget;
use App\Filament\Widgets\FarmerDistributionByProvinceChart;
use App\Filament\Widgets\FarmerProductRegionDistributionChart;
use App\Filament\Widgets\GapoktanCashOverview;
use App\Filament\Widgets\HarvestByCommodityChart;
use App\Filament\Widgets\MonthlyAdminFeeChart;
use App\Filament\Widgets\MonthlySalesTransactionsChart;
use App\Filament\Widgets\ProductStockByCategoryChart;
use App\Filament\Widgets\SoldProductsByCategoryChart;
use App\Filament\Widgets\UserRegistrationsChart;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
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
            ->brandName('Agriconnect Admin')
            ->login()
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            ->colors([
                'primary' => Color::Emerald,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                AdminReportExportWidget::class,
                UserRegistrationsChart::class,
                AdminFeeRevenueOverview::class,
                GapoktanCashOverview::class,
                MonthlyAdminFeeChart::class,
                MonthlySalesTransactionsChart::class,
                HarvestByCommodityChart::class,
                FarmerProductRegionDistributionChart::class,
                FarmerDistributionByProvinceChart::class,
                ProductStockByCategoryChart::class,
                SoldProductsByCategoryChart::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
