<?php if(core()->getConfigData('catalog.products.social_share.enabled')): ?>
    <?php
        $message = core()->getConfigData('catalog.products.social_share.share_message');

        $enabledSocials = collect(['facebook', 'twitter', 'pinterest', 'linkedin', 'whatsapp', 'email'])
            ->filter(fn ($social) => core()->getConfigData('catalog.products.social_share.' . $social))
            ->values();
    ?>

    <div class="flex items-center gap-3">
        <?php echo view_render_event('alashab.shop.products.view.share.before', ['product' => $product]); ?>


        <!-- For Mobile View -->
        <button
            type="button"
            class="inline-flex items-center gap-2 rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-50 md:hidden"
            onclick="shareProduct()"
            aria-label="<?php echo app('translator')->get('shop::app.products.view.share'); ?>"
        >
            <span class="icon-share text-lg"></span>

            <span class="max-sm:text-base">
                <?php echo app('translator')->get('shop::app.products.view.share'); ?>
            </span>
        </button>

        <!-- For Desktop View -->
        <?php if($enabledSocials->isNotEmpty()): ?>
            <div class="max-md:hidden">
                <ul class="flex items-center gap-2">
                    <?php $__currentLoopData = $enabledSocials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $social): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('social_share::links.' . $social , compact('product', 'message'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <button
            type="button"
            class="hidden items-center gap-2 rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-50 md:inline-flex"
            onclick="shareProduct()"
            aria-label="<?php echo app('translator')->get('shop::app.products.view.share'); ?>"
        >
            <span class="icon-share text-lg"></span>

            <span>
                <?php echo app('translator')->get('shop::app.products.view.share'); ?>
            </span>
        </button>

        <?php echo view_render_event('alashab.shop.products.view.share.after', ['product' => $product]); ?>

    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            async function shareProduct() {
                let productName = "<?php echo e(addslashes($product->name)); ?>";
                let productUrl = "<?php echo e(route('shop.product_or_category.index', [$product->url_key])); ?>";

                if (navigator.share) {
                    navigator.share({
                        title: productName,
                        text: productName + ' ' + productUrl,
                        url: productUrl
                    })
                    .catch(() => {});

                    return;
                }

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    try {
                        await navigator.clipboard.writeText(productUrl);
                        alert("<?php echo e(__('shop::app.products.view.link-copied')); ?>");
                        return;
                    } catch (e) {}
                }

                window.prompt("<?php echo e(__('shop::app.products.view.copy-link')); ?>", productUrl);
            }
        </script>
    <?php $__env->stopPush(); ?>
<?php endif; ?>
<?php /**PATH G:\SwiftEx\swiftshop\alashabshop\resources\views\socialshare\share.blade.php ENDPATH**/ ?>