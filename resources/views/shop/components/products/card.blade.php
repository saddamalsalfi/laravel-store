<v-product-card {{ $attributes }} :product="product">
</v-product-card>

@pushOnce('scripts')
<style>
    @media (max-width: 768px) {
        .v-product-card-grid {
            border-radius: 24px !important;
        }

        .v-product-card-image-wrapper {
            padding: 10px !important;
        }

        .v-product-card-image {
            height: 130px !important;
            /* Significantly shorter image */
            border-radius: 18px !important;
        }

        .v-product-card-info {
            padding: 12px 16px !important;
        }

        .v-product-card-name {
            font-size: 13px !important;
            margin-bottom: 4px !important;
            -webkit-line-clamp: 1 !important;
        }

        .v-product-card-price-wrapper {
            margin-bottom: 0px !important;
        }

        .v-product-card-price-text {
            font-size: 16px !important;
        }

        .v-product-card-cart-btn {
            width: 38px !important;
            height: 38px !important;
            min-width: 38px !important;
            padding: 0 !important;
            border-radius: 12px !important;
        }

        .v-product-card-cart-btn svg {
            width: 18px !important;
            height: 18px !important;
        }
    }
</style>

<script type="text/x-template" id="v-product-card-template">
        <!-- Grid Card -->
<div class="group w-full bg-white relative v-product-card-grid" v-if="mode != 'list'"
    style="border-radius: 15%; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.06); transition: all 0.3s ease; border: 1px solid #f0f0f0; cursor: pointer;"
    onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 15px 40px rgba(26,61,38,0.15)';"
    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.06)';">
    <div class="v-product-card-image-wrapper"
        style="position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; padding: 1rem;">
        {!! view_render_event('laravel-store.shop.components.products.card.image.before') !!}

        <!-- Product Image -->
        <a :href="product.url || `{{ url('/') }}/${product.url_key}`" :aria-label="product.name + ' '"
            style="width: 100%; display: block;border-radius: 10%; overflow: hidden;">
            <x-shop::media.images.lazy class="v-product-card-image transition-all duration-300 group-hover:scale-105"
                ::src="product.base_image.medium_image_url" ::srcset="`
                        ${product.base_image.small_image_url} 150w,
                        ${product.base_image.medium_image_url} 300w,
                    `" sizes="(max-width: 768px) 150px, (max-width: 1200px) 300px, 600px" ::key="product.id"
                ::index="product.id" width="291" height="300" ::alt="product.name"
                style="width: 100%; height: 220px; object-fit: cover; display: block;" />
        </a>

        {!! view_render_event('laravel-store.shop.components.products.card.image.after') !!}

        <div class="action-items"
            style="position: absolute; top: 16px; width: 100%; padding: 0 16px; pointer-events: none;">
            <!-- Product Sale Badge -->
            <p style="display: inline-block; background-color: #e53e3e; color: white; padding: 4px 14px; border-radius: 99px; font-size: 12px; font-weight: bold; font-family: 'Tajawal', sans-serif; box-shadow: 0 4px 10px rgba(229,62,62,0.3); float: right;"
                v-if="product.on_sale">
                @lang('shop::app.components.products.card.sale')
            </p>

            <!-- Product New Badge -->
            <p style="display: inline-block; background-color: #5E6C80; color: white; padding: 4px 14px; border-radius: 99px; font-size: 12px; font-weight: bold; font-family: 'Tajawal', sans-serif; box-shadow: 0 4px 10px rgba(240,75,58,0.25); float: right;"
                v-else-if="product.is_new">
                @lang('shop::app.components.products.card.new')
            </p>

            <div style="float: left; pointer-events: auto;">
                {!! view_render_event('laravel-store.shop.components.products.card.wishlist_option.before') !!}

                @if (core()->getConfigData('customer.settings.wishlist.wishlist_option'))
                    <span
                        style="display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 50%; background-color: white; box-shadow: 0 2px 8px rgba(0,0,0,0.1); cursor: pointer; transition: all 0.2s;"
                        role="button" aria-label="@lang('shop::app.components.products.card.add-to-wishlist')" tabindex="0"
                        :class="product.is_wishlist ? 'icon-heart-fill text-red-500' : 'icon-heart'"
                        @click="addToWishlist()" onmouseover="this.style.transform='scale(1.1)'"
                        onmouseout="this.style.transform='scale(1)'">
                    </span>
                @endif

                {!! view_render_event('laravel-store.shop.components.products.card.wishlist_option.after') !!}
            </div>
        </div>
    </div>

    <!-- Product Information Section -->
    <div class="v-product-card-info" style="padding: 24px; text-align: right;">

        {!! view_render_event('laravel-store.shop.components.products.card.name.before') !!}

        <p class="v-product-card-name"
            style="color: #000000; font-size: 15px; text-align:center; font-weight: 800; margin-bottom: 12px; font-family: 'Tajawal', 'Cairo', sans-serif; line-height: 1.4; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
            @{{ product.name }}
        </p>

        {!! view_render_event('laravel-store.shop.components.products.card.name.after') !!}

        <!-- Pricing and Cart Button -->
        {!! view_render_event('laravel-store.shop.components.products.card.price.before') !!}
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div class="v-product-card-price-wrapper" style="margin-bottom: 24px;">
                <div class="v-product-card-price-text"
                    style="color: #17253A; font-size: 20px; font-weight: 900; font-family: 'Tajawal', sans-serif;"
                    v-html="product.price_html">
                </div>
            </div>

            @if (core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
                {!! view_render_event('laravel-store.shop.components.products.card.add_to_cart.before') !!}
                <button class="v-product-card-cart-btn"
                    style="width: 20%; display: flex; align-items: center; justify-content: center; gap: 8px; background-color: #17253A; color: white; border: none; border-radius: 50%; padding: 14px; font-size: 15px; font-weight: 900; font-family: 'Tajawal', sans-serif; cursor: pointer; transition: all 0.3s ease;"
                    :disabled="! product.is_saleable || isAddingToCart" @click="addToCart()"
                    aria-label="@lang('shop::app.components.products.card.add-to-cart')"
                    onmouseover="this.style.backgroundColor='#000000'; this.style.transform='scale(1.02)';"
                    onmouseout="this.style.backgroundColor='#17253A'; this.style.transform='scale(1)';">
                    <svg v-if="!isAddingToCart" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                    <svg v-else class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </button>
                {!! view_render_event('laravel-store.shop.components.products.card.add_to_cart.after') !!}
            @endif
        </div>
        {!! view_render_event('laravel-store.shop.components.products.card.price.after') !!}
    </div>
</div>

<!-- List Card -->
<div class="relative flex max-w-max grid-cols-2 gap-4 overflow-hidden rounded max-sm:flex-wrap" v-else>
    <div class="group relative max-h-[258px] max-w-[250px] overflow-hidden">

        {!! view_render_event('laravel-store.shop.components.products.card.image.before') !!}

        <a :href="product.url || `{{ url('/') }}/${product.url_key}`">
            <x-shop::media.images.lazy
                class="after:content-[' '] relative min-w-[250px] bg-zinc-100 transition-all duration-300 after:block after:pb-[calc(100%+9px)] group-hover:scale-105"
                ::src="product.base_image.medium_image_url" ::key="product.id" ::index="product.id" width="291"
                height="300" ::alt="product.name" />
        </a>

        {!! view_render_event('laravel-store.shop.components.products.card.image.after') !!}

        <div class="action-items bg-black">
            <p class="absolute top-5 inline-block rounded-[44px] bg-red-500 px-2.5 text-sm text-white ltr:left-5 max-sm:ltr:left-2 rtl:right-5"
                v-if="product.on_sale">
                @lang('shop::app.components.products.card.sale')
            </p>

            <p class="absolute top-5 inline-block rounded-[44px] px-2.5 text-sm text-white ltr:left-5 max-sm:ltr:left-2 rtl:right-5"
                style="background-color: #17253A !important;"
            >
                v-else-if="product.is_new">
                @lang('shop::app.components.products.card.new')
            </p>

            <div
                class="opacity-0 transition-all duration-300 group-hover:bottom-0 group-hover:opacity-100 max-sm:opacity-100">

                {!! view_render_event('laravel-store.shop.components.products.card.wishlist_option.before') !!}

                @if (core()->getConfigData('customer.settings.wishlist.wishlist_option'))
                    <span
                        class="absolute top-5 flex h-[30px] w-[30px] cursor-pointer items-center justify-center rounded-md bg-white text-2xl ltr:right-5 rtl:left-5"
                        role="button" aria-label="@lang('shop::app.components.products.card.add-to-wishlist')" tabindex="0"
                        :class="product.is_wishlist ? 'icon-heart-fill text-red-600' : 'icon-heart'"
                        @click="addToWishlist()">
                    </span>
                @endif

                {!! view_render_event('laravel-store.shop.components.products.card.wishlist_option.after') !!}

                {!! view_render_event('laravel-store.shop.components.products.card.compare_option.before') !!}

                @if (core()->getConfigData('catalog.products.settings.compare_option'))
                    <span
                        class="icon-compare absolute top-16 flex h-[30px] w-[30px] cursor-pointer items-center justify-center rounded-md bg-white text-2xl ltr:right-5 rtl:left-5"
                        role="button" aria-label="@lang('shop::app.components.products.card.add-to-compare')" tabindex="0"
                        @click="addToCompare(product.id)">
                    </span>
                @endif

                {!! view_render_event('laravel-store.shop.components.products.card.compare_option.after') !!}
            </div>
        </div>
    </div>

    <div class="grid content-start gap-4">

        {!! view_render_event('laravel-store.shop.components.products.card.name.before') !!}

        <p class="text-base">
            @{{ product.name }}
        </p>

        {!! view_render_event('laravel-store.shop.components.products.card.name.after') !!}

        {!! view_render_event('laravel-store.shop.components.products.card.price.before') !!}

        <div class="flex gap-2.5 text-lg font-semibold" v-html="product.price_html">
        </div>

        {!! view_render_event('laravel-store.shop.components.products.card.price.after') !!}

        <!-- Needs to implement that in future -->
        <div class="flex hidden gap-4">
            <span class="block h-[30px] w-[30px] rounded-full bg-[#B5DCB4]">
            </span>

            <span class="block h-[30px] w-[30px] rounded-full bg-zinc-500">
            </span>
        </div>

        {!! view_render_event('laravel-store.shop.components.products.card.average_ratings.before') !!}

        <p class="text-sm text-zinc-500">
            <template v-if="! product.ratings.total">
                <p class="text-sm text-zinc-500">
                    @lang('shop::app.components.products.card.review-description')
                </p>
            </template>

            <template v-else>
                @if (core()->getConfigData('catalog.products.review.summary') == 'star_counts')
                    <x-shop::products.ratings ::average="product.ratings.average" ::total="product.ratings.total"
                        ::rating="false" />
                @else
                    <x-shop::products.ratings ::average="product.ratings.average" ::total="product.reviews.total"
                        ::rating="false" />
                @endif
            </template>
        </p>

        {!! view_render_event('laravel-store.shop.components.products.card.average_ratings.after') !!}

        @if (core()->getConfigData('sales.checkout.shopping_cart.cart_page'))

            {!! view_render_event('laravel-store.shop.components.products.card.add_to_cart.before') !!}

            <x-shop::button class="primary-button whitespace-nowrap px-8 py-2.5"
                :title="trans('shop::app.components.products.card.add-to-cart')" ::loading="isAddingToCart"
                ::disabled="! product.is_saleable || isAddingToCart" @click="addToCart()" />

            {!! view_render_event('laravel-store.shop.components.products.card.add_to_cart.after') !!}

        @endif
    </div>
</div>
</script>

<script type="module">
    app.component('v-product-card', {
        template: '#v-product-card-template',

        props: ['mode', 'product'],

        data() {
            return {
                isCustomer: "{{ auth()->guard('customer')->check() }}",

                isAddingToCart: false,
            }
        },

        methods: {
            addToWishlist() {
                if (this.isCustomer) {
                    this.$axios.post(`{{ route('shop.api.customers.account.wishlist.store', [], false) }}`, {
                        product_id: this.product.id
                    })
                        .then(response => {
                            this.product.is_wishlist = !this.product.is_wishlist;

                            this.$emitter.emit('add-flash', { type: 'success', message: response.data.data.message });
                        })
                        .catch(error => { });
                } else {
                    window.location.href = "{{ route('shop.customer.session.index')}}";
                }
            },

            addToCompare(productId) {
                /**
                 * This will handle for customers.
                 */
                if (this.isCustomer) {
                    this.$axios.post('{{ route("shop.api.compare.store", [], false) }}', {
                        'product_id': productId
                    })
                        .then(response => {
                            this.$emitter.emit('add-flash', { type: 'success', message: response.data.data.message });
                        })
                        .catch(error => {
                            if ([400, 422].includes(error.response.status)) {
                                this.$emitter.emit('add-flash', { type: 'warning', message: error.response.data.data.message });

                                return;
                            }

                            this.$emitter.emit('add-flash', { type: 'error', message: error.response.data.message });
                        });

                    return;
                }

                /**
                 * This will handle for guests.
                 */
                let items = this.getStorageValue() ?? [];

                if (items.length) {
                    if (!items.includes(productId)) {
                        items.push(productId);

                        localStorage.setItem('compare_items', JSON.stringify(items));

                        this.$emitter.emit('add-flash', { type: 'success', message: "@lang('shop::app.components.products.card.add-to-compare-success')" });
                    } else {
                        this.$emitter.emit('add-flash', { type: 'warning', message: "@lang('shop::app.components.products.card.already-in-compare')" });
                    }
                } else {
                    localStorage.setItem('compare_items', JSON.stringify([productId]));

                    this.$emitter.emit('add-flash', { type: 'success', message: "@lang('shop::app.components.products.card.add-to-compare-success')" });

                }
            },

            getStorageValue(key) {
                let value = localStorage.getItem('compare_items');

                if (!value) {
                    return [];
                }

                return JSON.parse(value);
            },

            addToCart() {
                this.isAddingToCart = true;

                this.$axios.post('{{ route("shop.api.checkout.cart.store", [], false) }}', {
                    'quantity': 1,
                    'product_id': this.product.id,
                })
                    .then(response => {
                        if (response.data.message) {
                            this.$emitter.emit('update-mini-cart', response.data.data);

                            this.$emitter.emit('add-flash', { type: 'success', message: response.data.message });
                        } else {
                            this.$emitter.emit('add-flash', { type: 'warning', message: response.data.data.message });
                        }

                        this.isAddingToCart = false;
                    })
                    .catch(error => {
                        this.$emitter.emit('add-flash', { type: 'error', message: error.response.data.message });

                        if (error.response.data.redirect_uri) {
                            window.location.href = error.response.data.redirect_uri;
                        }

                        this.isAddingToCart = false;
                    });
            },
        },
    });
</script>
@endpushOnce