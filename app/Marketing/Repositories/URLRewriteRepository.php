<?php

namespace App\Marketing\Repositories;

use App\Core\Eloquent\Repository;

class URLRewriteRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'App\Marketing\Contracts\URLRewrite';
    }
}
