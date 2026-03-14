@php
    $limit = max(1, min(12, (int) ($data['limit'] ?? 6)));

    $reviewModel = App\Product\Models\ProductReviewProxy::modelClass();

    $reviews = $reviewModel::query()
        ->with('product')
        ->where('status', 'approved')
        ->latest('id')
        ->take($limit)
        ->get();
@endphp

@if ($reviews->isNotEmpty())
    <section class="container mt-8 px-4 md:mt-12">
        <h2 class="text-xl font-semibold text-zinc-900 md:text-2xl">
            {{ $data['title'] ?? trans('shop::app.home.index.recent-reviews') }}
        </h2>

        <div class="mt-5 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($reviews as $review)
                <a
                    href="{{ $review->product?->url_key ? route('shop.product_or_category.index', $review->product->url_key) : 'javascript:void(0)' }}"
                    class="rounded-xl border border-zinc-200 bg-white p-4 transition hover:shadow-sm"
                >
                    <div class="flex items-center gap-1 text-amber-500">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="icon-star-fill text-base {{ $review->rating >= $i ? 'text-amber-500' : 'text-zinc-300' }}"></span>
                        @endfor
                    </div>

                    <p class="mt-3 line-clamp-2 text-sm text-zinc-700">
                        {{ $review->comment }}
                    </p>

                    <div class="mt-3 flex items-center justify-between text-xs text-zinc-500">
                        <span>{{ $review->name }}</span>
                        <span>{{ $review->created_at?->format('Y-m-d') }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endif
