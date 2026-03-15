<div class="mt-2 flex flex-wrap items-center gap-2">
    <form
        method="POST"
        action="<?php echo e(route('admin.configuration.sitemap.generate')); ?>"
    >
        <?php echo csrf_field(); ?>

        <button
            type="submit"
            class="secondary-button"
        >
            توليد / تحديث Sitemap الآن
        </button>
    </form>

    <a
        href="<?php echo e(route('admin.marketing.search_seo.sitemaps.index')); ?>"
        class="secondary-button"
    >
        إدارة ملفات Sitemap
    </a>

    <a
        href="<?php echo e(route('shop.sitemap.index')); ?>"
        target="_blank"
        class="secondary-button"
    >
        فتح sitemap.xml
    </a>
</div>

<p class="mt-2 text-xs font-medium text-gray-600 dark:text-gray-300">
    هذا الزر ينشئ ويحدّث روابط الموقع للصفحات والمنتجات والفئات والصفحات المخصصة بحسب اللغات المفعلة بالقناة.
</p><?php /**PATH G:\SwiftEx\swiftshop\alashabshop\resources\views\admin\configuration\custom-views\sitemap-actions.blade.php ENDPATH**/ ?>