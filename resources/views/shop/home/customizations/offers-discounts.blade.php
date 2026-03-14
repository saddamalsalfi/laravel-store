@php
    $limit = max(1, min(20, (int) ($data['limit'] ?? 8)));
    $channel = core()->getCurrentChannel();

    $productModel = App\Product\Models\ProductProxy::modelClass();

    $products = $productModel::query()
        ->with([
            'images',
            'product_flats' => function ($query) use ($channel) {
                $query->where('locale', app()->getLocale())
                    ->where('channel', $channel->code)
                    ->where('status', 1)
                    ->where('visible_individually', 1);
            },
            'price_indices' => function ($query) use ($channel) {
                $query->where('channel_id', $channel->id);
            },
        ])
        ->whereHas('product_flats', function ($query) use ($channel) {
            $query->where('locale', app()->getLocale())
                ->where('channel', $channel->code)
                ->where('status', 1)
                ->where('visible_individually', 1);
        })
        ->whereHas('price_indices', function ($query) use ($channel) {
            $query->where('channel_id', $channel->id)
                ->whereColumn('regular_min_price', '>', 'min_price');
        })
        ->latest('id')
        ->take($limit)
        ->get();
@endphp

@if ($products->isNotEmpty())
    <section class="container mt-8 px-4 md:mt-12">
        <h2 class="text-xl font-semibold text-zinc-900 md:text-2xl">
            {{ $data['title'] ?? trans('shop::app.home.index.offers-discounts') }}
        </h2>

        <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($products as $product)
                @php
                    $flat = $product->product_flats->first();
                    $price = $product->price_indices->first();
                    $image = $product->images->first()?->url;
                @endphp

                <a
                    href="{{ $flat?->url_key ? route('shop.product_or_category.index', $flat->url_key) : 'javascript:void(0)' }}"
                    class="group overflow-hidden rounded-xl border border-zinc-200 bg-white transition hover:shadow-md"
                >
                    <img
                        src="{{ $image ?? alashab_asset('images/small-product-placeholder.webp') }}"
                        alt="{{ $flat?->name ?? '' }}"
                        class="h-44 w-full object-cover"
                        loading="lazy"
                    >

                    <div class="p-4">
                        <p class="line-clamp-2 min-h-[40px] text-sm font-medium text-zinc-800">
                            {{ $flat?->name ?? '' }}
                        </p>

                        @if ($price)
                            <div class="mt-2 flex items-center gap-2">
                                <span class="text-base font-semibold text-red-600">
                                    {{ core()->formatPrice($price->min_price) }}
                                </span>

                                <span class="text-sm text-zinc-400 line-through">
                                    {{ core()->formatPrice($price->regular_min_price) }}
                                </span>
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endif
