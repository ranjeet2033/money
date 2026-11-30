<?php

namespace App\Http\Middleware;

use App\Support\Seo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SearchVisibility
{
    public function handle(Request $request, Closure $next): Response
    {
        $origin = parse_url(Seo::url());
        $host = $request->getHost();
        $canonicalHost = $origin['host'];
        $alternateHost = str_starts_with($canonicalHost, 'www.')
            ? substr($canonicalHost, 4)
            : 'www.' . $canonicalHost;

        if ($request->isMethodSafe() && $host === $alternateHost) {
            return redirect()->away(Seo::url($request->getRequestUri()), 301);
        }

        $response = $next($request);

        if ($request->is('admin', 'admin/*', 'dashboard', 'dashboard/*', 'login', 'register',
            'forgot-password', 'reset-password/*', 'checkout/*', 'payment/*', 'funding-assisted/*',
            'lawyer-profile', 'vakeel-search')) {
            $response->headers->set('X-Robots-Tag', 'noindex');
        }

        return $response;
    }
}
