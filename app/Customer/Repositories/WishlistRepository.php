<?php

namespace App\Customer\Repositories;

use App\Core\Eloquent\Repository;
use App\Customer\Contracts\Wishlist;

class WishlistRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return Wishlist::class;
    }
}
