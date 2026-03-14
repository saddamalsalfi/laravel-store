<?php

namespace App\Core\Providers;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\Core\Models\Channel::class,
        \App\Core\Models\CoreConfig::class,
        \App\Core\Models\Country::class,
        \App\Core\Models\CountryState::class,
        \App\Core\Models\CountryStateTranslation::class,
        \App\Core\Models\CountryTranslation::class,
        \App\Core\Models\Currency::class,
        \App\Core\Models\CurrencyExchangeRate::class,
        \App\Core\Models\Locale::class,
        \App\Core\Models\SubscribersList::class,
        \App\Core\Models\Visit::class,
    ];
}
