@php
    $channel = core()->getCurrentChannel();
@endphp

<!-- SEO Meta Content -->
@push ('meta')
    <meta
        name="title"
        content="{{ $channel->home_seo['meta_title'] ?? '' }}"
    />

    <meta
        name="description"
        content="{{ $channel->home_seo['meta_description'] ?? '' }}"
    />

    <meta
        name="keywords"
        content="{{ $channel->home_seo['meta_keywords'] ?? '' }}"
    />
@endPush

@push('scripts')
    @if(! empty($categories))
        <script
            type="application/json"
            id="categories-json-{{ app()->getLocale() }}"
        >@json($categories)</script>

        <script>
            (() => {
                const source = document.getElementById('categories-json-{{ app()->getLocale() }}');

                if (! source) {
                    return;
                }

                try {
                    localStorage.setItem('categories_{{ app()->getLocale() }}', source.textContent ?? '[]');
                } catch (e) {
                    // Ignore quota/serialization issues.
                }
            })();
        </script>
    @endif
@endpush

<x-shop::layouts>
    <!-- Page Title -->
    <x-slot:title>
        {{  $channel->home_seo['meta_title'] ?? '' }}
    </x-slot>

    <!-- Render announcement ticker first for better visibility -->
    @foreach ($customizations as $customization)
        @continue($customization->type !== $customization::ANNOUNCEMENT_TICKER)

        @php ($data = $customization->options) @endphp

        @include('shop::home.customizations.announcement-ticker', ['data' => $data, 'customization' => $customization])
    @endforeach

    <!-- Loop over the theme customization -->
    @foreach ($customizations as $customization)
        @continue($customization->type === $customization::ANNOUNCEMENT_TICKER)

        @php ($data = $customization->options) @endphp

        <!-- Static content -->
        @switch ($customization->type)
            @case ($customization::IMAGE_CAROUSEL)
                <!-- Image Carousel -->
                <x-shop::carousel
                    :options="$data"
                    aria-label="{{ trans('shop::app.home.index.image-carousel') }}"
                />

                @break
            @case ($customization::STATIC_CONTENT)
                @if (! empty($data['css']))
                    @push ('scripts')
                        <script
                            type="application/json"
                            id="static-content-css-{{ $customization->id }}"
                        >@json($data['css'])</script>

                        <script>
                            (() => {
                                const source = document.getElementById('static-content-css-{{ $customization->id }}');

                                if (! source) {
                                    return;
                                }

                                const style = document.createElement('style');

                                style.setAttribute('data-static-content-style', '{{ $customization->id }}');
                                style.textContent = source.textContent ?? '';

                                document.head.appendChild(style);
                            })();
                        </script>
                    @endpush
                @endif

                <!-- render html -->
                @if (! empty($data['html']))
                    {!! $data['html'] !!}
                @endif

                @break
            @case ($customization::CATEGORY_CAROUSEL)
                <!-- Categories carousel -->
                <x-shop::categories.carousel
                    :title="$data['title'] ?? ''"
                    :src="route('shop.api.categories.index', $data['filters'] ?? [], false)"
                    :navigation-link="app()->getLocale() === core()->getDefaultLocaleCodeFromDefaultChannel()
                        ? route('shop.home.index')
                        : route('localized.shop.home.index', ['localeCode' => app()->getLocale()])"
                    aria-label="{{ trans('shop::app.home.index.categories-carousel') }}"
                />

                @break
            @case ($customization::PRODUCT_CAROUSEL)
                <!-- Product Carousel -->
                <x-shop::products.carousel
                    :title="$data['title'] ?? ''"
                    :src="route('shop.api.products.index', $data['filters'] ?? [], false)"
                    :navigation-link="route('shop.search.index', $data['filters'] ?? [])"
                    aria-label="{{ trans('shop::app.home.index.product-carousel') }}"
                />

                @break
            @case ($customization::ANNOUNCEMENT_TICKER)
                @include('shop::home.customizations.announcement-ticker', ['data' => $data, 'customization' => $customization])

                @break
            @case ($customization::RECENT_REVIEWS)
                @include('shop::home.customizations.recent-reviews', ['data' => $data])

                @break
            @case ($customization::OFFERS_DISCOUNTS)
                @include('shop::home.customizations.offers-discounts', ['data' => $data])

                @break
        @endswitch
    @endforeach
</x-shop::layouts>
