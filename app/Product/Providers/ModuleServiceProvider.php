<?php

namespace App\Product\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\Product\Models\Product::class,
        \App\Product\Models\ProductAttributeValue::class,
        \App\Product\Models\ProductBundleOption::class,
        \App\Product\Models\ProductBundleOptionProduct::class,
        \App\Product\Models\ProductBundleOptionTranslation::class,
        \App\Product\Models\ProductCustomerGroupPrice::class,
        \App\Product\Models\ProductCustomizableOption::class,
        \App\Product\Models\ProductCustomizableOptionPrice::class,
        \App\Product\Models\ProductCustomizableOptionTranslation::class,
        \App\Product\Models\ProductDownloadableLink::class,
        \App\Product\Models\ProductDownloadableSample::class,
        \App\Product\Models\ProductFlat::class,
        \App\Product\Models\ProductGroupedProduct::class,
        \App\Product\Models\ProductImage::class,
        \App\Product\Models\ProductInventory::class,
        \App\Product\Models\ProductInventoryIndex::class,
        \App\Product\Models\ProductOrderedInventory::class,
        \App\Product\Models\ProductPriceIndex::class,
        \App\Product\Models\ProductReview::class,
        \App\Product\Models\ProductReviewAttachment::class,
        \App\Product\Models\ProductSalableInventory::class,
        \App\Product\Models\ProductVideo::class,
    ];
}
