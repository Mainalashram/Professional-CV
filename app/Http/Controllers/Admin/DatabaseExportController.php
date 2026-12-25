<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DatabaseExport;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Sends a copy of the database as a download. Nothing of it stays on the server.
 * يرسل نسخة قاعدة البيانات للتنزيل مباشرة، ولا تبقى منها نسخة على الخادم
 */
class DatabaseExportController extends Controller
{
    public function __invoke(): StreamedResponse
    {
        return response()->streamDownload(
            fn () => DatabaseExport::stream(function (string $sql) {
                echo $sql;
            }),
            'cv-'.now()->format('Y-m-d-Hi').'.sql',
            ['Content-Type' => 'application/sql', 'Cache-Control' => 'no-store, private'],
        );
    }
}
