<?php

namespace App\Admin\Http\Middleware;

use Closure;
use App\Core\Repositories\LocaleRepository;

class Locale
{
    /**
     * Create a middleware instance.
     *
     * @return void
     */
    public function __construct(protected LocaleRepository $localeRepository)
    {
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $locales = $this->localeRepository->all()->pluck('code')->toArray();

        // Check locale from request query param (e.g. ?locale=ar)
        $localeCode = $request->get('locale');

        if ($localeCode && in_array($localeCode, $locales)) {
            session()->put('admin_locale', $localeCode);
        } else {
            $localeCode = session()->get('admin_locale');
        }

        if (!$localeCode || !in_array($localeCode, $locales)) {
            $localeCode = app()->getLocale();
        }

        app()->setLocale($localeCode);

        return $next($request);
    }
}
