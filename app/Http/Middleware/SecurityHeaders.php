<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Browser-side protections on every response, and one address per page (no trailing-slash duplicates). */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        // /contact-us/ and /contact-us are the same page: send the first to the second.
        $uri = $request->getPathInfo();
        if ($request->isMethod('GET') && strlen($uri) > 1 && str_ends_with($uri, '/')) {
            $query = $request->getQueryString();

            // Always a path on this site: '//other.example/' must not become a link to another site.
            return redirect('/'.trim($uri, '/').($query ? '?'.$query : ''), 301);
        }

        $response = $next($request);
        $headers = $response->headers;

        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=(), interest-cohort=()');
        $headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        // Stops the site being framed by others, <base> hijacking, plugins, and forms posting to another site.
        $headers->set('Content-Security-Policy', "frame-ancestors 'self'; base-uri 'self'; object-src 'none'; form-action 'self'");

        if ($request->isSecure()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }
        if ($request->is('admin', 'admin/*', 'livewire/*')) {
            $headers->set('X-Robots-Tag', 'noindex, nofollow');
            $headers->set('Cache-Control', 'no-store, private');
        }

        $headers->remove('X-Powered-By');
        if (function_exists('header_remove') && ! headers_sent()) {
            @header_remove('X-Powered-By');
        }

        return $response;
    }
}
