<?php

namespace App\CartRule\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\CartRule\Models\CartRule::class,
        \App\CartRule\Models\CartRuleCoupon::class,
        \App\CartRule\Models\CartRuleCouponUsage::class,
        \App\CartRule\Models\CartRuleCustomer::class,
        \App\CartRule\Models\CartRuleTranslation::class,
    ];
}
