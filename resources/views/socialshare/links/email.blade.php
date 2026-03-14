@php
    $url = route('shop.product_or_category.index', $product->url_key);

    $message ??= $product->name;

    $emailURL = 'mailto:your@email.com?subject=' . $message . '&body=' . $message . ' ' . $url;
@endphp

<v-email-share></v-email-share>

@push('scripts')
    <script
        type="text/x-template"
        id="v-email-share-template"
    >
        <li class="transition-all duration-200 hover:-translate-y-0.5 hover:opacity-95">
            <a 
                href="{{ $emailURL }}" 
                target="_blank"
            class="inline-flex rounded-full ring-1 ring-black/5"
                aria-label="Email"
                role="button"
                tabindex="0"
            >
                @include('social_share::icons.email')
            </a>
        </li>
    </script>

    <script type="module">
        app.component('v-email-share', {
            template: '#v-email-share-template'
        });
    </script>
@endpush