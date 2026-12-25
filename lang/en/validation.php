<?php

// What a form says in English when a field is filled in wrong. Laravel brings the other messages itself.
// رسائل النماذج بالإنجليزية عند تعبئة خانة بشكل خاطئ، وباقي الرسائل موجودة في لارافيل نفسه

return [
    // Messages for one field only.
    // رسائل خاصة بخانة معينة
    'custom' => [
        'phone' => [
            'regex' => 'Write the phone number in digits, such as +90 500 000 00 00.',
        ],
    ],
    // Names of the fields inside the messages.
    // أسماء الخانات داخل الرسائل
    'attributes' => [
        'body' => 'message',
    ],
];
