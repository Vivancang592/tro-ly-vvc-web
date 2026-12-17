<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\Pages\Dashboard;
use App\Filament\Pages\EditProfile;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Assets\Css;
use Filament\Support\Colors\Color;
use Filament\View\PanelsIconAlias;
use App\Models\Setting;
use App\Support\AdminIcons;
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
            ->path(Setting::adminPath())
            ->login()
            ->profile(EditProfile::class, isSimple: false)
            ->brandName('Trợ Lý Vvc')
            ->font('Be Vietnam Pro')
            ->colors([
                'primary' => Color::Blue,
            ])
            ->darkMode(true)
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('13.75rem')
            ->globalSearch(false)
            ->collapsibleNavigationGroups(false)
            // Biểu tượng cửa sổ có mũi tên cho nút đóng/mở menu bên.
            ->icons([
                PanelsIconAlias::TOPBAR_OPEN_SIDEBAR_BUTTON => AdminIcons::sidebarExpand(),
                PanelsIconAlias::TOPBAR_CLOSE_SIDEBAR_BUTTON => AdminIcons::sidebarCollapse(),
                PanelsIconAlias::SIDEBAR_EXPAND_BUTTON => AdminIcons::sidebarExpand(),
                PanelsIconAlias::SIDEBAR_COLLAPSE_BUTTON => AdminIcons::sidebarCollapse(),
            ])
            ->assets([
                Css::make('admin')->relativePublicPath('assets/css/admin.css'),
            ])
            ->navigationGroups([
                NavigationGroup::make('Tiếp thị'),
                NavigationGroup::make('Nội dung'),
                NavigationGroup::make('Ứng dụng'),
                NavigationGroup::make('Hệ thống'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
