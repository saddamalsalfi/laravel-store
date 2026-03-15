<?php
    $url = route('shop.product_or_category.index', $product->url_key);

    $message ??= $product->name;

    $emailURL = 'mailto:your@email.com?subject=' . $message . '&body=' . $message . ' ' . $url;
?>

<v-email-share></v-email-share>

<?php $__env->startPush('scripts'); ?>
    <script
        type="text/x-template"
        id="v-email-share-template"
    >
        <li class="transition-all duration-200 hover:-translate-y-0.5 hover:opacity-95">
            <a 
                href="<?php echo e($emailURL); ?>" 
                target="_blank"
            class="inline-flex rounded-full ring-1 ring-black/5"
                aria-label="Email"
                role="button"
                tabindex="0"
            >
                <?php echo $__env->make('social_share::icons.email', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </a>
        </li>
    </script>

    <script type="module">
        app.component('v-email-share', {
            template: '#v-email-share-template'
        });
    </script>
<?php $__env->stopPush(); ?><?php /**PATH G:\SwiftEx\swiftshop\alashabshop\resources\views\socialshare\links\email.blade.php ENDPATH**/ ?>