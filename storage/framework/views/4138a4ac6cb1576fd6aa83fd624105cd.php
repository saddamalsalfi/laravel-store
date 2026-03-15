<?php if (! $__env->hasRenderedOnce('d70934d7-9e85-4a9d-a8bb-a0a5e3b14e95')): $__env->markAsRenderedOnce('d70934d7-9e85-4a9d-a8bb-a0a5e3b14e95');
$__env->startPush('scripts'); ?>
    <script
        type="text/x-template"
        id="v-empty-info-template"
    >
        <div class="grid justify-center justify-items-center gap-3.5 px-2.5 py-10">
            <img
                src="<?php echo e(alashab_asset('images/icon-add-product.svg')); ?>"
                class="h-20 w-20 dark:mix-blend-exclusion dark:invert"
            >

            <div class="flex flex-col items-center gap-2">
                <p
                    class="text-base font-semibold text-gray-400"
                    v-if="type == 'event'"
                >
                    <?php echo app('translator')->get('admin::app.catalog.products.edit.types.booking.empty-info.tickets.add'); ?>
                </p>

                <p
                    class="text-base font-semibold text-gray-400"
                    v-else
                >
                    <?php echo app('translator')->get('admin::app.catalog.products.edit.types.booking.empty-info.slots.add'); ?>
                </p>

                <p class="text-gray-400">
                    <?php echo app('translator')->get('admin::app.catalog.products.edit.types.booking.empty-info.slots.description'); ?>
                </p>
            </div>
        </div>
    </script>

    <script type="module">
        app.component('v-empty-info', {
            template: '#v-empty-info-template',

            props: ['type'],
        });
    </script>
<?php $__env->stopPush(); endif; ?><?php /**PATH G:\SwiftEx\swiftshop\alashabshop\resources\views\admin\catalog\products\edit\types\booking\empty-info.blade.php ENDPATH**/ ?>