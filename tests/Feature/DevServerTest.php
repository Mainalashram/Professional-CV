<?php

// The design while working on the site: a dev server is used as long as it runs, and forgotten when it was closed by force.
// التصميم أثناء العمل على الموقع: يُستعمل خادم التطوير ما دام يعمل، ويُنسى إذا أُغلق فجأة

use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Vite;

beforeEach(function () {
    // A stand-in for "npm run dev": something that answers, and the file with its address.
    // بديل عن خادم التطوير: برنامج صغير يُجيب، وملف فيه عنوانه
    $this->server = stream_socket_server('tcp://127.0.0.1:0');
    $this->hotFile = storage_path('framework/testing/hot-'.getmypid());

    File::put($this->hotFile, 'http://'.stream_socket_get_name($this->server, false));
    Vite::useHotFile($this->hotFile);
    $this->app->detectEnvironment(fn () => 'local');
});

afterEach(fn () => File::delete($this->hotFile));

it('takes the design from the dev server while it runs', function () {
    (new AppServiceProvider($this->app))->boot();

    expect(Vite::isRunningHot())->toBeTrue();
});

it('goes back to the finished design when the dev server was closed by force', function () {
    fclose($this->server);

    (new AppServiceProvider($this->app))->boot();

    expect(Vite::isRunningHot())->toBeFalse();
});
