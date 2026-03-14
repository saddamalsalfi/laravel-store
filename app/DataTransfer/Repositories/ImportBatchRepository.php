<?php

namespace App\DataTransfer\Repositories;

use App\Core\Eloquent\Repository;
use App\DataTransfer\Contracts\ImportBatch;

class ImportBatchRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return ImportBatch::class;
    }
}
