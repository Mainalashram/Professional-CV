<?php

// What a form says in Arabic when a field is filled in wrong. The name of the field takes the place of :attribute.
// رسائل النماذج بالعربية عند تعبئة خانة بشكل خاطئ، ويوضع اسم الخانة داخل الرسالة

return [
    'required' => 'حقل :attribute مطلوب.',
    'string' => 'حقل :attribute يجب أن يكون نصًا.',
    'email' => 'اكتب بريدًا إلكترونيًا صحيحًا، مثل name@example.com.',
    'integer' => 'حقل :attribute يجب أن يكون رقمًا صحيحًا.',
    'numeric' => 'حقل :attribute يجب أن يكون رقمًا.',
    'array' => 'حقل :attribute غير صالح.',
    'file' => 'حقل :attribute يجب أن يكون ملفًا.',
    'image' => 'حقل :attribute يجب أن يكون صورة.',
    'url' => 'اكتب الرابط كاملًا في حقل :attribute، مثل https://example.com.',
    'regex' => 'صيغة حقل :attribute غير صحيحة.',
    'in' => 'القيمة المختارة في :attribute غير صالحة.',
    'exists' => 'القيمة المختارة في :attribute غير موجودة.',
    'unique' => 'قيمة :attribute مستخدمة من قبل.',
    'confirmed' => 'تأكيد :attribute غير مطابق.',
    'current_password' => 'كلمة المرور الحالية غير صحيحة.',
    'uploaded' => 'تعذّر رفع :attribute، حاول مرة أخرى.',
    'extensions' => 'نوع الملف في :attribute غير مسموح. الأنواع المسموحة: :values.',
    'mimes' => 'نوع الملف في :attribute غير مسموح. الأنواع المسموحة: :values.',
    'mimetypes' => 'نوع الملف في :attribute غير مسموح. الأنواع المسموحة: :values.',
    'gte' => [
        'numeric' => 'حقل :attribute يجب ألا يقل عن :value.',
    ],
    'max' => [
        'numeric' => 'حقل :attribute يجب ألا يزيد عن :max.',
        'string' => 'حقل :attribute يجب ألا يزيد عن :max حرفًا.',
        'file' => 'حجم :attribute يجب ألا يزيد عن :max كيلوبايت.',
        'array' => 'حقل :attribute يجب ألا يحتوي أكثر من :max عناصر.',
    ],
    'min' => [
        'numeric' => 'حقل :attribute يجب ألا يقل عن :min.',
        'string' => 'حقل :attribute يجب ألا يقل عن :min أحرف.',
        'file' => 'حجم :attribute يجب ألا يقل عن :min كيلوبايت.',
        'array' => 'حقل :attribute يجب أن يحتوي :min عناصر على الأقل.',
    ],
    // Messages for one field only.
    // رسائل خاصة بخانة معينة
    'custom' => [
        'phone' => [
            'regex' => 'اكتب رقم الهاتف بالأرقام، مثل ‎+90 500 000 00 00.',
        ],
    ],
    // Names of the fields inside the messages.
    // أسماء الخانات داخل الرسائل
    'attributes' => [
        'name' => 'الاسم',
        'email' => 'البريد الإلكتروني',
        'phone' => 'الهاتف',
        'body' => 'الرسالة',
    ],
];
