<?php echo view_render_event('alashab.admin.catalog.product.edit.form.links.before', ['product' => $product]); ?>

    
<v-product-links></v-product-links>

<?php echo view_render_event('alashab.admin.catalog.product.edit.form.links.after', ['product' => $product]); ?>


<?php if (! $__env->hasRenderedOnce('837aee9f-899a-4c4e-8046-97c4d09212e6')): $__env->markAsRenderedOnce('837aee9f-899a-4c4e-8046-97c4d09212e6');
$__env->startPush('scripts'); ?>
    <script
        type="text/x-template"
        id="v-product-links-template"
    >
        <div class="grid gap-2.5">
            <!-- Panel -->
            <div
                class="box-shadow relative rounded bg-white dark:bg-gray-900"
                v-for="type in types"
            >
                <div class="mb-2.5 flex justify-between gap-5 p-4">
                    <div class="flex flex-col gap-2">
                        <p class="text-base font-semibold text-gray-800 dark:text-white">
                            {{ type.title }}
                        </p>

                        <p class="text-xs font-medium text-gray-500 dark:text-gray-300">
                            {{ type.info }}
                        </p>
                    </div>
                    
                    <!-- Add Button -->
                    <div class="flex items-center gap-x-1">
                        <div
                            class="secondary-button"
                            @click="selectedType = type.key; $refs.productSearch.openDrawer()"
                        >
                            <?php echo app('translator')->get('admin::app.catalog.products.edit.links.add-btn'); ?>
                        </div>
                    </div>
                </div>

                <!-- Product Listing -->
                <div
                    class="grid"
                    v-if="addedProducts[type.key].length"
                >
                    <div
                        class="flex justify-between gap-2.5 border-b border-slate-300 p-4 dark:border-gray-800"
                        v-for="product in addedProducts[type.key]"
                    >
                        <!-- Hidden Input -->
                        <input
                            type="hidden"
                            :name="type.key + '[]'"
                            :value="product.id"
                        />

                        <!-- Information -->
                        <div class="flex gap-2.5">
                            <!-- Image -->
                            <div
                                class="relative h-[60px] max-h-[60px] w-full max-w-[60px] overflow-hidden rounded"
                                :class="{'border border-dashed border-gray-300 dark:border-gray-800 dark:mix-blend-exclusion dark:invert': ! product.images.length}"
                            >
                                <template v-if="! product.images.length">
                                    <img src="<?php echo e(alashab_asset('images/product-placeholders/front.svg')); ?>">
                                
                                    <p class="absolute bottom-1.5 w-full text-center text-[6px] font-semibold text-gray-400">
                                        <?php echo app('translator')->get('admin::app.catalog.products.edit.links.image-placeholder'); ?>
                                    </p>
                                </template>
            
                                <template v-else>
                                    <img :src="product.images[0].url">
                                </template>
                            </div>

                            <!-- Details -->
                            <div class="grid place-content-start gap-1.5">
                                <p class="text-base font-semibold text-gray-800 dark:text-white">
                                    {{ product.name }}
                                </p>

                                <p class="text-gray-600 dark:text-gray-300">
                                    {{ "<?php echo app('translator')->get('admin::app.catalog.products.edit.links.sku'); ?>".replace(':sku', product.sku) }}
                                </p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="grid place-content-start gap-1 text-right">
                            <p class="font-semibold text-gray-800 dark:text-white">
                                {{ $admin.formatPrice(product.price) }}
                            </p>

                            <p
                                class="cursor-pointer text-red-600 transition-all hover:underline"
                                @click="remove(type.key, product)"
                            >
                                <?php echo app('translator')->get('admin::app.catalog.products.edit.links.delete'); ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- For Empty Variations -->
                <div
                    class="grid justify-center justify-items-center gap-3.5 px-2.5 py-10"
                    v-else
                >
                    <!-- Placeholder Image -->
                    <img
                        src="<?php echo e(alashab_asset('images/icon-add-product.svg')); ?>"
                        class="h-20 w-20 dark:mix-blend-exclusion dark:invert"
                    />

                    <!-- Add Variants Information -->
                    <div class="flex flex-col items-center gap-1.5">
                        <p class="text-base font-semibold text-gray-400">
                            <?php echo app('translator')->get('admin::app.catalog.products.edit.links.empty-title'); ?>
                        </p>

                        <p class="text-gray-400">
                            {{ type.empty_info }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Product Search Blade Component -->
            <?php if (isset($component)) { $__componentOriginal327ffe807b42a6db021ef6ea08eda334 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal327ffe807b42a6db021ef6ea08eda334 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'admin::components.products.search','data' => ['ref' => 'productSearch',':addedProductIds' => 'addedProductIds','@onProductAdded' => 'addSelected($event)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin::products.search'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['ref' => 'productSearch',':added-product-ids' => 'addedProductIds','@onProductAdded' => 'addSelected($event)']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal327ffe807b42a6db021ef6ea08eda334)): ?>
<?php $attributes = $__attributesOriginal327ffe807b42a6db021ef6ea08eda334; ?>
<?php unset($__attributesOriginal327ffe807b42a6db021ef6ea08eda334); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal327ffe807b42a6db021ef6ea08eda334)): ?>
<?php $component = $__componentOriginal327ffe807b42a6db021ef6ea08eda334; ?>
<?php unset($__componentOriginal327ffe807b42a6db021ef6ea08eda334); ?>
<?php endif; ?>
        </div>
    </script>

    <?php
        $productLinksPayload = json_encode([
            'currentProduct' => $product,
            'up_sells' => $product->up_sells()->with('images')->get(),
            'cross_sells' => $product->cross_sells()->with('images')->get(),
            'related_products' => $product->related_products()->with('images')->get(),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    ?>

    <script type="application/json" id="v-product-links-data"><?php echo $productLinksPayload; ?></script>

    <script type="module">
        app.component('v-product-links', {
            template: '#v-product-links-template',

            data() {
                const payload = JSON.parse(document.getElementById('v-product-links-data')?.textContent || '{}');

                return {
                    currentProduct: payload.currentProduct || {},

                    selectedType: 'related_products',

                    types: [
                        {
                            key: 'related_products',
                            title: `<?php echo app('translator')->get('admin::app.catalog.products.edit.links.related-products.title'); ?>`,
                            info: `<?php echo app('translator')->get('admin::app.catalog.products.edit.links.related-products.info'); ?>`,
                            empty_info: `<?php echo app('translator')->get('admin::app.catalog.products.edit.links.related-products.empty-info'); ?>`,
                        }, {
                            key: 'up_sells',
                            title: `<?php echo app('translator')->get('admin::app.catalog.products.edit.links.up-sells.title'); ?>`,
                            info: `<?php echo app('translator')->get('admin::app.catalog.products.edit.links.up-sells.info'); ?>`,
                            empty_info: `<?php echo app('translator')->get('admin::app.catalog.products.edit.links.up-sells.empty-info'); ?>`,
                        }, {
                            key: 'cross_sells',
                            title: `<?php echo app('translator')->get('admin::app.catalog.products.edit.links.cross-sells.title'); ?>`,
                            info: `<?php echo app('translator')->get('admin::app.catalog.products.edit.links.cross-sells.info'); ?>`,
                            empty_info: `<?php echo app('translator')->get('admin::app.catalog.products.edit.links.cross-sells.empty-info'); ?>`,
                        }
                    ],

                    addedProducts: {
                        'up_sells': payload.up_sells || [],

                        'cross_sells': payload.cross_sells || [],

                        'related_products': payload.related_products || []
                    },
                }
            },

            computed: {
                addedProductIds() {
                    let productIds = this.addedProducts[this.selectedType].map(product => product.id);

                    productIds.push(this.currentProduct.id);

                    return productIds;
                }
            },

            methods: {
                addSelected(selectedProducts) {
                    this.addedProducts[this.selectedType] = [...this.addedProducts[this.selectedType], ...selectedProducts];
                },

                remove(type, product) {
                    this.$emitter.emit('open-confirm-modal', {
                        agree: () => {
                            this.addedProducts[type] = this.addedProducts[type].filter(item => item.id !== product.id);
                        },
                    });
                },

                totalQty(product) {
                    let qty = 0;

                    product.inventories.forEach(function (inventory) {
                        qty += inventory.qty;
                    });

                    return qty;
                }
            }
        });
    </script>
<?php $__env->stopPush(); endif; ?><?php /**PATH G:\SwiftEx\swiftshop\alashabshop\resources\views\admin\catalog\products\edit\links.blade.php ENDPATH**/ ?>