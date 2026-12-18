<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;

class Lang
{
    public static function commonHandle(Request &$request)
    {
        $segments = $request->segments();
        $api = ($segments[0] ?? '') === 'api';
        $locale = $segments[$api ? 1 : 0] ?? null;
        if (!in_array($locale, config('app.available_locales'), true)) {
            if ($api) {
                array_shift($segments);
            }
            $path = '/'.($api ? 'api/' : '').'pt'.($segments ? '/'.implode('/', $segments) : '');
            return new \Illuminate\Http\RedirectResponse($path.($request->getQueryString() ? '?'.$request->getQueryString() : ''), $request->isMethodSafe() ? 301 : 307);
        }
        App::setLocale($locale);
        \App\Utils\Lang::$lang = $locale;
        View::share('lang', $locale);
        View::share('translations', \App\Utils\Lang::getTranslations());
        return $request;
    }

    public function handle(Request $request, Closure $next)
    {
        if ($request->is('sitemap.xml', 'robots.txt')) {
            return $next($request);
        }
        $localized = self::commonHandle($request);
        if (!$localized instanceof Request) {
            return $localized;
        }
        $response = $next($request);
        if ($request->is('*/login', '*/dashboard', '*/dashboard/*', '*/logout', '*/unauthorized')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }
        return $response;
    }
}
