<?php

namespace App\Customer\Repositories;

use App\Core\Eloquent\Repository;
use App\Customer\Contracts\CustomerAddress;

class CustomerAddressRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return CustomerAddress::class;
    }
}
