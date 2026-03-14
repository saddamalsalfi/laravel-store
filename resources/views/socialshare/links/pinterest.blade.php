@php
    $productBaseImage = product_image()->getProductBaseImage($product);

    $details = [
        'url'         => route('shop.product_or_category.index', $product->url_key),
        'media'       => $productBaseImage['medium_image_url'] ?: asset('vendor/webkul/ui/assets/images/product/meduim-product-placeholder.png'),
        'description' => $message,
    ];

    $pinterestURL = 'https://pinterest.com/pin/create/button/?' . http_build_query($details);
@endphp

<v-pinterest-share></v-pinterest-share>

@push('scripts')
    <script
        type="text/x-template"
        id="v-pinterest-share-template"
    >
        <li class="transition-all duration-200 hover:-translate-y-0.5 hover:opacity-95">
            <a 
                :href="shareUrl" 
                @click="openSharePopup"
            class="inline-flex rounded-full ring-1 ring-black/5"
                aria-label="Pinterest"
                role="button"
                tabindex="0"
            >
                @include('social_share::icons.pinterest')
            </a>
        </li>
    </script>

    <script type="module">
        app.component('v-pinterest-share', {
            template: '#v-pinterest-share-template',

            data() {
                return {
                    shareUrl: '{{ $pinterestURL }}'
                }
            },

            methods: {
                openSharePopup() {
                    window.open(this.shareUrl, '_blank', 'resizable=yes,top=500,left=500,width=500,height=500')
                }
            }
        });
    </script>
@endpush
