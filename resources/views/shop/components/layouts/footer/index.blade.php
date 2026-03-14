{!! view_render_event('alashab.shop.layout.footer.before') !!}

<!--
    The category repository is injected directly here because there is no way
    to retrieve it from the view composer, as this is an anonymous component.
-->
@inject('themeCustomizationRepository', 'App\Theme\Repositories\ThemeCustomizationRepository')

<!--
    This code needs to be refactored to reduce the amount of PHP in the Blade
    template as much as possible.
-->
@php
    $channel = core()->getCurrentChannel();

    $currentLocaleCode = app()->getLocale();

    $defaultLocaleCode = $channel->default_locale->code ?? core()->getDefaultLocaleCodeFromDefaultChannel();

    $localeCodes = $channel->locales->pluck('code')->filter()->values()->all();

    $currentHost = request()->getHost();

    $siteName = config('app.name');

    $siteUrl = url('/');

    $siteLink = '<a href="'.e($siteUrl).'" target="_self" rel="noopener">'.e($siteName).'</a>';

    $copyrightTemplate = core()->getConfigData('general.content.footer.copyright_content')
        ?: trans('shop::app.components.layouts.footer.footer-text', [
            'current_year' => '{CURRENT_YEAR}',
            'site_name'    => '{SITE_NAME}',
        ]);

    $copyrightContent = strtr($copyrightTemplate, [
        '{CURRENT_YEAR}' => date('Y'),
        '{SITE_NAME}'    => e($siteName),
        '{SITE_URL}'     => e($siteUrl),
        '{SITE_LINK}'    => $siteLink,
        '{السنة الحالية}' => date('Y'),
        '{اسم الموقع}'    => e($siteName),
        '{رابط الموقع}'   => e($siteUrl),
    ]);

    if (
        ! empty($siteName)
        && str_contains($copyrightContent, $siteName)
        && ! str_contains($copyrightContent, '<a')
    ) {
        $copyrightContent = preg_replace(
            '/'.preg_quote($siteName, '/').'/',
            $siteLink,
            $copyrightContent,
            1
        ) ?? $copyrightContent;
    }

    $customization = $themeCustomizationRepository->findOneWhere([
        'type'       => 'footer_links',
        'status'     => 1,
        'theme_code' => $channel->theme,
        'channel_id' => $channel->id,
    ]);

    $localizePath = static function (string $path) use ($currentLocaleCode, $defaultLocaleCode, $localeCodes): string {
        $segments = array_values(array_filter(explode('/', trim($path, '/')), static fn ($segment) => $segment !== ''));

        if (! empty($segments) && in_array($segments[0], $localeCodes, true)) {
            array_shift($segments);
        }

        if ($currentLocaleCode !== $defaultLocaleCode) {
            array_unshift($segments, $currentLocaleCode);
        }

        $localizedPath = '/'.implode('/', $segments);

        return $localizedPath === '//' || $localizedPath === ''
            ? '/'
            : $localizedPath;
    };

    $resolveFooterUrl = static function (?string $rawUrl) use ($localizePath, $currentHost): string {
        $rawUrl = trim((string) $rawUrl);

        if ($rawUrl === '') {
            return '#';
        }

        if (
            str_starts_with($rawUrl, '#')
            || str_starts_with($rawUrl, 'mailto:')
            || str_starts_with($rawUrl, 'tel:')
        ) {
            return $rawUrl;
        }

        $parts = parse_url($rawUrl);

        if ($parts === false) {
            return $rawUrl;
        }

        $isAbsolute = isset($parts['scheme']) || isset($parts['host']) || str_starts_with($rawUrl, '//');

        if ($isAbsolute) {
            if (isset($parts['host']) && strcasecmp($parts['host'], $currentHost) !== 0) {
                return $rawUrl;
            }

            $scheme = $parts['scheme'] ?? null;
            $host = $parts['host'] ?? null;
            $port = isset($parts['port']) ? ':'.$parts['port'] : '';

            $userInfo = '';

            if (isset($parts['user'])) {
                $userInfo = $parts['user'];

                if (isset($parts['pass'])) {
                    $userInfo .= ':'.$parts['pass'];
                }

                $userInfo .= '@';
            }

            $base = $host
                ? ($scheme ? $scheme.'://' : '//').$userInfo.$host.$port
                : '';

            $path = $localizePath($parts['path'] ?? '/');
            $query = isset($parts['query']) ? '?'.$parts['query'] : '';
            $fragment = isset($parts['fragment']) ? '#'.$parts['fragment'] : '';

            return $base.$path.$query.$fragment;
        }

        $path = $localizePath($parts['path'] ?? '/');
        $query = isset($parts['query']) ? '?'.$parts['query'] : '';
        $fragment = isset($parts['fragment']) ? '#'.$parts['fragment'] : '';

        return $path.$query.$fragment;
    };
