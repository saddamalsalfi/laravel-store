<v-product-carousel :errors="errors">
    <x-admin::shimmer.settings.themes.product-carousel />
</v-product-carousel>

@php
    $filterableAttributes = app(App\Attribute\Repositories\AttributeRepository::class)
        ->with([
            'options' => function ($query) {
                $query->orderBy('sort_order');
            },
            'options.translation' => function ($q) {
                $q->where('locale', core()->getCurrentLocale()->code);
            },
        ])
        ->getFilterableAttributes();
@endphp

<!-- Product Carousel Vue Component -->
@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-product-carousel-template"
    >
        <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <div class="mb-2.5 flex items-center justify-between gap-x-2.5">
                    <div class="flex flex-col gap-1">
                        <p class="text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.settings.themes.edit.product-carousel')
                        </p>

                        <p class="text-xs font-medium text-gray-500 dark:text-gray-300">
                            @lang('admin::app.settings.themes.edit.product-carousel-description')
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
                        @{{ locale.name }} (@{{ locale.code }})
                    </button>
                </div>

                <!-- Title -->
                <x-admin::form.control-group class="mb-2.5 pt-4">
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.themes.edit.filter-title')
                    </x-admin::form.control-group.label>

                    <v-field
                        type="text"
                        :name="activeLocale + '[options][title]'"
                        v-model="activeOptions.title"
                        class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                        rules="required"
                        label="@lang('admin::app.settings.themes.edit.filter-title')"
                        placeholder="@lang('admin::app.settings.themes.edit.filter-title')"
                    >
                    </v-field>
                </x-admin::form.control-group>

                <!-- Sort -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.themes.edit.sort')
                    </x-admin::form.control-group.label>

                    <v-field
                        :name="activeLocale + '[options][filters][sort]'"
                        v-slot="{ field }"
                        rules="required"
                        v-model="activeOptions.sort"
                        label="@lang('admin::app.settings.themes.edit.sort')"
                    >
                        <select
                            :name="activeLocale + '[options][filters][sort]'"
                            v-bind="field"
                            class="custom-select flex min-h-[39px] w-full rounded-md border bg-white px-3 py-1.5 text-sm font-normal text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400"
                        >
                            <option value="" selected disabled>
                                @lang('admin::app.settings.themes.edit.select')
                            </option>
                            
                            @foreach (
                                product_toolbar()->getAvailableOrders()->pluck('title', 'value') 
                                as $key => $availableOrder
                            )
                                <option value="{{ $key }}">{{ $availableOrder }}</option>
                            @endforeach
                        </select>
                    </v-field>
                </x-admin::form.control-group>

                <!-- Limit -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.themes.edit.limit')
                    </x-admin::form.control-group.label>

                    <v-field
                        type="select"
                        :name="activeLocale + '[options][filters][limit]'"
                        v-slot="{ field }"
                        rules="required"
                        v-model="activeOptions.limit"
                        label="@lang('admin::app.settings.themes.edit.limit')"
                    >
                        <select
                            :name="activeLocale + '[options][filters][limit]'"
                            v-bind="field"
                            class="custom-select flex min-h-[39px] w-full rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-normal text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400"
                        >
                            <option value="" selected disabled>@lang('admin::app.settings.themes.edit.select')</option>

                            @foreach (product_toolbar()->getAvailableLimits() as $availableLimit)
                                <option value="{{ $availableLimit }}">{{ $availableLimit }}</option>
                            @endforeach
                        </select>
                    </v-field>
                </x-admin::form.control-group>

                <template v-for="locale in locales">
                    <input type="hidden" :name="locale.code + '[options][title]'" :value="optionsByLocale[locale.code].title">
                    <input type="hidden" :name="locale.code + '[options][filters][sort]'" :value="optionsByLocale[locale.code].sort">
                    <input type="hidden" :name="locale.code + '[options][filters][limit]'" :value="optionsByLocale[locale.code].limit">

                    <template v-for="(filter, index) in optionsByLocale[locale.code].filters">
                        <input type="hidden" :name="locale.code + '[options][filters][' + filter.key + ']'" :value="filter.value">
                    </template>
                </template>

                <span class="mb-4 mt-4 block w-full border-b dark:border-gray-800"></span>

                <div class="flex items-center justify-between gap-x-2.5">
                    <div class="flex flex-col gap-1">
                        <p class="text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.settings.themes.edit.filters')
                        </p>
                    </div>

                    <!-- Add Filter Button -->
                    <div
                        class="secondary-button"
                        @click="$refs.productFilterModal.toggle()"
                    >
                        @lang('admin::app.settings.themes.edit.add-filter-btn')
                    </div>
                </div>

                <!-- Filters Lists -->
                <div
                    class="grid"
                    v-if="activeOptions.filters.length"
                    v-for="(filter, index) in activeOptions.filters"
                >
                    <!-- Hidden Input -->
                    <!-- Details -->
                    <div 
                        class="flex cursor-pointer items-center justify-between gap-2.5 py-5"
                        :class="{
                            'border-b border-slate-300 dark:border-gray-800': index < activeOptions.filters.length - 1
                        }"
                    >
                        <div class="flex gap-2.5">
                            <div class="grid place-content-start gap-1.5">
                                <p class="text-gray-600 dark:text-gray-300">
                                    @{{ "@lang('admin::app.settings.themes.edit.key')".replace(':key', filter.key) }}
                                </p>

                                <p class="text-gray-600 dark:text-gray-300">
                                    @{{ "@lang('admin::app.settings.themes.edit.value')".replace(':value', filter.value) }}
                                </p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="grid place-content-start gap-1 text-right">
                            <p 
                                class="cursor-pointer text-red-600 transition-all hover:underline"
                                @click="remove(filter)"
                            > 
                                @lang('admin::app.settings.themes.edit.delete')
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Filters Illustration -->
                <div
                    class="grid justify-center justify-items-center gap-3.5 px-2.5 py-10"
                    v-else
                >
                    <img
                        class="h-[120px] w-[120px] p-2 dark:mix-blend-exclusion dark:invert"
                        src="{{ alashab_asset('images/empty-placeholders/default.svg') }}"
                        alt="@lang('admin::app.settings.themes.edit.product-carousel')"
                    >

                    <div class="flex flex-col items-center gap-1.5">
                        <p class="text-base font-semibold text-gray-400">
                            @lang('admin::app.settings.themes.edit.product-carousel')
                        </p>

                        <p class="text-gray-400">
                            @lang('admin::app.settings.themes.edit.product-carousel-description')
                        </p>
                    </div>
                </div>
            </div>

            <!-- For Filter Form -->
            <x-admin::form
                v-slot="{ meta, errors, handleSubmit }"
                as="div"
            >
                <form @submit="handleSubmit($event, addFilter)">
                    <x-admin::modal ref="productFilterModal">
                        <!-- Modal Header -->
                        <x-slot:header>
                            <p class="text-lg font-bold text-gray-800 dark:text-white">
                                @lang('admin::app.settings.themes.edit.create-filter')
                            </p>
                        </x-slot>

                        <!-- Modal Content -->
                        <x-slot:content>
                            <!-- Key -->
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.settings.themes.edit.key-input')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="select"
                                    name="key"
                                    ::value="filters.available[0].code"
                                    rules="required"
                                    :label="trans('admin::app.settings.themes.edit.key-input')"
                                    @change="handleFilter($event)"
                                >
                                    <option
                                        v-for="filter in filters.available"
                                        :value="filter.code"
                                        :text="filter.name"
                                    ></option>
                                </x-admin::form.control-group.control>

                                <x-admin::form.control-group.error control-name="key" />
                            </x-admin::form.control-group>

                            <!-- Value -->
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.settings.themes.edit.value-input')
                                </x-admin::form.control-group.label>

                                <template v-if="filters.applied.type == 'select'">
                                    <x-admin::form.control-group.control
                                        type="select"
                                        name="value"
                                        rules="required"
                                        :label="trans('admin::app.settings.themes.edit.value-input')"
                                        :placeholder="trans('admin::app.settings.themes.edit.value-input')"
                                    >
                                        <option
                                            v-for="option in filters.applied.options"
                                            :value="option.id"
                                            :text="option.label ?? option.admin_name"
                                        ></option>
                                    </x-admin::form.control-group.control>
                                </template>

                                <template v-else>
                                    <x-admin::form.control-group.control
                                        type="text"
                                        name="value"
                                        rules="required"
                                        :label="trans('admin::app.settings.themes.edit.value-input')"
                                        :placeholder="trans('admin::app.settings.themes.edit.value-input')" 
                                    />
                                </template>

                                <x-admin::form.control-group.error control-name="value" />
                            </x-admin::form.control-group>
                        </x-slot>

                        <!-- Modal Footer -->
                        <x-slot:footer>
                            <!-- Save Button -->
                            <x-admin::button
                                button-type="submit"
                                class="primary-button justify-center"
                                :title="trans('admin::app.settings.themes.edit.save-btn')"
                            />
                        </x-slot>
                    </x-admin::modal>
                </form>
            </x-admin::form>
        </div>
    </script>

    <script
        type="application/json"
        id="v-product-carousel-options-by-locale"
    >
        @json(
            $currentChannel->locales->sortBy('name')->mapWithKeys(function ($locale) use ($theme) {
                return [
                    $locale->code => $theme->translate($locale->code)?->options ?? null,
                ];
            })
        )
    </script>

    <script
        type="application/json"
        id="v-product-carousel-locales"
    >
        @json($currentChannel->locales->sortBy('name')->map(fn ($locale) => ['code' => $locale->code, 'name' => $locale->name])->values())
    </script>

    <script
        type="application/json"
        id="v-product-carousel-filterable-attributes"
    >@json($filterableAttributes)</script>

    <script type="module">
        app.component('v-product-carousel', {
            template: '#v-product-carousel-template',

            props: ['errors'],

            data() {
                const optionsSource = document.getElementById('v-product-carousel-options-by-locale')?.textContent ?? '{}';

                const localesSource = document.getElementById('v-product-carousel-locales')?.textContent ?? '[]';

                const filterableAttributesSource = document.getElementById('v-product-carousel-filterable-attributes')?.textContent ?? '[]';

                const optionsByLocale = JSON.parse(optionsSource);

                const locales = JSON.parse(localesSource);

                const filterableAttributes = JSON.parse(filterableAttributesSource);

                const activeLocale = locales.find((locale) => locale.code === '{{ $currentLocale->code }}')?.code
                    ?? locales[0]?.code
                    ?? '{{ $currentLocale->code }}';

                return {
                    locales,

                    optionsByLocale,

                    activeLocale,

                    filters: {
                        available: [
                            {
                                id: 'new',
                                code: 'new',
                                type: 'select',
                                name: "@lang('admin::app.settings.themes.edit.new')",
                                options: [
                                    {
                                        'id': 0,
                                        'admin_name': "@lang('admin::app.settings.themes.edit.no')",
                                    },
                                    {
                                        'id': 1,
                                        'admin_name': "@lang('admin::app.settings.themes.edit.yes')",
                                    },
                                ],
                            },
                            {
                                id: 'featured',
                                code: 'featured',
                                type: 'select',
                                name: "@lang('admin::app.settings.themes.edit.featured')",
                                options: [
                                    {
                                        'id': 0,
                                        'admin_name': "@lang('admin::app.settings.themes.edit.no')",
                                    },
                                    {
                                        'id': 1,
                                        'admin_name': "@lang('admin::app.settings.themes.edit.yes')",
                                    },
                                ],
                            },
                            {
                                id: 'category_id',
                                code: 'category_id',
                                type: 'text',
                                name: "@lang('admin::app.settings.themes.edit.category-id')",
                            },
                            ...filterableAttributes,
                        ],

                        applied: [],
                    },
                };
            },

            created() {
                this.locales.forEach((locale) => this.ensureLocale(locale.code));

                [this.filters.applied] = this.filters.available;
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

                    const rawFilters = localeOptions.filters;

                    if (Array.isArray(rawFilters)) {
                        localeOptions.filters = rawFilters
                            .filter((item) => item && typeof item === 'object' && 'key' in item)
                            .map((item) => ({ key: item.key, value: item.value }));

                        localeOptions.sort = localeOptions.sort ?? '';
                        localeOptions.limit = localeOptions.limit ?? '';

                        return;
                    }

                    const filterObject = rawFilters && typeof rawFilters === 'object'
                        ? rawFilters
                        : {};

                    localeOptions.sort = filterObject.sort ?? localeOptions.sort ?? '';
                    localeOptions.limit = filterObject.limit ?? localeOptions.limit ?? '';

                    localeOptions.filters = Object.keys(filterObject)
                        .filter((key) => ! ['sort', 'limit', 'title'].includes(key))
                        .map((key) => ({
                            key,
                            value: filterObject[key],
                        }));
                },

                addFilter(params) {
                    this.activeOptions.filters.push(params);

                    this.$refs.productFilterModal.toggle();
                },

                remove(filter) {
                    this.$emitter.emit('open-confirm-modal', {
                        agree: () => {
                            let index = this.activeOptions.filters.indexOf(filter);

                            this.activeOptions.filters.splice(index, 1);
                        }
                    });
                },

                handleFilter(event) {
                    this.filters.applied = this.filters.available.find(filter => filter.code == event.target.value);
                },
            },
        });
    </script>
@endPushOnce