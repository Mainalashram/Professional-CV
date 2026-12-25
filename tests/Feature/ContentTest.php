<?php

// The content in the panel: adding, editing, ordering, hiding and deleting, with the pictures.
// المحتوى في اللوحة: الإضافة والتعديل والترتيب والإخفاء والحذف مع الصور

use App\Filament\Resources\Certificates\Pages\ManageCertificates;
use App\Filament\Resources\Education\Pages\ManageEducation;
use App\Filament\Resources\Experiences\Pages\ManageExperiences;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Filament\Resources\Skills\Pages\ManageSkills;
use App\Filament\Resources\SpokenLanguages\Pages\ManageSpokenLanguages;
use App\Filament\Resources\Technologies\Pages\ManageTechnologies;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Skill;
use App\Models\SpokenLanguage;
use App\Models\Technology;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Console\ServeCommand;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('public');
    createSite();
    Filament::setCurrentPanel('admin');
    $this->actingAs(createAdmin());
});

it('adds a project in three languages with its picture converted to WebP', function () {
    Livewire::test(CreateProject::class)
        ->fillForm([
            'title' => ['ar' => 'متجر', 'en' => 'Store', 'tr' => 'Mağaza'],
            'description' => ['ar' => '<p>وصف <strong>المتجر</strong></p>', 'en' => '<p>About the store</p>'],
            'tags' => ['ar' => ['Laravel', 'MySQL'], 'en' => [], 'tr' => []],
            'live_url' => 'https://example.com',
            'cover_image' => UploadedFile::fake()->image('cover.jpg', 2400, 1350),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $project = Project::sole();
    expect($project->getTranslations('title'))->toBe(['ar' => 'متجر', 'en' => 'Store', 'tr' => 'Mağaza'])
        ->and($project->getTranslations('tags'))->toBe(['ar' => ['Laravel', 'MySQL']])
        ->and($project->is_featured)->toBeTrue();

    foreach (['thumb', 'medium', 'large'] as $size) {
        Storage::disk('public')->assertExists("{$project->cover_image}/{$size}.webp");
    }

    $this->get('/en')->assertSee('Store')->assertSee('About the store')->assertSee("{$project->cover_image}/large.webp", false)
        ->assertSee('width="1920" height="1080"', false);
    $this->get('/tr')->assertSee('Mağaza');
});

it('asks for the title in the main language only', function () {
    Livewire::test(CreateProject::class)
        ->fillForm(['title' => ['ar' => '', 'en' => 'Only English'], 'live_url' => 'not a link'])
        ->call('create')
        ->assertHasFormErrors(['title.ar' => 'required', 'live_url' => 'url']);

    expect(Project::count())->toBe(0);
});

it('removes the old picture when a project gets a new one or is deleted', function () {
    $project = Project::create(['title' => ['ar' => 'متجر'], 'cover_image' => 'projects/old']);
    Storage::disk('public')->put('projects/old/large.webp', 'x');

    Livewire::test(EditProject::class, ['record' => $project->getRouteKey()])
        // The upload field takes the old picture out before it adds the new one.
        // خانة الرفع تزيل الصورة القديمة قبل إضافة الجديدة
        ->set('data.cover_image', [])
        ->fillForm(['cover_image' => UploadedFile::fake()->image('new.png', 1200, 800)])
        ->call('save')
        ->assertHasNoFormErrors();

    $new = $project->refresh()->cover_image;
    Storage::disk('public')->assertMissing('projects/old/large.webp');
    Storage::disk('public')->assertExists("{$new}/large.webp");

    Livewire::test(EditProject::class, ['record' => $project->getRouteKey()])->callAction(DeleteAction::class);

    expect(Project::count())->toBe(0);
    Storage::disk('public')->assertMissing("{$new}/large.webp");
});

it('keeps the screenshots of each device, in the order they were given', function () {
    $picture = fn (string $name, int $width, int $height) => UploadedFile::fake()->image($name, $width, $height);

    Livewire::test(CreateProject::class)
        ->fillForm([
            'title' => ['ar' => 'متجر'],
            'screens' => [
                'desktop' => [$picture('a.jpg', 1440, 900), $picture('b.jpg', 1440, 900)],
                'mobile' => [$picture('c.jpg', 390, 844)],
            ],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $project = Project::sole();
    [$first, $second] = $project->screens()['desktop']->pluck('path')->all();
    [$phone] = $project->screens()['mobile']->pluck('path')->all();
    expect($project->screens()->keys()->all())->toBe(['desktop', 'mobile'])
        ->and($project->preview)->toBe($first);
    Storage::disk('public')->assertExists(["{$first}/large.webp", "{$second}/large.webp", "{$phone}/large.webp"]);

    $edit = fn () => Livewire::test(EditProject::class, ['record' => $project->getRouteKey()]);
    $page = $edit();
    expect(array_values($page->get('data.screens.desktop')))->toBe([$first, $second]);

    $page->set('data.screens.desktop', array_reverse($page->get('data.screens.desktop')))->call('save')->assertHasNoFormErrors();
    expect($project->refresh()->screens()['desktop']->pluck('path')->all())->toBe([$second, $first]);

    $edit()->set('data.screens.desktop', ['only' => $second])->call('save')->assertHasNoFormErrors();
    expect($project->refresh()->images->pluck('path')->all())->toEqualCanonicalizing([$second, $phone]);
    Storage::disk('public')->assertMissing("{$first}/large.webp");

    $edit()->callAction(DeleteAction::class);
    expect(ProjectImage::count())->toBe(0);
    Storage::disk('public')->assertMissing(["{$second}/large.webp", "{$phone}/large.webp"]);
});

it('lets the development server know where uploads wait until they are saved', function () {
    expect(ServeCommand::$passthroughVariables)->toContain('TEMP', 'TMP');
});

it('refuses files that are not pictures', function () {
    Livewire::test(CreateProject::class)
        ->fillForm(['title' => ['ar' => 'متجر'], 'cover_image' => UploadedFile::fake()->create('script.php', 10, 'text/x-php')])
        ->call('create')
        ->assertHasFormErrors(['cover_image']);
});

it('finds projects by a title in any language', function () {
    [$store, $other] = [Project::create(['title' => ['ar' => 'متجر', 'en' => 'Store']]), Project::create(['title' => ['ar' => 'لعبة', 'en' => 'Game']])];

    Livewire::test(ListProjects::class)->searchTable('Store')->assertCanSeeTableRecords([$store])->assertCanNotSeeTableRecords([$other]);
});

it('adds, edits, orders, hides and deletes', function (string $page, string $model, array $data, array $change, string $text) {
    Livewire::test($page)->callAction(CreateAction::class, data: $data)->assertHasNoFormErrors();
    $first = $model::sole();
    $second = $first->replicate(['sort_order']);
    $second->save();

    Livewire::test($page)->callAction(TestAction::make(EditAction::class)->table($first), data: $change)->assertHasNoFormErrors();
    $this->get('/ar')->assertOk()->assertSee($text);

    Livewire::test($page)->call('reorderTable', [(string) $second->id, (string) $first->id]);
    expect($model::listed()->pluck('id')->all())->toBe([$second->id, $first->id]);

    Livewire::test($page)->call('updateTableColumnState', 'is_visible', (string) $first->id, false);
    expect($model::listed()->pluck('id')->all())->toBe([$second->id]);
    $this->get('/ar')->assertDontSee($text);

    Livewire::test($page)->callAction(TestAction::make(DeleteAction::class)->table($first));
    expect($model::sole()->id)->toBe($second->id);
})->with([
    'experience' => [ManageExperiences::class, Experience::class, ['role' => ['ar' => 'مطور'], 'start_year' => 2020], ['role' => ['ar' => 'مطور أول']], 'مطور أول'],
    'education' => [ManageEducation::class, Education::class, ['degree' => ['ar' => 'بكالوريوس'], 'start_year' => 2018, 'end_year' => 2022], ['degree' => ['ar' => 'ماجستير']], 'ماجستير'],
    'certificates' => [ManageCertificates::class, Certificate::class, ['title' => ['ar' => 'إكسل'], 'year' => 2021], ['title' => ['ar' => 'إكسل متقدم']], 'إكسل متقدم'],
    'technologies' => [ManageTechnologies::class, Technology::class, ['name' => 'Vue', 'icon' => 'vuedotjs'], ['name' => 'Vue.js'], 'Vue.js'],
    'skills' => [ManageSkills::class, Skill::class, ['name' => ['ar' => 'تصميم'], 'level' => 80], ['name' => ['ar' => 'تصميم الواجهات']], 'تصميم الواجهات'],
    'languages' => [ManageSpokenLanguages::class, SpokenLanguage::class, ['name' => ['ar' => 'الألمانية']], ['level' => ['ar' => 'مبتدئ جدًا']], 'مبتدئ جدًا'],
]);

it('attaches the certificate file and removes it with the certificate', function () {
    Livewire::test(ManageCertificates::class)
        ->callAction(CreateAction::class, data: ['title' => ['ar' => 'إكسل'], 'file' => UploadedFile::fake()->create('excel.pdf', 120, 'application/pdf')])
        ->assertHasNoFormErrors();

    $certificate = Certificate::sole();
    Storage::disk('public')->assertExists($certificate->file);
    $this->get('/ar')->assertSee($certificate->fileUrl(), false);

    $certificate->delete();
    Storage::disk('public')->assertMissing($certificate->file);
});

it('accepts a degree with its year of graduation only', function () {
    Livewire::test(ManageEducation::class)
        ->callAction(CreateAction::class, data: ['degree' => ['ar' => 'بكالوريوس'], 'end_year' => 2026])
        ->assertHasNoFormErrors();

    $this->get('/ar')->assertSee('تخرّج 2026');
});

it('changes a line inside a list, in a dialog and on a page', function () {
    $list = '<ul><li><p>First</p></li><li><p>Second</p></li></ul>';
    $line = 'content.0.content.1.content.0.content.0.text';
    $experience = Experience::create(['role' => ['ar' => 'مؤسس'], 'start_year' => 2017, 'description' => ['ar' => $list]]);
    $project = Project::create(['title' => ['ar' => 'متجر'], 'description' => ['ar' => $list]]);

    // The browser sends the path of the changed text, which is longer than Livewire accepts by default.
    // المتصفح يرسل مسار النص المعدّل، وهو أطول من المسموح افتراضيًا
    Livewire::test(ManageExperiences::class)
        ->mountAction(TestAction::make(EditAction::class)->table($experience))
        ->set("mountedActions.0.data.description.ar.{$line}", 'In a dialog')
        ->callMountedAction()
        ->assertHasNoFormErrors();
    Livewire::test(EditProject::class, ['record' => $project->id])
        ->set("data.description.ar.{$line}", 'On a page')
        ->call('save')
        ->assertHasNoFormErrors();

    expect($experience->refresh()->getTranslation('description', 'ar'))->toContain('First', 'In a dialog')->not->toContain('Second')
        ->and($project->refresh()->getTranslation('description', 'ar'))->toContain('First', 'On a page')->not->toContain('Second');
});

it('does not accept an end before the start', function () {
    Livewire::test(ManageExperiences::class)
        ->callAction(CreateAction::class, data: ['role' => ['ar' => 'مطور'], 'start_year' => 2022, 'end_year' => 2020])
        ->assertHasFormErrors(['end_year']);
});
