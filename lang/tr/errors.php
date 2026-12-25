<?php

// Texts of the error pages in Turkish, by the number of the error.
// نصوص صفحات الأخطاء بالتركية، حسب رقم الخطأ

return [
    'home' => 'Ana sayfaya dön',
    'retry' => 'Tekrar dene',
    403 => ['title' => 'Erişim izniniz yok', 'text' => 'Bu sayfa site sahibine özeldir.'],
    404 => ['title' => 'Sayfa bulunamadı', 'text' => 'Bağlantı değişmiş ya da sayfa kaldırılmış olabilir. Özgeçmişin tamamı ana sayfada.'],
    419 => ['title' => 'Sayfanın süresi doldu', 'text' => 'Sayfa uzun süre açık kaldı. Yenileyip formu tekrar gönderin.'],
    429 => ['title' => 'Çok fazla istek', 'text' => 'Kısa sürede sizden çok sayıda istek geldi. Bir dakika bekleyip tekrar deneyin.'],
    500 => ['title' => 'Beklenmeyen bir hata oluştu', 'text' => 'Sitede bir sorun oluştu ve kaydedildi. Biraz sonra tekrar deneyin.'],
    503 => ['title' => 'Site bakımda', 'text' => 'Birkaç iyileştirme yapıyorum, site kısa sürede geri dönecek.'],
];
