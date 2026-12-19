@props([
    'hasHeader'  => true,
    'hasFeature' => true,
    'hasFooter'  => true,
])

<!DOCTYPE html>

<html
    lang="{{ app()->getLocale() }}"
    dir="{{ core()->getCurrentLocale()->direction }}"
>
    <head>

        {!! view_render_event('laravel-store.shop.layout.head.before') !!}

        <title>{{ $title ?? '' }}</title>

        <meta charset="UTF-8">

        <meta
            http-equiv="X-UA-Compatible"
            content="IE=edge"
        >
        <meta
            http-equiv="content-language"
            content="{{ app()->getLocale() }}"
        >

        <meta
            name="viewport"
            content="width=device-width, initial-scale=1"
        >
        <meta
            name="base-url"
            content="{{ url()->to('/') }}"
        >
        <meta
            name="currency"
            content="{{ core()->getCurrentCurrency()->toJson() }}"
        >
        <meta 
            name="generator" 
            content="Laravel Store"
        >

        @stack('meta')

        <link
            rel="icon"
            type="image/svg+xml"
            href="{{ core()->getCurrentChannel()->favicon_url ?? asset('Laravel-Store-Icon.svg') }}"
        />

        @storeVite(['src/Resources/assets/css/app.css', 'src/Resources/assets/js/app.js'])

        <link
            rel="preconnect"
            href="https://fonts.googleapis.com"
            crossorigin
        />

        <link
            rel="preconnect"
            href="https://fonts.gstatic.com"
            crossorigin
        />

        <link
            rel="preload" as="style"
            href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap"
        />

        <link
            rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap"
        />

        @stack('styles')

        @php($shopCustomCss = core()->getConfigData('general.content.custom_scripts.custom_css'))

        @if (! empty($shopCustomCss))
            <script
                type="application/json"
                id="shop-custom-css-content"
            >@json($shopCustomCss)</script>

            <script>
                (function () {
                    const css = JSON.parse(document.getElementById('shop-custom-css-content')?.textContent ?? '""');

                    if (! css) {
                        return;
                    }

                    const style = document.createElement('style');
                    style.setAttribute('id', 'shop-custom-css');
                    style.textContent = css;
                    document.head.appendChild(style);
                })();
            </script>
        @endif

        @if(core()->getConfigData('general.content.speculation_rules.enabled'))
            <script type="speculationrules">
                @json(core()->getSpeculationRules(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            </script>
        @endif

        {!! view_render_event('laravel-store.shop.layout.head.after') !!}

    </head>

    <body>
        {!! view_render_event('laravel-store.shop.layout.body.before') !!}

        <a
            href="#main"
            class="skip-to-main-content-link"
        >
            Skip to main content
        </a>

        <!-- Built With Laravel Store -->
        <div id="app">
            <!-- Flash Message Blade Component -->
            <x-shop::flash-group />

            <!-- Confirm Modal Blade Component -->
            <x-shop::modal.confirm />

            <!-- Page Header Blade Component -->
            @if ($hasHeader)
                <x-shop::layouts.header />
            @endif

            @if(
                core()->getConfigData('general.gdpr.settings.enabled')
                && core()->getConfigData('general.gdpr.cookie.enabled')
            )
                <x-shop::layouts.cookie />
            @endif

            {!! view_render_event('laravel-store.shop.layout.content.before') !!}

            <!-- Page Content Blade Component -->
            <main id="main" class="bg-white">
                {{ $slot }}
            </main>

            {!! view_render_event('laravel-store.shop.layout.content.after') !!}

            <!-- Page Services Blade Component -->
            @if ($hasFeature)
                <x-shop::layouts.services />
            @endif

            <!-- Page Footer Blade Component -->
            @if ($hasFooter)
                <x-shop::layouts.footer />
            @endif

        </div>

        {!! view_render_event('laravel-store.shop.layout.body.after') !!}

        @stack('scripts')

        {!! view_render_event('laravel-store.shop.layout.vue-app-mount.before') !!}
        <script>
            /**
             * Load event, the purpose of using the event is to mount the application
             * after all of our `Vue` components which is present in blade file have
             * been registered in the app. No matter what `app.mount()` should be
             * called in the last.
             */
            window.addEventListener("load", function (event) {
                app.mount("#app");
            });
        </script>

        {!! view_render_event('laravel-store.shop.layout.vue-app-mount.after') !!}

        @php($shopCustomJavascript = core()->getConfigData('general.content.custom_scripts.custom_javascript'))

        @if (! empty($shopCustomJavascript))
            <script
                type="application/json"
                id="shop-custom-js-content"
            >@json($shopCustomJavascript)</script>

            <script>
                (function () {
                    const js = JSON.parse(document.getElementById('shop-custom-js-content')?.textContent ?? '""');

                    if (! js) {
                        return;
                    }

                    const script = document.createElement('script');
                    script.type = 'text/javascript';
                    script.text = js;
                    document.body.appendChild(script);
                })();
            </script>
        @endif

    </body>
</html>
