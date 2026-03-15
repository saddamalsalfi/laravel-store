<v-offers-discounts :errors="errors">
    <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
        <div class="h-24 w-full animate-pulse rounded bg-gray-100 dark:bg-gray-800"></div>
    </div>
</v-offers-discounts>

<?php if (! $__env->hasRenderedOnce('2e1e52e9-562c-4e2b-8760-7015688eccd5')): $__env->markAsRenderedOnce('2e1e52e9-562c-4e2b-8760-7015688eccd5');
$__env->startPush('scripts'); ?>
    <script
        type="text/x-template"
        id="v-offers-discounts-template"
    >
        <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <div class="mb-2.5 flex items-center justify-between gap-x-2.5">
                    <div class="flex flex-col gap-1">
                        <p class="text-base font-semibold text-gray-800 dark:text-white">
                            <?php echo app('translator')->get('admin::app.settings.themes.edit.offers-discounts'); ?>
                        </p>

                        <p class="text-xs font-medium text-gray-500 dark:text-gray-300">
                            <?php echo app('translator')->get('admin::app.settings.themes.edit.offers-discounts-description'); ?>
                        </p>
                    </div>
                </div>

                <div class="mb-4 flex flex-wrap items-center gap-2 pt-4">
                    <button
                        type="button"
                        v-for="locale in locales"
                        class="rounded-md border px-3 py-1.5 text-xs font-semibold"
                        :class="activeLocale === locale.code
                            ? 'border-blue-600 bg-blue-50 text-blue-700 dark:border-blue-500 dark:bg-blue-900/20 dark:text-blue-300'
                            : 'border-gray-300 text-gray-600 dark:border-gray-700 dark:text-gray-300'"
                        @click="activeLocale = locale.code"
                    >
                        {{ locale.name }} ({{ locale.code }})
                    </button>
                </div>

                <?php if (isset($component)) { $__componentOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'admin::components.form.control-group.index','data' => ['class' => 'mb-2.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin::form.control-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-2.5']); ?>
                    <?php if (isset($component)) { $__componentOriginal8378211f70f8c39b16d47cecdac9c7c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8378211f70f8c39b16d47cecdac9c7c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'admin::components.form.control-group.label','data' => ['class' => 'required']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin::form.control-group.label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'required']); ?>
                        <?php echo app('translator')->get('admin::app.settings.themes.edit.filter-title'); ?>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8378211f70f8c39b16d47cecdac9c7c8)): ?>
<?php $attributes = $__attributesOriginal8378211f70f8c39b16d47cecdac9c7c8; ?>
<?php unset($__attributesOriginal8378211f70f8c39b16d47cecdac9c7c8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8378211f70f8c39b16d47cecdac9c7c8)): ?>
<?php $component = $__componentOriginal8378211f70f8c39b16d47cecdac9c7c8; ?>
<?php unset($__componentOriginal8378211f70f8c39b16d47cecdac9c7c8); ?>
<?php endif; ?>

                    <v-field
                        type="text"
                        :name="activeLocale + '[options][title]'"
                        v-model="activeOptions.title"
                        class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                        rules="required"
                        label="<?php echo app('translator')->get('admin::app.settings.themes.edit.filter-title'); ?>"
                        placeholder="<?php echo app('translator')->get('admin::app.settings.themes.edit.filter-title'); ?>"
                    >
                    </v-field>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3)): ?>
<?php $attributes = $__attributesOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3; ?>
<?php unset($__attributesOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3)): ?>
<?php $component = $__componentOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3; ?>
<?php unset($__componentOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'admin::components.form.control-group.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin::form.control-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <?php if (isset($component)) { $__componentOriginal8378211f70f8c39b16d47cecdac9c7c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8378211f70f8c39b16d47cecdac9c7c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'admin::components.form.control-group.label','data' => ['class' => 'required']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin::form.control-group.label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'required']); ?>
                        <?php echo app('translator')->get('admin::app.settings.themes.edit.limit'); ?>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8378211f70f8c39b16d47cecdac9c7c8)): ?>
