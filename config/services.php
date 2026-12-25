<?php

// Settings of programs and services outside Laravel.
// إعدادات البرامج والخدمات الموجودة خارج لارافيل

return [

    // The browser that prints the CV to PDF. Left empty, an installed Chrome or Edge is found automatically.
    // المتصفح الذي يطبع ملفات السيرة، وإذا تُرك فارغًا يُبحث عنه تلقائيًا
    'cv' => [
        'browser' => env('CV_BROWSER'),
    ],

];
