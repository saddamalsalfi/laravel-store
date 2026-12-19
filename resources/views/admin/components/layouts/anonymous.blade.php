<!DOCTYPE html>

<html
    lang="{{ app()->getLocale() }}"
    dir="{{ core()->getCurrentLocale()->direction }}"
>

<head>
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
        name="generator" 
        content="Laravel Store"
    >

    @stack('meta')

    @storeVite(['src/Resources/assets/css/app.css', 'src/Resources/assets/js/app.js'])

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    />

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&display=swap"
        rel="stylesheet"
    />

    @if ($favicon = core()->getConfigData('general.design.admin_logo.favicon'))
        <link
            type="image/svg+xml"
            href="{{ Storage::url($favicon) }}"
            rel="shortcut icon"
            sizes="16x16"
        />
    @else
        <link
            type="image/svg+xml"
            href="{{ asset('Laravel-Store-Icon.svg') }}"
            rel="shortcut icon"
            sizes="16x16"
        />
    @endif

    @stack('styles')

    @php($adminCustomCss = core()->getConfigData('general.content.custom_scripts.custom_css'))

    @if (! empty($adminCustomCss))
        <script
            type="application/json"
            id="admin-anon-custom-css-content"
        >@json($adminCustomCss)</script>

        <script>
            (function () {
                const css = JSON.parse(document.getElementById('admin-anon-custom-css-content')?.textContent ?? '""');

                if (! css) {
                    return;
                }

                const style = document.createElement('style');
                style.setAttribute('id', 'admin-anon-custom-css');
                style.textContent = css;
                document.head.appendChild(style);
            })();
        </script>
    @endif

    {!! view_render_event('laravel-store.admin.layout.head') !!}
</head>

<body>
    {!! view_render_event('laravel-store.admin.layout.body.before') !!}

    <!-- Built With Laravel Store -->
    <div id="app">
        <!-- Flash Message Blade Component -->
        <x-admin::flash-group />

        {!! view_render_event('laravel-store.admin.layout.content.before') !!}

        <!-- Page Content Blade Component -->
        {{ $slot }}

        {!! view_render_event('laravel-store.admin.layout.content.after') !!}
    </div>

    {!! view_render_event('laravel-store.admin.layout.body.after') !!}

    @stack('scripts')

    {!! view_render_event('laravel-store.admin.layout.vue-app-mount.before') !!}

    <script>
        /**
         * Load event, the purpose of using the event is to mount the application
         * after all of our `Vue` components which is present in blade file have
         * been registered in the app. No matter what `app.mount()` should be
         * called in the last.
         */
        window.addEventListener("load", function(event) {
            app.mount("#app");
        });
    </script>

    {!! view_render_event('laravel-store.admin.layout.vue-app-mount.after') !!}

    @php($adminCustomJavascript = core()->getConfigData('general.content.custom_scripts.custom_javascript'))

    @if (! empty($adminCustomJavascript))
        <script
            type="application/json"
            id="admin-anon-custom-js-content"
        >@json($adminCustomJavascript)</script>

        <script>
            (function () {
                const js = JSON.parse(document.getElementById('admin-anon-custom-js-content')?.textContent ?? '""');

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
