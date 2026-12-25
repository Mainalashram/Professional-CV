<?php

// Texts of the error pages in English, by the number of the error.
// نصوص صفحات الأخطاء بالإنجليزية، حسب رقم الخطأ

return [
    'home' => 'Back to home',
    'retry' => 'Try again',
    403 => ['title' => 'You do not have access', 'text' => 'This page is for the owner of the site.'],
    404 => ['title' => 'Page not found', 'text' => 'The link may have changed or the page was removed. The full CV is on the home page.'],
    419 => ['title' => 'Page expired', 'text' => 'The page was open for a long time. Reload it and send the form again.'],
    429 => ['title' => 'Too many requests', 'text' => 'Many requests arrived from you in a short time. Wait a minute and try again.'],
    500 => ['title' => 'An unexpected error occurred', 'text' => 'The site had a problem and it has been logged. Try again shortly.'],
    503 => ['title' => 'Site under maintenance', 'text' => 'I am making a few improvements. The site will be back shortly.'],
];
