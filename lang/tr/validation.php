<?php

// What a form says in Turkish when a field is filled in wrong. The name of the field takes the place of :attribute.
// رسائل النماذج بالتركية عند تعبئة خانة بشكل خاطئ، ويوضع اسم الخانة داخل الرسالة

return [
    'required' => ':attribute alanı zorunludur.',
    'string' => ':attribute alanı metin olmalıdır.',
    'email' => 'Geçerli bir e-posta adresi yazın, örneğin name@example.com.',
    'integer' => ':attribute alanı tam sayı olmalıdır.',
    'numeric' => ':attribute alanı sayı olmalıdır.',
    'array' => ':attribute alanı geçersiz.',
    'file' => ':attribute alanı dosya olmalıdır.',
    'image' => ':attribute alanı görsel olmalıdır.',
    'url' => ':attribute alanına tam bağlantı yazın, örneğin https://example.com.',
    'regex' => ':attribute alanının biçimi geçersiz.',
    'in' => 'Seçilen :attribute geçersiz.',
    'exists' => 'Seçilen :attribute bulunamadı.',
    'unique' => ':attribute zaten kullanılıyor.',
    'confirmed' => ':attribute onayı eşleşmiyor.',
    'current_password' => 'Mevcut parola yanlış.',
    'uploaded' => ':attribute yüklenemedi, tekrar deneyin.',
    'extensions' => ':attribute dosya türüne izin verilmiyor. İzin verilenler: :values.',
    'mimes' => ':attribute dosya türüne izin verilmiyor. İzin verilenler: :values.',
    'mimetypes' => ':attribute dosya türüne izin verilmiyor. İzin verilenler: :values.',
    'gte' => [
        'numeric' => ':attribute en az :value olmalıdır.',
    ],
    'max' => [
        'numeric' => ':attribute en fazla :max olabilir.',
        'string' => ':attribute en fazla :max karakter olabilir.',
        'file' => ':attribute en fazla :max kilobayt olabilir.',
        'array' => ':attribute en fazla :max öğe içerebilir.',
    ],
    'min' => [
        'numeric' => ':attribute en az :min olmalıdır.',
        'string' => ':attribute en az :min karakter olmalıdır.',
        'file' => ':attribute en az :min kilobayt olmalıdır.',
        'array' => ':attribute en az :min öğe içermelidir.',
    ],
    // Messages for one field only.
    // رسائل خاصة بخانة معينة
    'custom' => [
        'phone' => [
            'regex' => 'Telefon numarasını rakamlarla yazın, örneğin +90 500 000 00 00.',
        ],
    ],
    // Names of the fields inside the messages.
    // أسماء الخانات داخل الرسائل
    'attributes' => [
        'name' => 'Ad',
        'email' => 'E-posta',
        'phone' => 'Telefon',
        'body' => 'Mesaj',
    ],
];
