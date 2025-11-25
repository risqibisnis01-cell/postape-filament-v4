<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Reports\DashboardReport;
use App\Filament\Pages\Reports\InventoryReport;
use App\Filament\Pages\Reports\SalesReport;
use App\Filament\Pages\Reports\TrialBalance;
use App\Filament\Pages\Reports\IncomeStatement;
use App\Filament\Pages\Reports\BalanceSheet;
use App\Filament\Pages\Tenancy\EditCompanyProfile;
use App\Filament\Pages\Tenancy\RegisterCompany;
use App\Filament\Resources\Accounts\AccountResource;
use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Resources\Customers\CustomerResource;
use App\Filament\Resources\Departments\DepartmentResource;
use App\Filament\Resources\Employees\EmployeeResource;
use App\Filament\Resources\JournalEntries\JournalEntryResource;
use App\Filament\Resources\Positions\PositionResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Roles\RoleResource;
use App\Filament\Resources\SalesOrders\SalesOrderResource;
use App\Filament\Resources\StockOpnames\StockOpnameResource;
use App\Filament\Resources\StockTransactions\StockTransactionResource;
use App\Filament\Resources\Suppliers\SupplierResource;
use App\Filament\Resources\PurchaseOrders\PurchaseOrderResource;
use App\Filament\Resources\Users\UserResource;
use App\Http\Middleware\ApplyTenantTheme;
use App\Http\Middleware\SetSpatieTeam;
use App\Models\Company;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationBuilder;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use DiogoGPinto\AuthUIEnhancer\AuthUIEnhancerPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->spa()
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->tenant(Company::class, slugAttribute: 'slug')
            ->tenantRegistration(RegisterCompany::class)
            ->tenantProfile(EditCompanyProfile::class)
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->databaseNotifications()

            ->navigation(function (NavigationBuilder $builder): NavigationBuilder {
                return $builder->groups([
                    // 1. Dashboard
                    NavigationGroup::make()
                        ->items([
                            NavigationItem::make('Dashboard')
                                ->icon('heroicon-o-home')
                                ->isActiveWhen(fn(): bool => request()->routeIs('filament.admin.pages.dashboard'))
                                // FIXED: Use closure and getUrl() to handle tenant parameter automatically
                                ->url(fn() => Pages\Dashboard::getUrl()),
                        ]),

                    // 2. Master Data


                    // 3. Stock Management
                    NavigationGroup::make('Stock Management')
                        ->items([
                            ...(SupplierResource::canViewAny() ? SupplierResource::getNavigationItems() : []),
                            ...(PurchaseOrderResource::canViewAny() ? PurchaseOrderResource::getNavigationItems() : []),
                            ...(StockTransactionResource::canViewAny() ? StockTransactionResource::getNavigationItems() : []),
                            ...(StockOpnameResource::canViewAny() ? StockOpnameResource::getNavigationItems() : []),

                        ]),

                    // 4. Sales
                    NavigationGroup::make('Sales')
                        ->items([
                            ...(SalesOrderResource::canViewAny() ? SalesOrderResource::getNavigationItems() : []),
                            ...(CustomerResource::canViewAny() ? CustomerResource::getNavigationItems() : []),
                        ]),

                    // 5. Finance
                    NavigationGroup::make('Accounting')
                        ->items([
                            ...(AccountResource::canViewAny() ? AccountResource::getNavigationItems() : []),
                            ...(JournalEntryResource::canViewAny() ? JournalEntryResource::getNavigationItems() : []),
                        ]),

                    // 6. Reports
                    NavigationGroup::make('Reports')
                        ->items([
                            NavigationItem::make('Executive Dashboard')
                                ->icon('heroicon-o-chart-pie')
                                ->visible(fn(): bool => auth()->user()->can('view_financial_reports'))
                                ->isActiveWhen(fn(): bool => request()->routeIs('filament.admin.pages.reports.dashboard-report'))
                                ->url(fn() => DashboardReport::getUrl()),

                            NavigationItem::make('Sales Revenue')
                                ->icon('heroicon-o-currency-dollar')
                                ->visible(fn(): bool => auth()->user()->can('view_financial_reports'))
                                ->isActiveWhen(fn(): bool => request()->routeIs('filament.admin.pages.reports.sales-report'))
                                ->url(fn() => SalesReport::getUrl()),

                            NavigationItem::make('Inventory Valuation')
                                ->icon('heroicon-o-presentation-chart-line')
                                ->visible(fn(): bool => auth()->user()->can('view_financial_reports'))
                                ->isActiveWhen(fn(): bool => request()->routeIs('filament.admin.pages.reports.inventory-report'))
                                ->url(fn() => InventoryReport::getUrl()),

                            NavigationItem::make('Trial Balance')
                                ->icon('heroicon-o-scale')
                                ->visible(fn(): bool => auth()->user()->can('view_financial_reports'))
                                ->isActiveWhen(fn(): bool => request()->routeIs('filament.admin.pages.reports.trial-balance'))
                                ->url(fn() => TrialBalance::getUrl()),

                            NavigationItem::make('Income Statement')
                                ->icon('heroicon-o-document-currency-dollar')
                                ->visible(fn(): bool => auth()->user()->can('view_financial_reports'))
                                ->isActiveWhen(fn(): bool => request()->routeIs('filament.admin.pages.reports.income-statement'))
                                ->url(fn() => IncomeStatement::getUrl()),

                            NavigationItem::make('Balance Sheet')
                                ->icon('heroicon-o-building-library')
                                ->visible(fn(): bool => auth()->user()->can('view_financial_reports'))
                                ->isActiveWhen(fn(): bool => request()->routeIs('filament.admin.pages.reports.balance-sheet'))
                                ->url(fn() => BalanceSheet::getUrl()),
                        ]),

                    NavigationGroup::make('Master Data')
                        ->items([
                            ...(CategoryResource::canViewAny() ? CategoryResource::getNavigationItems() : []),
                            ...(ProductResource::canViewAny() ? ProductResource::getNavigationItems() : []),
                            ...(EmployeeResource::canViewAny() ? EmployeeResource::getNavigationItems() : []),
                            ...(DepartmentResource::canViewAny() ? DepartmentResource::getNavigationItems() : []),
                            ...(PositionResource::canViewAny() ? PositionResource::getNavigationItems() : []),
                            ...(UserResource::canViewAny() ? UserResource::getNavigationItems() : []),
                            ...(RoleResource::canViewAny() ? RoleResource::getNavigationItems() : []),
                        ]),


                ]);
            })

            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                //Widgets\AccountWidget::class,
                //Widgets\FilamentInfoWidget::class,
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
            ->tenantMiddleware([
                ApplyTenantTheme::class,
                SetSpatieTeam::class,
            ], isPersistent: true)
            ->plugins([
                AuthUIEnhancerPlugin::make()
                    ->showEmptyPanelOnMobile(false)
                    ->formPanelPosition('right')
                    ->formPanelWidth('40%')
                    ->emptyPanelBackgroundImageOpacity('70%')
                    ->emptyPanelBackgroundImageUrl('https://images.pexels.com/photos/466685/pexels-photo-466685.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2')
            ])
            //->login()
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
