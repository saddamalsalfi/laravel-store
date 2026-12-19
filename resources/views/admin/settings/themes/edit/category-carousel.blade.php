<v-category-carousel :errors="errors">
    <x-admin::shimmer.settings.themes.category-carousel />
</v-category-carousel>

<!-- Category Carousel Vue Component -->
@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-category-carousel-template"
    >
        <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <div class="mb-2.5 flex items-center justify-between gap-x-2.5">
                    <div class="flex flex-col gap-1">
                        <p class="text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.settings.themes.edit.category-carousel')
                        </p>

                        <p class="text-xs font-medium text-gray-500 dark:text-gray-300">
                            @lang('admin::app.settings.themes.edit.category-carousel-description')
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

                <!-- Sort -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.themes.edit.sort')
                    </x-admin::form.control-group.label>

                    <v-field
                        :name="activeLocale + '[options][filters][sort]'"
                        v-model="activeOptions.sort"
                        v-slot="{ field }"
                        rules="required"
                        label="@lang('admin::app.settings.themes.edit.sort')"
                    >
                        <select
                            :name="activeLocale + '[options][filters][sort]'"
                            v-bind="field"
                            class="custom-select flex min-h-[39px] w-full rounded-md border bg-white px-3 py-1.5 text-sm font-normal text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                        >
                            <option value="" selected disabled>
                                @lang('admin::app.settings.themes.edit.select')
                            </option>

                            <option value="desc">
                                @lang('admin::app.settings.themes.edit.desc')
                            </option>

                            <option value="asc">
                                @lang('admin::app.settings.themes.edit.asc')
                            </option>
                        </select>
                    </v-field>
                </x-admin::form.control-group>

                <!-- Limit -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.themes.edit.limit')
                    </x-admin::form.control-group.label>

                    <v-field
                        type="number"
                        min="1"
                        step="1"
                        :name="activeLocale + '[options][filters][limit]'"
                        v-model="activeOptions.limit"
                        class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                        rules="required|min_value:1"
                        label="@lang('admin::app.settings.themes.edit.limit')"
                        placeholder="@lang('admin::app.settings.themes.edit.limit')"
                    >
                    </v-field>
                </x-admin::form.control-group>

                <template v-for="locale in locales">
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

                    <div class="flex gap-2.5">
                        <div
                            class="secondary-button"
                            @click="$refs.categoryFilterModal.toggle()"
                        >
                            @lang('admin::app.settings.themes.edit.add-filter-btn')
                        </div>
                    </div>
                </div>

                <!-- Filters Lists -->
                <div
                    class="grid"
                    v-if="activeOptions.filters.length"
                    v-for="(filter, index) in activeOptions.filters"
                >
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
                                    <div> 
                                        @{{ "@lang('admin::app.settings.themes.edit.key')".replace(':key', filter.key) }}
                                    </div>
                                </p>

                                <p class="text-gray-600 dark:text-gray-300">
                                    @{{ "@lang('admin::app.settings.themes.edit.value')".replace(':value', filter.value) }}
                                </p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="grid place-content-start gap-1 text-right">
                            <div class="flex items-center gap-x-5">
                                <p 
                                    class="cursor-pointer text-red-600 transition-all hover:underline"
                                    @click="remove(filter)"
                                > 
                                    @lang('admin::app.settings.themes.edit.delete')
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters Illustration -->
                <div    
                    class="grid justify-center justify-items-center gap-3.5 px-2.5 py-10"
                    v-else
                >
                    <img
                        class="h-40 w-40 p-2 dark:mix-blend-exclusion dark:invert"
                        src="{{ store_asset('images/empty-placeholders/default.svg') }}"
                        alt="@lang('admin::app.settings.themes.edit.category-carousel')"
                    >

                    <div class="flex flex-col items-center gap-1.5">
                        <p class="text-base font-semibold text-gray-400">
                            @lang('admin::app.settings.themes.edit.category-carousel')
                        </p>

                        <p class="text-gray-400">
                            @lang('admin::app.settings.themes.edit.category-carousel-description')
                        </p>
                    </div>

                    <div 
                        class="secondary-button"
                        @click="$refs.categoryFilterModal.toggle()"
                    >
                        @lang('admin::app.settings.themes.edit.add-filter-btn')
                    </div>
                </div>
            </div>

            <!-- For Filter Form -->
            <x-admin::form
                v-slot="{ meta, errors, handleSubmit }"
                as="div"
            >
                <form @submit="handleSubmit($event, addFilter)">
                    <x-admin::modal ref="categoryFilterModal">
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
                                            :text="option.name"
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
                                   
                                    <!-- Hint for parent_id -->
                                    <p 
                                        class="mt-1 text-xs text-gray-500" 
                                        v-if="filters.applied.code === 'parent_id' || filters.applied.code === undefined"
                                    >
                                        @lang('admin::app.settings.themes.edit.parent-id-hint')
                                    </p>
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
        id="v-category-carousel-options-by-locale"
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
        id="v-category-carousel-locales"
    >
        @json($currentChannel->locales->sortBy('name')->map(fn ($locale) => ['code' => $locale->code, 'name' => $locale->name])->values())
    </script>

    <script type="module">
        app.component('v-category-carousel', {
            template: '#v-category-carousel-template',

            props: ['errors'],

            data() {
                const optionsSource = document.getElementById('v-category-carousel-options-by-locale')?.textContent ?? '{}';

                const localesSource = document.getElementById('v-category-carousel-locales')?.textContent ?? '[]';

                const optionsByLocale = JSON.parse(optionsSource);

                const locales = JSON.parse(localesSource);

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
                                id: 'parent_id',
                                code: 'parent_id',
                                name: "@lang('admin::app.settings.themes.edit.parent-id')",
                                type: 'text',
                            },
                            {
                                id: 'name',
                                code: 'name',
                                name: "@lang('admin::app.settings.themes.edit.name')",
                                type: 'text',
                            },
                            {
                                id: 'status',
                                code: 'status',
                                name: "@lang('admin::app.settings.themes.edit.status')",
                                type: 'select',
                                options: [
                                    {
                                        id: '1',
                                        name: "@lang('admin::app.settings.themes.edit.active')",
                                    },
                                    {
                                        id: '0',
                                        name: "@lang('admin::app.settings.themes.edit.inactive')",
                                    },
                                ],
                            },
                        ],

                        applied: [],
                    },
                };
            },

            created() {
                this.locales.forEach((locale) => this.ensureLocale(locale.code));

                if (! this.optionsByLocale[this.activeLocale]) {
                    this.ensureLocale(this.activeLocale);
                }
            },

            computed: {
                activeOptions() {
                    return this.optionsByLocale[this.activeLocale];
                },
            },
            
            methods: {
                ensureLocale(localeCode) {
                    if (! this.optionsByLocale[localeCode]) {
                        this.optionsByLocale[localeCode] = {};
                    }

                    const localeOptions = this.optionsByLocale[localeCode];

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

                    this.$refs.categoryFilterModal.toggle();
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