<?php $attributes = $__attributesOriginal8378211f70f8c39b16d47cecdac9c7c8; ?>
<?php unset($__attributesOriginal8378211f70f8c39b16d47cecdac9c7c8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8378211f70f8c39b16d47cecdac9c7c8)): ?>
<?php $component = $__componentOriginal8378211f70f8c39b16d47cecdac9c7c8; ?>
<?php unset($__componentOriginal8378211f70f8c39b16d47cecdac9c7c8); ?>
<?php endif; ?>

                    <v-field
                        type="number"
                        min="1"
                        step="1"
                        :name="activeLocale + '[options][limit]'"
                        v-model="activeOptions.limit"
                        class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                        rules="required|numeric|min_value:1"
                        label="<?php echo app('translator')->get('admin::app.settings.themes.edit.limit'); ?>"
                        placeholder="<?php echo app('translator')->get('admin::app.settings.themes.edit.limit'); ?>"
                    >
                    </v-field>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3)): ?>
<?php $attributes = $__attributesOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3; ?>
<?php unset($__attributesOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3)): ?>
<?php $component = $__componentOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3; ?>
<?php unset($__componentOriginal7b1bc76a00ab5e7f1bf2c6429dae85a3); ?>
<?php endif; ?>

                <template v-for="locale in locales">
                    <input type="hidden" :name="locale.code + '[options][title]'" :value="optionsByLocale[locale.code].title">
                    <input type="hidden" :name="locale.code + '[options][limit]'" :value="optionsByLocale[locale.code].limit">
                </template>
            </div>
        </div>
    </script>

    <script
        type="application/json"
        id="v-offers-discounts-options-by-locale"
    >
        <?php echo json_encode(
            $currentChannel->locales->sortBy('name')->mapWithKeys(function ($locale) use ($theme) {
                return [
                    $locale->code => $theme->translate($locale->code)?->options ?? null, ];
            }), 512) ?>
    </script>

    <script
        type="application/json"
        id="v-offers-discounts-locales"
    >
        <?php echo json_encode($currentChannel->locales->sortBy('name')->map(fn ($locale) => ['code' => $locale->code, 'name' => $locale->name])->values(), 512) ?>
    </script>

    <script type="module">
        app.component('v-offers-discounts', {
            template: '#v-offers-discounts-template',

            props: ['errors'],

            data() {
                const optionsSource = document.getElementById('v-offers-discounts-options-by-locale')?.textContent ?? '{}';

                const localesSource = document.getElementById('v-offers-discounts-locales')?.textContent ?? '[]';

                const optionsByLocale = JSON.parse(optionsSource);

                const locales = JSON.parse(localesSource);

                const activeLocale = locales.find((locale) => locale.code === '<?php echo e($currentLocale->code); ?>')?.code
                    ?? locales[0]?.code
                    ?? '<?php echo e($currentLocale->code); ?>';

                return {
                    locales,
                    optionsByLocale,
                    activeLocale,
                };
            },

            created() {
                this.locales.forEach((locale) => this.ensureLocale(locale.code));
            },

            computed: {
                activeOptions() {
                    this.ensureLocale(this.activeLocale);

                    return this.optionsByLocale[this.activeLocale];
                },
            },

            methods: {
                ensureLocale(localeCode) {
                    if (! this.optionsByLocale[localeCode]) {
                        this.optionsByLocale[localeCode] = {};
                    }

                    const localeOptions = this.optionsByLocale[localeCode];

                    if (! localeOptions.title) {
                        localeOptions.title = '';
                    }

                    if (! localeOptions.limit || Number(localeOptions.limit) < 1) {
                        localeOptions.limit = 8;
                    }
                },
            },
        });
    </script>
<?php $__env->stopPush(); endif; ?>
<?php /**PATH G:\SwiftEx\swiftshop\alashabshop\resources\views\admin\settings\themes\edit\offers-discounts.blade.php ENDPATH**/ ?>