@endphp

<footer class="mt-9 bg-lightOrange max-sm:mt-10">
    <div class="flex justify-between gap-x-6 gap-y-8 p-[60px] max-1060:flex-col-reverse max-md:gap-5 max-md:p-8 max-sm:px-4 max-sm:py-5">
        <!-- For Desktop View -->
        <div
            class="flex flex-wrap items-start gap-24 max-1180:gap-6 max-1060:hidden"
            v-pre
        >
            @if ($customization?->options)
                @foreach ($customization->options as $footerLinkSection)
                    <ul class="grid gap-5 text-sm">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });
                        @endphp

                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a href="{{ $resolveFooterUrl($link['url'] ?? null) }}">
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            @endif
        </div>

        <!-- For Mobile view -->
        <x-shop::accordion
            :is-active="false"
            class="hidden !w-full rounded-xl !border-2 !border-[#e9decc] max-1060:block max-sm:rounded-lg"
        >
            <x-slot:header class="rounded-t-lg bg-[#F1EADF] font-medium max-md:p-2.5 max-sm:px-3 max-sm:py-2 max-sm:text-sm">
                @lang('shop::app.components.layouts.footer.footer-content')
            </x-slot>

            <x-slot:content class="flex justify-between !bg-transparent !p-4">
                @if ($customization?->options)
                    @foreach ($customization->options as $footerLinkSection)
                        <ul
                            class="grid gap-5 text-sm"
                            v-pre
                        >
                            @php
                                usort($footerLinkSection, function ($a, $b) {
                                    return $a['sort_order'] - $b['sort_order'];
                                });
                            @endphp

                            @foreach ($footerLinkSection as $link)
                                <li>
                                    <a
                                        href="{{ $resolveFooterUrl($link['url'] ?? null) }}"
                                        class="text-sm font-medium max-sm:text-xs"
                                    >
                                        {{ $link['title'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                @endif
            </x-slot>
        </x-shop::accordion>

        {!! view_render_event('alashab.shop.layout.footer.newsletter_subscription.before') !!}

        <!-- News Letter subscription -->
        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="grid gap-2.5">
                <p
                    class="max-w-[288px] text-3xl italic leading-[45px] text-navyBlue max-md:text-2xl max-sm:text-lg"
                    role="heading"
                    aria-level="2"
                >
                    @lang('shop::app.components.layouts.footer.newsletter-text')
                </p>

                <p class="text-xs">
                    @lang('shop::app.components.layouts.footer.subscribe-stay-touch')
                </p>

                <div>
                    <x-shop::form
                        :action="route('shop.subscription.store')"
                        class="mt-2.5 rounded max-sm:mt-0"
                    >
                        <div class="relative w-full">
                            <x-shop::form.control-group.control
                                type="email"
                                class="block w-[420px] max-w-full rounded-xl border-2 border-[#e9decc] bg-[#F1EADF] px-5 py-4 text-base max-1060:w-full max-md:p-3.5 max-sm:mb-0 max-sm:rounded-lg max-sm:border-2 max-sm:p-2 max-sm:text-sm"
                                name="email"
                                rules="required|email"
                                label="Email"
                                :aria-label="trans('shop::app.components.layouts.footer.email')"
                                placeholder="email@example.com"
                            />
    
                            <x-shop::form.control-group.error control-name="email" />
    
                            <button
                                type="submit"
                                class="absolute top-1.5 flex w-max items-center rounded-xl bg-white px-7 py-2.5 font-medium hover:bg-zinc-100 ltr:right-2 rtl:left-2 max-md:top-1 max-md:px-5 max-md:text-xs max-sm:mt-0 max-sm:rounded-lg max-sm:px-4 max-sm:py-2"
                            >
                                @lang('shop::app.components.layouts.footer.subscribe')
                            </button>
                        </div>
                    </x-shop::form>
                </div>
            </div>
        @endif

        {!! view_render_event('alashab.shop.layout.footer.newsletter_subscription.after') !!}
    </div>

    <div class="flex justify-between bg-[#F1EADF] px-[60px] py-3.5 max-md:justify-center max-sm:px-5">
        {!! view_render_event('alashab.shop.layout.footer.footer_text.before') !!}

        <p class="text-sm text-zinc-600 max-md:text-center">
            {!! $copyrightContent !!}
        </p>

        {!! view_render_event('alashab.shop.layout.footer.footer_text.after') !!}
    </div>
</footer>

{!! view_render_event('alashab.shop.layout.footer.after') !!}
