<?php

namespace App\Http\Middleware;

use App\Support\Seo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * One public origin (SEO audit D1): http://, www. and /index.php all 301 to
 * https://thehawksmarketing.com in a single hop. Production only, and only for
 * GET/HEAD so form posts and Livewire requests are never redirected.
 */
class CanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! app()->environment('production') || ! $request->isMethodSafe()) {
            return $next($request);
        }

        $canonical     = parse_url(Seo::siteUrl());
        $wantHost      = $canonical['host'];
        $hasIndexPhp   = (bool) preg_match('#^/index\.php(/|$)#', $request->getRequestUri());
        $wrongHost     = strcasecmp($request->getHost(), $wantHost) !== 0
                         && strcasecmp($request->getHost(), 'www.' . $wantHost) === 0;

        if ($request->isSecure() && ! $wrongHost && ! $hasIndexPhp) {
            return $next($request);
        }

        $uri = $request->getRequestUri();
        if ($hasIndexPhp) {
            $uri = preg_replace('#^/index\.php#', '', $uri) ?: '/';
            $uri = $uri[0] === '?' ? '/' . $uri : $uri;
        }

        return redirect()->away('https://' . $wantHost . $uri, 301);
    }
}
