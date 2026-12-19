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
    <section class="container mt-8 px-4 md:mt-12" style="max-width: 1280px; margin-left: auto; margin-right: auto; margin-top: 2.5rem; padding-left: 1rem; padding-right: 1rem;">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #17253A; margin-bottom: 1.25rem;">
            {{ $data['title'] ?? trans('shop::app.home.index.offers-discounts') }}
        </h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1rem;">
            @foreach ($products as $product)
                @php
                    $flat = $product->product_flats->first();
                    $price = $product->price_indices->first();
                    $image = $product->images->first()?->url;
                @endphp

                <a
                    href="{{ $flat?->url_key ? route('shop.product_or_category.index', $flat->url_key) : 'javascript:void(0)' }}"
                    style="display: flex; flex-direction: column; overflow: hidden; border-radius: 0.75rem; border: 1px solid #E2E8F0; background-color: #FFFFFF; text-decoration: none; transition: box-shadow 0.2s ease, transform 0.2s ease;"
                    onmouseover="this.style.boxShadow='0 8px 20px rgba(23,37,58,0.10)'; this.style.transform='translateY(-2px)';"
                    onmouseout="this.style.boxShadow='none'; this.style.transform='none';"
                >
                    <div style="width: 100%; height: 180px; overflow: hidden; background-color: #F8FAFC; display: flex; align-items: center; justify-content: center;">
                        <img
                            src="{{ $image ?? store_asset('images/small-product-placeholder.webp') }}"
                            alt="{{ $flat?->name ?? '' }}"
                            style="width: 100%; height: 100%; object-fit: cover; display: block;"
                            loading="lazy"
                        >
                    </div>

                    <div style="padding: 0.875rem; display: flex; flex-direction: column; gap: 0.5rem; flex: 1;">
                        <p style="font-size: 0.9rem; font-weight: 600; color: #17253A; line-height: 1.4; min-height: 2.5em; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin: 0;">
                            {{ $flat?->name ?? '' }}
                        </p>

                        @if ($price)
                            <div style="margin-top: auto; display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                <span style="font-size: 1rem; font-weight: 700; color: #F04B3A;">
                                    {{ core()->formatPrice($price->min_price) }}
                                </span>

                                <span style="font-size: 0.825rem; color: #5E6C80; text-decoration: line-through;">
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
