<?php

namespace App\Core\Repositories;

use App\Core\Eloquent\Repository;

class ExchangeRateRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'App\Core\Contracts\CurrencyExchangeRate';
    }
}
