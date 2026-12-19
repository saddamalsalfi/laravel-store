@if (core()->getConfigData('catalog.products.social_share.enabled'))
    @php
        $message = core()->getConfigData('catalog.products.social_share.share_message');

        $enabledSocials = collect(['facebook', 'twitter', 'pinterest', 'linkedin', 'whatsapp', 'email'])
            ->filter(fn ($social) => core()->getConfigData('catalog.products.social_share.' . $social))
            ->values();
    @endphp

    <div class="flex items-center gap-3">
        {!! view_render_event('laravel-store.shop.products.view.share.before', ['product' => $product]) !!}

        <!-- For Mobile View -->
        <button
            type="button"
            class="inline-flex items-center gap-2 rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-50 md:hidden"
            onclick="shareProduct()"
            aria-label="@lang('shop::app.products.view.share')"
        >
            <span class="icon-share text-lg"></span>

            <span class="max-sm:text-base">
                @lang('shop::app.products.view.share')
            </span>
        </button>

        <!-- For Desktop View -->
        @if ($enabledSocials->isNotEmpty())
            <div class="max-md:hidden">
                <ul class="flex items-center gap-2">
                    @foreach ($enabledSocials as $social)
                        @include('social_share::links.' . $social , compact('product', 'message'))
                    @endforeach
                </ul>
            </div>
        @endif

        <button
            type="button"
            class="hidden items-center gap-2 rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-50 md:inline-flex"
            onclick="shareProduct()"
            aria-label="@lang('shop::app.products.view.share')"
        >
            <span class="icon-share text-lg"></span>

            <span>
                @lang('shop::app.products.view.share')
            </span>
        </button>

        {!! view_render_event('laravel-store.shop.products.view.share.after', ['product' => $product]) !!}
    </div>

    @push('scripts')
        <script>
            async function shareProduct() {
                let productName = "{{ addslashes($product->name) }}";
                let productUrl = "{{ route('shop.product_or_category.index', [$product->url_key]) }}";

                if (navigator.share) {
                    navigator.share({
                        title: productName,
                        text: productName + ' ' + productUrl,
                        url: productUrl
                    })
                    .catch(() => {});

                    return;
                }

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    try {
                        await navigator.clipboard.writeText(productUrl);
                        alert("{{ __('shop::app.products.view.link-copied') }}");
                        return;
                    } catch (e) {}
                }

                window.prompt("{{ __('shop::app.products.view.copy-link') }}", productUrl);
            }
        </script>
    @endpush
@endif
