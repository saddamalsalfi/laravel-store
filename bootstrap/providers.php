<?php

return [
    /**
     * Application service providers.
     */
    App\Providers\AppServiceProvider::class,
    Konekt\Concord\ConcordServiceProvider::class,

    /**
     * Webkul's service providers.
     */
    App\Admin\Providers\AdminServiceProvider::class,
    App\Attribute\Providers\AttributeServiceProvider::class,
    App\BookingProduct\Providers\BookingProductServiceProvider::class,
    App\CMS\Providers\CMSServiceProvider::class,
    App\CartRule\Providers\CartRuleServiceProvider::class,
    App\CatalogRule\Providers\CatalogRuleServiceProvider::class,
    App\Category\Providers\CategoryServiceProvider::class,
    App\Checkout\Providers\CheckoutServiceProvider::class,
    App\Core\Providers\CoreServiceProvider::class,
    App\Core\Providers\EnvValidatorServiceProvider::class,
    App\Customer\Providers\CustomerServiceProvider::class,
    App\DataGrid\Providers\DataGridServiceProvider::class,
    App\DataTransfer\Providers\DataTransferServiceProvider::class,
    App\DebugBar\Providers\DebugBarServiceProvider::class,
    App\FPC\Providers\FPCServiceProvider::class,
    App\GDPR\Providers\GDPRServiceProvider::class,
    App\Installer\Providers\InstallerServiceProvider::class,
    App\Inventory\Providers\InventoryServiceProvider::class,
    App\MagicAI\Providers\MagicAIServiceProvider::class,
    App\Marketing\Providers\MarketingServiceProvider::class,
    App\Notification\Providers\NotificationServiceProvider::class,
    App\Payment\Providers\PaymentServiceProvider::class,
    App\Paypal\Providers\PaypalServiceProvider::class,
    App\Product\Providers\ProductServiceProvider::class,
    App\Rule\Providers\RuleServiceProvider::class,
    App\Sales\Providers\SalesServiceProvider::class,
    App\Shipping\Providers\ShippingServiceProvider::class,
    App\Shop\Providers\ShopServiceProvider::class,
    App\Sitemap\Providers\SitemapServiceProvider::class,
    App\SocialLogin\Providers\SocialLoginServiceProvider::class,
    App\SocialShare\Providers\SocialShareServiceProvider::class,
    App\Tax\Providers\TaxServiceProvider::class,
    App\Theme\Providers\ThemeServiceProvider::class,
    App\User\Providers\UserServiceProvider::class,
];
