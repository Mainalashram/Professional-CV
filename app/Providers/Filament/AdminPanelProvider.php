<?php

namespace App\Providers\Filament;

use App\Filament\Support\BrandButton;
use App\Http\Middleware\SetAdminLocale;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\BrandPalette;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Enums\UserMenuPosition;
use Filament\FontProviders\LocalFontProvider;
use Filament\Forms\Components\Field;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Infolists\Components\Entry;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Icons\Heroicon;
use Filament\Support\View\Components\ButtonComponent;
use Filament\Tables\Columns\Column;
use Filament\Tables\Filters\BaseFilter;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Str;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * The admin panel at /admin: its address, colours, font, languages and menu. Its pages are in app/Filament.
 * إعداد لوحة التحكم: الرابط والألوان والخط واللغات والقائمة
 */
class AdminPanelProvider extends PanelProvider
{
    public function boot(): void
    {
        // Fields, columns and filters take their label from admin.fields.{name}; "title.ar" reads admin.fields.title.
        // أسماء الحقول والأعمدة تُؤخذ تلقائيًا من ملف اللغة حسب اسم الحقل
        $label = fn (string $name): ?string => Lang::has($key = 'admin.fields.'.Str::before($name, '.')) ? __($key) : null;

        Field::configureUsing(fn (Field $field) => $field->label(fn () => $label($field->getName())));
        Column::configureUsing(fn (Column $column) => $column->label(fn () => $label($column->getName())));
        BaseFilter::configureUsing(fn (BaseFilter $filter) => $filter->label(fn () => $label($filter->getName())));
        Entry::configureUsing(fn (Entry $entry) => $entry->label(fn () => $label($entry->getName())));

        // No "create another" button in the windows that add something.
        // إخفاء زر الحفظ مع إضافة عنصر آخر
        CreateAction::configureUsing(fn (CreateAction $action) => $action->createAnother(false));

        // The browser sends a changed text by its place in the document. Inside a list that is deeper than the 10 levels Livewire accepts.
        // النص داخل قائمة يكون أعمق من الحد المسموح افتراضيًا، لذلك رُفع الحد
        config(['livewire.payload.max_nesting_depth' => 32]);

        // Buttons keep the exact colour chosen in the settings.
        // الأزرار تحافظ على اللون المختار في الإعدادات كما هو
        $this->app->bind(ButtonComponent::class, BrandButton::class);
    }

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            // The page where the owner changes the name, email and password.
            // صفحة تغيير الاسم والبريد وكلمة السر
            ->profile(isSimple: false)
            ->brandName(fn () => setting('brand') ?: setting('name') ?: config('app.name'))
            ->favicon(fn () => SiteSetting::current()?->fileUrl('favicon'))
            // The colours and the font of the site.
            // ألوان الموقع وخطه نفسهما
            ->colors(fn () => $this->colors())
            ->font('Cairo Variable', url: fn () => Vite::asset('resources/css/fonts.css'), provider: LocalFontProvider::class)
            ->darkMode()
            ->userMenu(position: UserMenuPosition::Sidebar)
            ->userMenuItems($this->localeMenuItems())
            // A link in the menu that opens the site in a new tab.
            // رابط في القائمة يفتح الموقع في نافذة جديدة
            ->navigationItems([
                NavigationItem::make('site')
                    ->label(fn () => __('admin.nav.view_site'))
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn () => route('home', ['locale' => app()->getLocale()]), shouldOpenInNewTab: true)
                    ->sort(1),
            ])
            // Additions above and below the login form.
            // إضافات فوق نموذج الدخول وتحته
            ->renderHook(PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, fn () => $this->needsFirstAdmin() ? view('filament.first-admin') : null)
            ->renderHook(PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, fn () => view('filament.locale-switcher'))
            // Every class in these folders appears in the panel by itself.
            // كل ملف يوضع في هذه المجلدات يظهر في اللوحة تلقائيًا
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
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            // Persistent so Livewire requests from the panel keep the chosen language.
            // لتبقى اللغة المختارة مع التحديثات الجزئية داخل اللوحة أيضًا
            ->middleware([SetAdminLocale::class], isPersistent: true)
            ->authMiddleware([
                Authenticate::class,
            ]);
    }

    /**
     * A fresh copy has no account yet, so the login page says how to create one. Only on the developer's machine.
     * النسخة الجديدة ليس فيها حساب، فتشرح صفحة الدخول كيف يُنشأ، على جهاز المطوّر فقط
     */
    private function needsFirstAdmin(): bool
    {
        return app()->isLocal() && User::query()->where('is_admin', true)->doesntExist();
    }

    /**
     * The colours of the panel, made from those in the site settings.
     * ألوان اللوحة، محسوبة من ألوان إعدادات الموقع
     *
     * @return array<string, array<int, string>>
     */
    private function colors(): array
    {
        $settings = SiteSetting::current();

        return $settings ? [
            'primary' => BrandPalette::from($settings->primary_color),
            'gray' => BrandPalette::neutral($settings->paper_color, $settings->ink_color),
        ] : [];
    }

    /**
     * The other languages, in the menu of the signed-in user.
     * اللغات الأخرى، في قائمة المستخدم
     *
     * @return array<string, Action>
     */
    private function localeMenuItems(): array
    {
        $items = [];

        foreach (config('app.locales') as $code => $locale) {
            $items["locale-{$code}"] = Action::make("locale-{$code}")
                ->label($locale['name'])
                ->icon(Heroicon::OutlinedLanguage)
                ->url(fn () => SetAdminLocale::switchUrl($code))
                ->hidden(fn () => app()->getLocale() === $code);
        }

        return $items;
    }
}
