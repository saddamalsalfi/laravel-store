<?php

namespace App\Shop\Http\Controllers\Concerns;

trait RedirectsToLocalizedHome
{
    /**
     * Redirect user to localized storefront home.
     */
    protected function redirectToLocalizedHome()
    {
        $currentLocaleCode = app()->getLocale();

        $defaultLocaleCode = core()->getDefaultLocaleCodeFromDefaultChannel();

        if ($currentLocaleCode === $defaultLocaleCode) {
            return redirect()->route('shop.home.index');
        }

        return redirect()->route('localized.shop.home.index', [
            'localeCode' => $currentLocaleCode,
        ]);
    }
}
