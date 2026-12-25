<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tells the browser with every page what it may load, and who may show the page inside a frame.
 * يخبر المتصفح مع كل صفحة: ما الذي يُسمح بتحميله، ومن يستطيع عرض الصفحة داخل إطار
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        // The admin panel runs its own inline scripts, so the content policy covers the public site only.
        // It is also left off while the Vite dev server runs: CSP cannot name its [::1] address.
        // لوحة التحكم فيها سكربتات داخل الصفحة، لذلك تُطبق سياسة المحتوى على الموقع العام فقط
        // وتتوقف أيضًا أثناء عمل خادم التطوير، لأن السياسة لا تقبل عنوانه
        $public = ! $request->is('admin', 'admin/*', 'livewire*', 'filament/*') && ! Vite::isRunningHot();

        if ($public) {
            // A random code for this one page. Scripts and styles inside it only work when they carry the code.
            // رمز عشوائي لهذه الصفحة وحدها، ولا يعمل أي سكربت أو تنسيق داخلها بدونه
            Vite::useCspNonce();
        }

        $response = $next($request);

        $response->headers->add(array_filter([
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=()',
            'Cross-Origin-Opener-Policy' => 'same-origin',
            'Strict-Transport-Security' => $request->isSecure() ? 'max-age=31536000; includeSubDomains' : null,
            'Content-Security-Policy' => $public ? $this->policy() : null,
        ]));

        return $response;
    }

    /**
     * Everything the public site loads comes from the site itself.
     * كل ما يحمّله الموقع العام يأتي من الموقع نفسه
     */
    private function policy(): string
    {
        $nonce = "'nonce-".Vite::cspNonce()."'";

        return implode('; ', [
            "default-src 'self'",
            "script-src 'self' {$nonce}",
            "style-src 'self' {$nonce}",
            "img-src 'self' data:",
            // The printable CV carries its font inside the page.
            // السيرة الجاهزة للطباعة تحمل خطها داخل الصفحة
            "font-src 'self' data:",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ]);
    }
}
