<?php
    $limit = max(1, min(12, (int) ($data['limit'] ?? 6)));

    $reviewModel = App\Product\Models\ProductReviewProxy::modelClass();

    $reviews = $reviewModel::query()
        ->with('product')
        ->where('status', 'approved')
        ->latest('id')
        ->take($limit)
        ->get();
?>

<?php if($reviews->isNotEmpty()): ?>
    <section class="container mt-8 px-4 md:mt-12">
        <h2 class="text-xl font-semibold text-zinc-900 md:text-2xl">
            <?php echo e($data['title'] ?? trans('shop::app.home.index.recent-reviews')); ?>

        </h2>

        <div class="mt-5 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a
                    href="<?php echo e($review->product?->url_key ? route('shop.product_or_category.index', $review->product->url_key) : 'javascript:void(0)'); ?>"
                    class="rounded-xl border border-zinc-200 bg-white p-4 transition hover:shadow-sm"
                >
                    <div class="flex items-center gap-1 text-amber-500">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <span class="icon-star-fill text-base <?php echo e($review->rating >= $i ? 'text-amber-500' : 'text-zinc-300'); ?>"></span>
                        <?php endfor; ?>
                    </div>

                    <p class="mt-3 line-clamp-2 text-sm text-zinc-700">
                        <?php echo e($review->comment); ?>

                    </p>

                    <div class="mt-3 flex items-center justify-between text-xs text-zinc-500">
                        <span><?php echo e($review->name); ?></span>
                        <span><?php echo e($review->created_at?->format('Y-m-d')); ?></span>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
<?php endif; ?>
<?php /**PATH G:\SwiftEx\swiftshop\alashabshop\resources\views\shop\home\customizations\recent-reviews.blade.php ENDPATH**/ ?>