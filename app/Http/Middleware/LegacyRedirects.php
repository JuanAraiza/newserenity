<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LegacyRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('legacy_redirects.enabled', true)) {
            return $next($request);
        }

        $target = $this->resolveRedirectTarget($request);

        if (! $target) {
            return $next($request);
        }

        $targetUrl = url($target);

        if ($request->fullUrl() === $targetUrl) {
            return $next($request);
        }

        return redirect()->to($targetUrl, 301);
    }

    private function resolveRedirectTarget(Request $request): ?string
    {
        $path = '/'.ltrim($request->path(), '/');

        if ($path === '/\/' || $path === '//') {
            $path = '/';
        }

        $pathMap = config('legacy_redirects.path_map', []);

        if (isset($pathMap[$path])) {
            return $pathMap[$path];
        }

        $qs = trim((string) $request->query('QS', ''), '/');

        if ($qs === '') {
            return null;
        }

        $qsExactMap = config('legacy_redirects.qs_exact_map', []);

        if (isset($qsExactMap[$qs])) {
            return $qsExactMap[$qs];
        }

        $qsPrefixMap = config('legacy_redirects.qs_prefix_map', []);

        foreach ($qsPrefixMap as $legacyPrefix => $targetPrefix) {
            if (str_starts_with($qs, $legacyPrefix)) {
                $suffix = substr($qs, strlen($legacyPrefix));

                return rtrim($targetPrefix, '/').'/'.ltrim($suffix, '/');
            }
        }

        return null;
    }
}
