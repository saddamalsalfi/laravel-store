<?php

namespace App\Shop\Http\Controllers\Concerns {
    class FakeApp
    {
        public static string $locale = 'ar';

        public function setLocale(string $locale): void
        {
            self::$locale = $locale;
        }

        public function getLocale(): string
        {
            return self::$locale;
        }
    }

    if (! function_exists(__NAMESPACE__.'\\app')) {
        function app(): FakeApp
        {
            return new FakeApp();
        }
    }

    if (! function_exists(__NAMESPACE__.'\\core')) {
        function core()
        {
            return new class
            {
                public function getDefaultLocaleCodeFromDefaultChannel(): string
                {
                    return 'ar';
                }
            };
        }
    }

    if (! function_exists(__NAMESPACE__.'\\redirect')) {
        function redirect()
        {
            return new class
            {
                public function route(string $name, array $parameters = [])
                {
                    $url = $name === 'shop.home.index'
                        ? '/'
                        : '/'.($parameters['localeCode'] ?? '');

                    return new class($url)
                    {
                        public function __construct(private string $targetUrl) {}

                        public function getTargetUrl(): string
                        {
                            return $this->targetUrl;
                        }
                    };
                }
            };
        }
    }
}

namespace {
    use App\Shop\Http\Controllers\Concerns\FakeApp;
    use App\Shop\Http\Controllers\Concerns\RedirectsToLocalizedHome;

    test('redirects to default storefront home when locale is default', function () {
        FakeApp::$locale = 'ar';

        $harness = new class
        {
            use RedirectsToLocalizedHome;

            public function handle()
            {
                return $this->redirectToLocalizedHome();
            }
        };

        $response = $harness->handle();

        expect($response->getTargetUrl())->toBe('/');
    });

    test('redirects to localized storefront home when locale is not default', function () {
        FakeApp::$locale = 'en';

        $harness = new class
        {
            use RedirectsToLocalizedHome;

            public function handle()
            {
                return $this->redirectToLocalizedHome();
            }
        };

        $response = $harness->handle();

        expect($response->getTargetUrl())->toBe('/en');
    });
}
