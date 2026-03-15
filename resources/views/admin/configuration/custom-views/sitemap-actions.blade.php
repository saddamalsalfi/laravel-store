<div class="mt-2 flex flex-wrap items-center gap-2">
    <form
        method="POST"
        action="{{ route('admin.configuration.sitemap.generate') }}"
    >
        @csrf

        <button
            type="submit"
            class="secondary-button"
        >
            توليد / تحديث Sitemap الآن
        </button>
    </form>

    <a
        href="{{ route('admin.marketing.search_seo.sitemaps.index') }}"
        class="secondary-button"
    >
        إدارة ملفات Sitemap
    </a>

    <a
        href="{{ route('shop.sitemap.index') }}"
        target="_blank"
        class="secondary-button"
    >
        فتح sitemap.xml
    </a>
</div>

<p class="mt-2 text-xs font-medium text-gray-600 dark:text-gray-300">
    هذا الزر ينشئ ويحدّث روابط الموقع للصفحات والمنتجات والفئات والصفحات المخصصة بحسب اللغات المفعلة بالقناة.
</p>