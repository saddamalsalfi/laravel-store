<v-offers-discounts :errors="errors">
    <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
        <div class="h-24 w-full animate-pulse rounded bg-gray-100 dark:bg-gray-800"></div>
    </div>
</v-offers-discounts>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-offers-discounts-template"
    >
        <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <div class="mb-2.5 flex items-center justify-between gap-x-2.5">
                    <div class="flex flex-col gap-1">
                        <p class="text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.settings.themes.edit.offers-discounts')
                        </p>

                        <p class="text-xs font-medium text-gray-500 dark:text-gray-300">
                            @lang('admin::app.settings.themes.edit.offers-discounts-description')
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

                <x-admin::form.control-group class="mb-2.5">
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

                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.themes.edit.limit')
                    </x-admin::form.control-group.label>

                    <v-field
                        type="number"
                        min="1"
                        step="1"
                        :name="activeLocale + '[options][limit]'"
                        v-model="activeOptions.limit"
                        class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                        rules="required|numeric|min_value:1"
                        label="@lang('admin::app.settings.themes.edit.limit')"
                        placeholder="@lang('admin::app.settings.themes.edit.limit')"
                    >
                    </v-field>
                </x-admin::form.control-group>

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
        id="v-offers-discounts-locales"
    >
        @json($currentChannel->locales->sortBy('name')->map(fn ($locale) => ['code' => $locale->code, 'name' => $locale->name])->values())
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

                const activeLocale = locales.find((locale) => locale.code === '{{ $currentLocale->code }}')?.code
                    ?? locales[0]?.code
                    ?? '{{ $currentLocale->code }}';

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
@endPushOnce
