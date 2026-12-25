<?php

namespace App\Filament\Pages;

use App\Filament\Forms\Components\ImageUpload;
use App\Filament\Support\Translated;
use App\Models\SiteSetting;
use App\Services\CvPdf;
use BackedEnum;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Lang;
use RuntimeException;

/**
 * Everything about the site that is not a list, on one page with five tabs.
 * كل إعدادات الموقع في صفحة واحدة من خمسة أقسام
 *
 * @property-read Schema $form
 */
class SiteSettings extends Page
{
    /**
     * Each one gets a field here, and a link on the site once it is filled in.
     * لكل واحد خانة هنا، ويظهر رابطه في الموقع بعد تعبئتها
     */
    public const SOCIAL_NETWORKS = [
        'linkedin' => 'LinkedIn',
        'x' => 'X',
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'youtube' => 'YouTube',
        'telegram' => 'Telegram',
    ];

    /**
     * Contrast WCAG asks of body text at its strictest level, so derived greys stay readable too.
     * أعلى درجة وضوح يطلبها المعيار العالمي للنصوص، لتبقى الألوان الرمادية مقروءة أيضًا
     */
    private const MIN_TEXT_CONTRAST = 7;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?int $navigationSort = 90;

    public ?array $data = [];

    public static function getNavigationGroup(): ?string
    {
        return __('admin.nav.administration');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.settings.title');
    }

    public function getTitle(): string
    {
        return __('admin.settings.title');
    }

