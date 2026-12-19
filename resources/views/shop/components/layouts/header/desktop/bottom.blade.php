{!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.before') !!}

@php
    $currentLocaleCode = app()->getLocale();
    $defaultLocaleCode = core()->getDefaultLocaleCodeFromDefaultChannel();

    $homeRouteName = $currentLocaleCode === $defaultLocaleCode
        ? 'shop.home.index'
        : 'localized.shop.home.index';

    $homeRouteParameters = $currentLocaleCode === $defaultLocaleCode
        ? []
        : ['localeCode' => $currentLocaleCode];
@endphp

<div class="flex min-h-[78px] w-full items-center justify-between border-b border-gray-100 px-8 md:px-16" dir="rtl">

    {{-- Logo (Right in RTL) --}}
    <div class="flex items-center">
        {!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.logo.before') !!}
        <a href="{{ route($homeRouteName, $homeRouteParameters) }}" aria-label="{{ config('app.name') }}">
            <img src="{{ core()->getCurrentChannel()->logo_url ?? asset('Laravel-Store-Logo.svg') }}"
                alt="{{ config('app.name') }}" class="h-14 object-contain">
        </a>
        {!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.logo.after') !!}
    </div>

    {{-- Center: Search Bar --}}
    <div class="flex-1 max-w-[400px] ml-auto mr-8">
        {!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.search_bar.before') !!}
        <form action="{{ route('shop.search.index') }}" class="relative flex items-center" role="search">
            <label for="organic-search" class="sr-only">بحث</label>
            <div
                class="icon-search pointer-events-none absolute top-3 flex items-center text-lg text-gray-400 ltr:left-3 rtl:right-3">
            </div>
            <input id="organic-search" type="text" name="query" value="{{ request('query') }}"
                class="block w-full rounded-full border border-gray-200 bg-gray-50 py-2.5 text-sm text-gray-900 transition-all px-11 hover:border-gray-400 focus:border-[#1a6b3c] focus:outline-none focus:ring-1 focus:ring-[#1a6b3c]"
                minlength="{{ core()->getConfigData('catalog.products.search.min_query_length') }}"
                maxlength="{{ core()->getConfigData('catalog.products.search.max_query_length') }}"
                placeholder="ابحث عن المنتجات..." aria-label="ابحث عن المنتجات..." pattern="[^\\]+" required>
            <button type="submit" class="hidden" aria-label="بحث"></button>
            @if (core()->getConfigData('catalog.products.settings.image_search'))
                @include('shop::search.images.index')
            @endif
        </form>
        {!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.search_bar.after') !!}
    </div>

    {{-- Left: Icons (Cart, Profile, Compare) --}}
    <div class="flex items-center gap-5 text-gray-600">

        {!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.compare.before') !!}
        <a href="https://maps.app.goo.gl/6pSfw1731DuiKXqLA?g_st=aw" target="_blank" aria-label="موقع الشركة"
            class="hover:text-[#1a6b3c] transition-colors">
            <span class="inline-block text-2xl cursor-pointer icon-location" role="presentation"></span>
        </a>

        {!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.compare.after') !!}

        {!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.mini_cart.before') !!}
        @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
            @include('shop::checkout.cart.mini-cart')
        @endif
        {!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.mini_cart.after') !!}

        {!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.profile.before') !!}
        <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
            <x-slot:toggle>
                <span class="inline-block text-2xl cursor-pointer icon-users hover:text-[#1a6b3c] transition-colors"
                    role="button" aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.profile')"
                    tabindex="0"></span>
                </x-slot>

                @guest('customer')
                    <x-slot:content>
                        <div class="grid gap-2.5 p-2">
                            <p class="text-xl font-dmserif">
                                @lang('shop::app.components.layouts.header.desktop.bottom.welcome-guest')</p>
                            <p class="text-sm text-gray-500">
                                @lang('shop::app.components.layouts.header.desktop.bottom.dropdown-text')</p>
                        </div>
                        <hr class="my-2 border-gray-100">
                        {!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.customers_action.before') !!}
                        <div class="flex flex-col gap-2 p-2">
                            <a href="{{ route('shop.customer.session.create') }}"
                                class="block text-center bg-[#1a6b3c] text-white rounded-xl py-2 px-6 font-medium hover:bg-[#0d4a26] transition-colors">
                                @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
                            </a>
                            <a href="{{ route('shop.customers.register.index') }}"
                                class="block text-center border-2 border-gray-200 rounded-xl py-2 px-6 font-medium hover:bg-gray-50 transition-colors">
                                @lang('shop::app.components.layouts.header.desktop.bottom.sign-up')
                            </a>
                        </div>
                        {!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.customers_action.after') !!}
                        </x-slot>
                @endguest

                    @auth('customer')
                        <x-slot:content class="!p-0">
                            <div class="grid gap-2.5 p-5 pb-0">
                                <p class="text-xl font-dmserif" v-pre>
                                    @lang('shop::app.components.layouts.header.desktop.bottom.welcome')'
                                    {{ auth()->guard('customer')->user()->first_name }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    @lang('shop::app.components.layouts.header.desktop.bottom.dropdown-text')</p>
                            </div>
                            <hr class="mt-3 border-gray-100">
                            <div class="mt-2 grid gap-1 pb-2">
                                {!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.profile_dropdown.links.before') !!}
                                <a class="px-5 py-2 text-base cursor-pointer hover:bg-gray-50 rounded-lg mx-1"
                                    href="{{ route('shop.customers.account.profile.index') }}">@lang('shop::app.components.layouts.header.desktop.bottom.profile')</a>
                                <a class="px-5 py-2 text-base cursor-pointer hover:bg-gray-50 rounded-lg mx-1"
                                    href="{{ route('shop.customers.account.orders.index') }}">@lang('shop::app.components.layouts.header.desktop.bottom.orders')</a>
                                @if (core()->getConfigData('customer.settings.wishlist.wishlist_option'))
                                    <a class="px-5 py-2 text-base cursor-pointer hover:bg-gray-50 rounded-lg mx-1"
                                        href="{{ route('shop.customers.account.wishlist.index') }}">@lang('shop::app.components.layouts.header.desktop.bottom.wishlist')</a>
                                @endif
                                @auth('customer')
                                    <x-shop::form method="DELETE" action="{{ route('shop.customer.session.destroy') }}"
                                        id="customerLogout" />
                                    <a class="px-5 py-2 text-base cursor-pointer hover:bg-gray-50 rounded-lg mx-1 text-red-600"
                                        href="{{ route('shop.customer.session.destroy') }}"
                                        onclick="event.preventDefault(); document.getElementById('customerLogout').submit();">
                                        @lang('shop::app.components.layouts.header.desktop.bottom.logout')
                                    </a>
                                @endauth
                                {!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.profile_dropdown.links.after') !!}
                            </div>
                            </x-slot>
                    @endauth
        </x-shop::dropdown>
        {!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.profile.after') !!}
    </div>
</div>

{!! view_render_event('laravel-store.shop.components.layouts.header.desktop.bottom.after') !!}