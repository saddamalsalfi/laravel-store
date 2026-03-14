<?php

namespace App\Sitemap\Repositories;

use App\Core\Eloquent\Repository;
use App\Sitemap\Contracts\Sitemap;

class SitemapRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return Sitemap::class;
    }
}
