<?php

namespace App\Shop\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\URL;
use App\Core\Repositories\LocaleRepository;

class Locale
{
    /**
     * Create a middleware instance.
     *
     * @return void
     */
    public function __construct(protected LocaleRepository $localeRepository) {}

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if ($request->is('up')) {
            return $next($request);
        }

        $channel = core()->getCurrentChannel();

        $locales = $channel->locales->pluck('code')->toArray();

        $configuredDefaultLocale = config('app.locale', 'ar');

        $defaultLocaleCode = $channel->default_locale?->code ?: $configuredDefaultLocale;

        if (! in_array($defaultLocaleCode, $locales, true)) {
            if (in_array('ar', $locales, true)) {
                $defaultLocaleCode = 'ar';
            } elseif (! empty($locales)) {
                $defaultLocaleCode = $locales[0];
            } else {
                $defaultLocaleCode = 'ar';
            }
        }

        $pathLocaleCode = $request->route('localeCode') ?: $request->route('locale');

        if (! $pathLocaleCode || ! in_array($pathLocaleCode, $locales)) {
            $pathLocaleCode = null;
        }

        $queryLocaleCode = core()->getRequestedLocaleCode('locale', false);

        if (! $queryLocaleCode || ! in_array($queryLocaleCode, $locales)) {
            $queryLocaleCode = null;
        }

        $sessionLocaleCode = session()->get('locale');

        if (! $sessionLocaleCode || ! in_array($sessionLocaleCode, $locales, true)) {
            $sessionLocaleCode = null;
        }

        // For storefront pages, canonical locale selection is query -> path -> default.
        // For API requests, we allow session fallback so `/en` page calls to `/api/*`
        // continue returning English data even when locale is not present in the API URL.
        $localeCode = $request->is('api/*')
            ? ($queryLocaleCode ?: ($pathLocaleCode ?: ($sessionLocaleCode ?: $defaultLocaleCode)))
            : ($queryLocaleCode ?: ($pathLocaleCode ?: $defaultLocaleCode));

        $segments = $request->segments();

        if (! empty($segments) && in_array($segments[0], $locales)) {
            array_shift($segments);
        }

        $canonicalSegments = $segments;

        if ($localeCode !== $defaultLocaleCode) {
            array_unshift($canonicalSegments, $localeCode);
        }

        $canonicalPath = '/'.implode('/', $canonicalSegments);

        if ($canonicalPath === '//') {
            $canonicalPath = '/';
        }

        $query = $request->query();

        unset($query['locale']);

        $canonicalUrl = url($canonicalPath).(! empty($query) ? '?'.http_build_query($query) : '');

        $isSitemapRoute = $request->routeIs('shop.sitemap.index')
            || $request->routeIs('localized.shop.sitemap.index');

        if (
            $request->isMethod('GET')
            && ! $request->is('api/*')
            && ! $isSitemapRoute
            && $request->fullUrl() !== $canonicalUrl
            && ($queryLocaleCode || $pathLocaleCode !== ($localeCode === $defaultLocaleCode ? null : $localeCode))
        ) {
            return redirect()->to($canonicalUrl);
        }

        if ($localeCode !== $defaultLocaleCode) {
            URL::defaults(['localeCode' => $localeCode]);
        } else {
            URL::defaults(['localeCode' => null]);
        }

        app()->setLocale($localeCode);
        session()->put('locale', $localeCode);
        unset($request['locale']);

        return $next($request);
    }
}
