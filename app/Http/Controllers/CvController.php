<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\SpokenLanguage;
use App\Models\Technology;
use App\Services\CvPdf;
use App\Services\GitHubProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * The public pages: the home page and the CV file. It takes the content from the models and gives it to the Blade files.
 * صفحات الموقع العامة: الصفحة الرئيسية وملف السيرة، يأخذ المحتوى من قاعدة البيانات ويعطيه لملفات العرض
 */
class CvController extends Controller
{
    /**
     * The address without a language opens in the one the browser asks for, or in the site's main language.
     * الرابط بدون لغة يفتح بلغة متصفح الزائر، وإن لم تكن موجودة فباللغة الأساسية
     */
    public function chooseLocale(Request $request): RedirectResponse
    {
        $locales = collect(config('app.locales'))->keys()
            ->sortBy(fn (string $locale) => $locale !== config('app.default_locale'))
            ->values()
            ->all();

        return redirect()
            ->route('home', ['locale' => $request->getPreferredLanguage($locales)])
            // Tells caches that the answer depends on the language of the visitor.
            // يخبر الذاكرة المؤقتة أن الرد يختلف حسب لغة الزائر
            ->header('Vary', 'Accept-Language');
    }

    /**
     * The home page. Every list holds only what is visible, in the order chosen in the panel.
     * الصفحة الرئيسية، وكل قائمة تضم العناصر الظاهرة فقط بالترتيب المختار في اللوحة
     */
    public function show(GitHubProfile $github): View
    {
        // One query for all projects, then two groups.
        // استعلام واحد لكل المشاريع، ثم تُقسم إلى مميزة وإضافية
        [$featured, $additional] = Project::query()->listed()->with('images')->get()->partition('is_featured');

        return view('cv.show', [
            // The page opens even before any content is added.
            // الصفحة تفتح حتى قبل إضافة أي محتوى
            'settings' => SiteSetting::current() ?? new SiteSetting,
            'featured' => $featured->values(),
            'additional' => $additional->values(),
            'technologies' => Technology::query()->listed()->get(),
            'experiences' => Experience::query()->listed()->get(),
            'education' => Education::query()->listed()->get(),
            'certificates' => Certificate::query()->listed()->get(),
            'skills' => Skill::query()->listed()->get(),
            'languages' => SpokenLanguage::query()->listed()->get(),
            'github' => $github->summary(),
        ]);
    }

    /**
     * The PDF of the current language. Until one exists, the same document opens in the browser, ready to print.
     * ملف السيرة بلغة الصفحة، وإذا لم يوجد ملف تُفتح السيرة نفسها في المتصفح جاهزة للطباعة
     */
    public function download(CvPdf $pdf): StreamedResponse|Response
    {
        $locale = app()->getLocale();

        return ($path = SiteSetting::current()?->cvFile($locale))
            ? SiteSetting::disk()->download($path, $pdf->fileName($locale))
            : response($pdf->html($locale));
    }
}