    public function mount(): void
    {
        $this->fillForm();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make()->persistTabInQueryString()->tabs([
                    // Identity: name, headline, texts, photo and the icon of the browser tab.
                    // الهوية: الاسم والمسمّى والنصوص والصورة وأيقونة المتصفح
                    Tab::make(__('admin.settings.tabs.identity'))->key('identity')->schema([
                        $this->translatable('name', required: true),
                        $this->translatable('headline'),
                        $this->translatable('intro', textarea: true, maxLength: 500),
                        Translated::tabs(fn (string $locale) => [
                            Translated::richText("about.{$locale}")->label(__('admin.settings.fields.about')),
                        ]),
                        Grid::make(['default' => 1, 'md' => 2])->schema([
                            ImageUpload::make('photo')->label(__('admin.settings.fields.photo'))->directory('settings')->helperText(__('admin.settings.help.photo')),
                            $this->upload('favicon')
                                ->acceptedFileTypes(['image/png', 'image/svg+xml', 'image/x-icon', 'image/vnd.microsoft.icon'])
                                ->maxSize(512)
                                ->helperText(__('admin.settings.help.favicon')),
                        ]),
                    ]),
                    // Contact: email, phone, WhatsApp, place and social networks.
                    // التواصل: البريد والهاتف وواتساب والمكان ومواقع التواصل
                    Tab::make(__('admin.settings.tabs.contact'))->key('contact')->schema([
                        Grid::make(['default' => 1, 'md' => 3])->schema([
                            TextInput::make('email')->label(__('admin.settings.fields.email'))->email()->maxLength(255)->helperText(__('admin.settings.help.email')),
                            TextInput::make('phone')->label(__('admin.settings.fields.phone'))->tel()->maxLength(30)->extraInputAttributes(['dir' => 'ltr']),
                            TextInput::make('whatsapp')->label(__('admin.settings.fields.whatsapp'))->tel()->maxLength(30)->extraInputAttributes(['dir' => 'ltr'])
                                ->helperText(__('admin.settings.help.whatsapp')),
                        ]),
                        $this->translatable('location'),
                        Section::make(__('admin.settings.fields.social_links'))->schema([
                            Grid::make(['default' => 1, 'md' => 2])->schema([
                                TextInput::make('github_username')
                                    ->label(__('admin.settings.fields.github_username'))
                                    ->prefix('github.com/')
                                    ->regex('/^[a-z\d](?:[a-z\d]|-(?=[a-z\d])){0,38}$/i')
                                    ->helperText(__('admin.settings.help.github_username')),
                                ...collect(self::SOCIAL_NETWORKS)
                                    ->map(fn (string $label, string $network) => TextInput::make("social_links.{$network}")
                                        ->label($label)
                                        ->url()
                                        ->maxLength(255))
                                    ->values()
                                    ->all(),
                            ]),
                        ]),
                    ]),
                    // The CV files of each language, and the button that creates them.
                    // ملفات السيرة بكل لغة، والزر الذي ينشئها
                    Tab::make(__('admin.settings.tabs.cv'))->key('cv')->schema([
                        Section::make(__('admin.settings.fields.cv_files'))
                            ->description(fn () => $this->cvFilesHint(app(CvPdf::class)))
                            ->headerActions([$this->generateCvAction()])
                            ->schema([
                                Grid::make(['default' => 1, 'md' => 3])->schema(
                                    collect(config('app.locales'))
                                        ->map(fn (array $locale, string $code) => FileUpload::make("cv_files.{$code}")
                                            ->label($locale['name'])
                                            ->disk(SiteSetting::DISK)
                                            ->directory('cv')
                                            ->visibility('public')
                                            ->acceptedFileTypes(['application/pdf'])
                                            ->maxSize(5120)
                                            ->downloadable()
                                            // The model removes replaced files once the change is saved.
                                            // الموديل يحذف الملف المستبدل بعد حفظ التعديل
                                            ->deleteUploadedFileUsing(null))
                                        ->values()
                                        ->all(),
                                ),
                            ]),
                    ]),
                    // Appearance: the name in the top bar and the three colours.
                    // المظهر: الاسم في الشريط العلوي والألوان الثلاثة
                    Tab::make(__('admin.settings.tabs.appearance'))->key('appearance')->schema([
                        TextInput::make('brand')->label(__('admin.settings.fields.brand'))->maxLength(40)->placeholder('Main.Dev'),
                        Grid::make(['default' => 1, 'md' => 3])->schema([
                            $this->color('primary_color'),
                            $this->color('ink_color'),
                            $this->color('paper_color')->rule(fn (Get $get): Closure => function (string $attribute, mixed $value, Closure $fail) use ($get) {
                                if (Color::calculateContrastRatio($value, $get('ink_color')) < self::MIN_TEXT_CONTRAST) {
                                    $fail(__('admin.settings.low_contrast'));
                                }
                            }),
                        ]),
                    ]),
                    // What search engines and shared links show.
                    // ما يظهر في محركات البحث وعند مشاركة الرابط
                    Tab::make(__('admin.settings.tabs.seo'))->key('seo')->schema([
                        $this->translatable('seo_title', maxLength: 60),
                        $this->translatable('seo_description', textarea: true, maxLength: 160),
                        $this->upload('og_image')
                            ->acceptedFileTypes(['image/png', 'image/jpeg'])
                            ->maxSize(2048)
                            ->helperText(__('admin.settings.help.og_image')),
                    ]),
                ]),
            ]);
    }

    /**
     * The form with its save button, which Ctrl+S presses too.
     * النموذج مع زر الحفظ، ويعمل الحفظ من لوحة المفاتيح أيضًا
     */
    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')
                            ->label(__('admin.settings.save'))
                            ->submit('save')
                            ->keyBindings(['mod+s']),
                    ]),
                ]),
        ]);
    }

    /**
     * Saves the one row of settings, or creates it the first time.
     * يحفظ صف الإعدادات الوحيد، وينشئه في المرة الأولى
     */
    public function save(): void
    {
        $state = $this->form->getState();

        // Fields left empty are not kept.
        // الخانات الفارغة لا تُحفظ
        $state['social_links'] = array_filter($state['social_links'] ?? [], 'filled');
        $state['cv_files'] = array_filter($state['cv_files'] ?? [], 'filled');

        SiteSetting::query()->firstOrNew()->fill($state)->save();

        Notification::make()->success()->title(__('admin.settings.saved'))->send();
    }

    /**
     * Puts the saved values into the form, each text in all its languages.
     * يضع القيم المحفوظة في النموذج، وكل نص بكل لغاته
     */
    private function fillForm(): void
    {
        $settings = SiteSetting::query()->firstOrNew();

        $this->form->fill([
            ...$settings->attributesToArray(),
            ...Arr::mapWithKeys($settings->translatable, fn (string $attribute) => [$attribute => $settings->getTranslations($attribute)]),
        ]);
    }

    /**
     * The line above the CV files: ready, outdated, or to be uploaded by hand because no browser is installed.
     * السطر فوق ملفات السيرة: جاهزة أو قديمة، أو تُرفع يدويًا لعدم وجود متصفح على الجهاز
     */
    private function cvFilesHint(CvPdf $pdf): string
    {
        return __(match (true) {
            ! $pdf->isAvailable() => 'admin.settings.help.cv_files_upload_only',
            $pdf->isOutdated() => 'admin.settings.help.cv_files_outdated',
            default => 'admin.settings.help.cv_files',
        });
    }

    /**
     * Builds the PDF files from what the site shows, so they never fall behind the panel.
     * زر ينشئ ملفات السيرة من محتوى الموقع، فتبقى مطابقة له
     */
    private function generateCvAction(): Action
    {
        return Action::make('generateCv')
            ->label(__('admin.settings.generate_cv'))
            ->icon(Heroicon::OutlinedArrowPath)
            ->visible(fn () => app(CvPdf::class)->isAvailable())
            ->requiresConfirmation()
            ->modalDescription(__('admin.settings.generate_cv_confirm'))
            ->action(function () {
                try {
                    app(CvPdf::class)->generate();
                } catch (RuntimeException $e) {
                    report($e);
                    Notification::make()->danger()->title(__('admin.settings.generate_cv_failed'))->send();

                    return;
                }

                $this->data['cv_files'] = [];
                $this->fillForm();

                Notification::make()->success()->title(__('admin.settings.generate_cv_done'))->send();
            });
    }

    /**
     * A colour field.
     * خانة لون
     */
    private function color(string $name): ColorPicker
    {
        return ColorPicker::make($name)
            ->label(__("admin.settings.fields.{$name}"))
            ->helperText(__("admin.settings.help.{$name}"))
            ->required()
            ->regex('/^#[0-9a-fA-F]{6}$/');
    }

    /**
     * A field for a file that is kept as it is.
     * خانة لرفع ملف يُحفظ كما هو
     */
    private function upload(string $name): FileUpload
    {
        return FileUpload::make($name)
            ->label(__("admin.settings.fields.{$name}"))
            ->disk(SiteSetting::DISK)
            ->directory('settings')
            ->visibility('public')
            // The model removes replaced files once the change is saved.
            // الموديل يحذف الملف المستبدل بعد حفظ التعديل
            ->deleteUploadedFileUsing(null);
    }

    /**
     * One field per language, side by side. Where a text is required, only the main language is.
     * خانة لكل لغة بجانب بعضها، وإذا كان النص مطلوبًا فالمطلوب هو اللغة الأساسية فقط
     */
    private function translatable(string $name, bool $textarea = false, int $maxLength = 255, bool $required = false): Grid
    {
        $fields = [];

        foreach (config('app.locales') as $code => $locale) {
            $fields[] = ($textarea ? Textarea::make("{$name}.{$code}")->rows(4) : TextInput::make("{$name}.{$code}"))
                ->label(__("admin.settings.fields.{$name}")." ({$locale['name']})")
                ->required($required && $code === config('app.default_locale'))
                ->maxLength($maxLength)
                ->extraInputAttributes(['dir' => $locale['dir'], 'lang' => $code])
                ->placeholder(Lang::has($key = "admin.settings.placeholders.{$name}") ? __($key) : null);
        }

        return Grid::make(['default' => 1, 'lg' => 3])->schema($fields);
    }
}
