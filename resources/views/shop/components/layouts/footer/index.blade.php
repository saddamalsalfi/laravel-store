{!! view_render_event('laravel-store.shop.layout.footer.before') !!}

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

    $siteLink = '<a href="' . e($siteUrl) . '" target="_self" rel="noopener">' . e($siteName) . '</a>';

    $copyrightTemplate = core()->getConfigData('general.content.footer.copyright_content')
        ?: trans('shop::app.components.layouts.footer.footer-text', [
            'current_year' => '{CURRENT_YEAR}',
            'site_name' => '{SITE_NAME}',
        ]);

    $copyrightContent = strtr($copyrightTemplate, [
        '{CURRENT_YEAR}' => date('Y'),
        '{SITE_NAME}' => e($siteName),
        '{SITE_URL}' => e($siteUrl),
        '{SITE_LINK}' => $siteLink,
        '{السنة الحالية}' => date('Y'),
        '{اسم الموقع}' => e($siteName),
        '{رابط الموقع}' => e($siteUrl),
    ]);

    if (
        !empty($siteName)
        && str_contains($copyrightContent, $siteName)
        && !str_contains($copyrightContent, '<a')
    ) {
        $copyrightContent = preg_replace(
            '/' . preg_quote($siteName, '/') . '/',
            $siteLink,
            $copyrightContent,
            1
        ) ?? $copyrightContent;
    }

    $customization = $themeCustomizationRepository->findOneWhere([
        'type' => 'footer_links',
        'status' => 1,
        'theme_code' => $channel->theme,
        'channel_id' => $channel->id,
    ]);

    $localizePath = static function (string $path) use ($currentLocaleCode, $defaultLocaleCode, $localeCodes): string {
        $segments = array_values(array_filter(explode('/', trim($path, '/')), static fn($segment) => $segment !== ''));

        if (!empty($segments) && in_array($segments[0], $localeCodes, true)) {
            array_shift($segments);
        }

        if ($currentLocaleCode !== $defaultLocaleCode) {
            array_unshift($segments, $currentLocaleCode);
        }

        $localizedPath = '/' . implode('/', $segments);

        return $localizedPath === '//' || $localizedPath === ''
            ? '/'
            : $localizedPath;
    };

    $appUrlHost = parse_url((string) config('app.url'), PHP_URL_HOST);

    $resolveFooterUrl = static function (array $link) use ($localizePath, $currentHost, $appUrlHost): string {
        $linkType = strtolower(trim((string) ($link['link_type'] ?? '')));
        $cmsSlug = trim((string) ($link['cms_page_slug'] ?? ''));

        if ($linkType === 'cms' && $cmsSlug !== '') {
            return $localizePath('/page/' . ltrim($cmsSlug, '/'));
        }

        $rawUrl = trim((string) ($link['url'] ?? ''));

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
            $linkHost = strtolower((string) ($parts['host'] ?? ''));

            $internalHosts = array_filter([
                strtolower((string) $currentHost),
                strtolower((string) $appUrlHost),
                '127.0.0.1',
                'localhost',
            ]);

            if ($linkHost !== '' && ! in_array($linkHost, $internalHosts, true)) {
                return $rawUrl;
            }
        }

        $path = $localizePath($parts['path'] ?? '/');
        $query = isset($parts['query']) ? '?' . $parts['query'] : '';
        $fragment = isset($parts['fragment']) ? '#' . $parts['fragment'] : '';

        return $path . $query . $fragment;
    };
@endphp

<footer class="text-white mt-16 max-sm:mt-10 relative" style="background-color: #17253A;" dir="{{ core()->getCurrentLocale()->direction }}">

    <div style="height: 4px; width: 100%; background-color: #F04B3A;"></div>

    <!-- Main footer columns -->
    <div class="max-w-7xl mx-auto px-8 md:px-16"
        style="padding-top: 3rem; padding-bottom: 2rem; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 3rem;">

        <!-- Col 1: Brand -->
        <div class="flex flex-col max-w-sm gap-4">
            <a href="{{ url('/') }}" aria-label="{{ $siteName }}">
                <img
                    src="{{ $channel->logo_url ?? asset('Laravel-Store-Logo-Dark.svg') }}"
                    alt="{{ $siteName }}"
                    class="h-12 object-contain"
                >
            </a>
            <p class="text-sm leading-loose" style="color: #CBD5E1;">
                {{ $siteName }}
            </p>
        </div>

        <!-- Col 2: Important links -->
        @if ($customization?->options)
            <div class="flex flex-col">
                <h3 class="text-lg font-semibold text-white mb-6">
                    @lang('shop::app.components.layouts.footer.about-us')
                </h3>

                <div
                    style="display: grid; grid-template-rows: repeat(5, min-content); grid-auto-flow: column; gap: 0.5rem 2rem; justify-content: start;">
                    @foreach ($customization->options as $footerLinkSection)
                        @foreach ($footerLinkSection as $link)
                            <a href="{{ $resolveFooterUrl($link) }}"
                                class="text-sm transition-colors" style="color: #CBD5E1;"
                                onmouseover="this.style.color='#F04B3A'"
                                onmouseout="this.style.color='#CBD5E1'">{{ $link['title'] }}</a>
                        @endforeach
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div style="margin: 0 4rem; height: 1px; background: rgba(94, 108, 128, 0.35);"></div>

    <!-- Bottom copyright bar -->
    <div class="max-w-7xl mx-auto px-8 md:px-16 flex flex-col md:flex-row items-center justify-between gap-4 text-[13px]"
        style="padding-top: 1.25rem; padding-bottom: 1.25rem; color: #CBD5E1;">
        <p>{!! $copyrightContent !!}</p>
    </div>

</footer>


{!! view_render_event('laravel-store.shop.layout.footer.after') !!}