<?php

namespace App\Core\Models;

use Illuminate\Database\Eloquent\Model;
use App\Core\Contracts\CountryStateTranslation as CountryStateTranslationContract;

class CountryStateTranslation extends Model implements CountryStateTranslationContract
{
    public $timestamps = false;

    protected $fillable = ['default_name'];
}
