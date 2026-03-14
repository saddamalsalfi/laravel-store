<v-announcement-ticker :errors="errors">
    <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
        <div class="h-24 w-full animate-pulse rounded bg-gray-100 dark:bg-gray-800"></div>
    </div>
</v-announcement-ticker>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-announcement-ticker-template"
    >
        <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <div class="mb-2.5 flex items-center justify-between gap-x-2.5">
                    <div class="flex flex-col gap-1">
                        <p class="text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.settings.themes.edit.announcement-ticker')
                        </p>

                        <p class="text-xs font-medium text-gray-500 dark:text-gray-300">
                            @lang('admin::app.settings.themes.edit.announcement-ticker-description')
                        </p>
                    </div>

                    <div
                        class="secondary-button"
                        @click="openCreate()"
                    >
                        @lang('admin::app.settings.themes.edit.add-item')
                    </div>
                </div>

                <x-admin::form.control-group class="pt-4">
                    <x-admin::form.control-group.label>
                        @lang('admin::app.settings.themes.edit.ticker-title')
                    </x-admin::form.control-group.label>

                    <v-field
                        type="text"
                        :name="activeLocale + '[options][title]'"
                        v-model="activeOptions.title"
                        class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                        label="@lang('admin::app.settings.themes.edit.ticker-title')"
                        placeholder="@lang('admin::app.settings.themes.edit.ticker-title')"
                    >
                    </v-field>
                </x-admin::form.control-group>

                <div class="mb-4 flex flex-wrap items-center gap-2">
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

                <div class="grid gap-4 pb-2 md:grid-cols-3">
                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label>
                            @lang('admin::app.settings.themes.edit.ticker-background-color')
                        </x-admin::form.control-group.label>

                        <input
                            type="color"
                            :name="activeLocale + '[options][background_color]'"
                            v-model="activeOptions.background_color"
                            class="h-10 w-full cursor-pointer rounded-md border border-gray-300 bg-white p-1 dark:border-gray-800 dark:bg-gray-900"
                        >
                    </x-admin::form.control-group>

                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label>
                            @lang('admin::app.settings.themes.edit.ticker-direction')
                        </x-admin::form.control-group.label>

                        <select
                            :name="activeLocale + '[options][direction]'"
                            v-model="activeOptions.direction"
                            class="custom-select flex min-h-[39px] w-full rounded-md border bg-white px-3 py-1.5 text-sm font-normal text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400"
                        >
                            <option value="left">@lang('admin::app.settings.themes.edit.ticker-direction-left')</option>
                            <option value="right">@lang('admin::app.settings.themes.edit.ticker-direction-right')</option>
                        </select>
                    </x-admin::form.control-group>

                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label>
                            @lang('admin::app.settings.themes.edit.ticker-speed')
                        </x-admin::form.control-group.label>

                        <v-field
                            type="number"
                            min="5"
                            max="120"
                            step="1"
                            :name="activeLocale + '[options][speed]'"
                            v-model="activeOptions.speed"
                            class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                            rules="required|numeric|min_value:5"
                            label="@lang('admin::app.settings.themes.edit.ticker-speed')"
                            placeholder="30"
                        >
                        </v-field>
                    </x-admin::form.control-group>
                </div>

                <template v-for="locale in locales">
                    <input type="hidden" :name="locale.code + '[options][title]'" :value="optionsByLocale[locale.code].title">
                    <input type="hidden" :name="locale.code + '[options][background_color]'" :value="optionsByLocale[locale.code].background_color">
                    <input type="hidden" :name="locale.code + '[options][direction]'" :value="optionsByLocale[locale.code].direction">
                    <input type="hidden" :name="locale.code + '[options][speed]'" :value="optionsByLocale[locale.code].speed">

                    <template v-for="(item, index) in optionsByLocale[locale.code].items">
                        <input type="hidden" :name="locale.code + '[options][items][' + index + '][text]'" :value="item.text">
                        <input type="hidden" :name="locale.code + '[options][items][' + index + '][link]'" :value="item.link">
                    </template>
                </template>

                <div
                    v-if="activeOptions.items.length"
                    class="grid pt-2"
                >
                    <div
                        v-for="(item, index) in activeOptions.items"
                        class="flex items-start justify-between gap-2.5 py-4"
                        :class="{
                            'border-b border-slate-300 dark:border-gray-800': index < activeOptions.items.length - 1
                        }"
                    >
                        <div class="grid gap-1">
                            <p class="text-gray-700 dark:text-gray-200">@{{ item.text }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">@{{ item.link || '-' }}</p>
                        </div>

                        <div class="flex items-center gap-4">
                            <p class="cursor-pointer text-blue-600 hover:underline" @click="openEdit(item, index)">
                                @lang('admin::app.settings.themes.edit.edit')
                            </p>

                            <p class="cursor-pointer text-red-600 hover:underline" @click="remove(index)">
                                @lang('admin::app.settings.themes.edit.delete')
                            </p>
                        </div>
                    </div>
                </div>

                <div
                    v-else
                    class="grid justify-center justify-items-center gap-3.5 px-2.5 py-10"
                >
                    <img
                        class="h-[120px] w-[120px] p-2 dark:mix-blend-exclusion dark:invert"
                        src="{{ alashab_asset('images/empty-placeholders/default.svg') }}"
                        alt="@lang('admin::app.settings.themes.edit.announcement-ticker')"
                    >

                    <div class="flex flex-col items-center gap-1.5">
                        <p class="text-base font-semibold text-gray-400">
                            @lang('admin::app.settings.themes.edit.announcement-ticker')
                        </p>
                    </div>
                </div>
            </div>

            <x-admin::form
                v-slot="{ handleSubmit }"
                as="div"
                ref="tickerForm"
            >
                <form @submit="handleSubmit($event, saveItem)">
                    <x-admin::modal ref="tickerModal">
                        <x-slot:header>
                            <p class="text-lg font-bold text-gray-800 dark:text-white">
                                @lang('admin::app.settings.themes.edit.announcement-ticker')
                            </p>
                        </x-slot>

                        <x-slot:content>
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.settings.themes.edit.item-text')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="text"
                                    rules="required"
                                    v-model="selectedItem.text"
                                    :label="trans('admin::app.settings.themes.edit.item-text')"
                                    :placeholder="trans('admin::app.settings.themes.edit.item-text')"
                                />
                            </x-admin::form.control-group>

                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label>
                                    @lang('admin::app.settings.themes.edit.item-link')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="link"
                                    v-model="selectedItem.link"
                                    :label="trans('admin::app.settings.themes.edit.item-link')"
                                    :placeholder="trans('admin::app.settings.themes.edit.item-link')"
                                />
                            </x-admin::form.control-group>
                        </x-slot>

                        <x-slot:footer>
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
        id="v-announcement-ticker-options-by-locale"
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
        id="v-announcement-ticker-locales"
    >
        @json($currentChannel->locales->sortBy('name')->map(fn ($locale) => ['code' => $locale->code, 'name' => $locale->name])->values())
    </script>

    <script type="module">
        app.component('v-announcement-ticker', {
            template: '#v-announcement-ticker-template',

            props: ['errors'],

            data() {
                const optionsSource = document.getElementById('v-announcement-ticker-options-by-locale')?.textContent ?? '{}';

                const localesSource = document.getElementById('v-announcement-ticker-locales')?.textContent ?? '[]';

                const optionsByLocale = JSON.parse(optionsSource);

                const locales = JSON.parse(localesSource);

                const activeLocale = locales.find((locale) => locale.code === '{{ $currentLocale->code }}')?.code
                    ?? locales[0]?.code
                    ?? '{{ $currentLocale->code }}';

                return {
                    locales,
                    optionsByLocale,
                    activeLocale,
                    selectedIndex: null,
                    selectedItem: {
                        text: '',
                        link: '',
                    },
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

                    if (! Array.isArray(localeOptions.items)) {
                        localeOptions.items = [];
                    }

                    if (! localeOptions.title) {
                        localeOptions.title = '';
                    }

                    if (! localeOptions.background_color) {
                        localeOptions.background_color = '#111827';
                    }

                    if (! ['left', 'right'].includes(localeOptions.direction)) {
                        localeOptions.direction = 'left';
                    }

                    if (! localeOptions.speed || Number(localeOptions.speed) < 5) {
                        localeOptions.speed = 30;
                    }
                },

                openCreate() {
                    this.selectedIndex = null;
                    this.selectedItem = { text: '', link: '' };
                    this.$refs.tickerModal.toggle();
                },

                openEdit(item, index) {
                    this.selectedIndex = index;
                    this.selectedItem = { ...item };
                    this.$refs.tickerModal.toggle();
                },

                saveItem() {
                    this.ensureLocale(this.activeLocale);

                    if (this.selectedIndex === null) {
                        this.optionsByLocale[this.activeLocale].items.push({ ...this.selectedItem });
                    } else {
                        this.optionsByLocale[this.activeLocale].items[this.selectedIndex] = { ...this.selectedItem };
                    }

                    this.$refs.tickerModal.toggle();
                },

                remove(index) {
                    this.$emitter.emit('open-confirm-modal', {
                        agree: () => {
                            this.optionsByLocale[this.activeLocale].items.splice(index, 1);
                        },
                    });
                },
            },
        });
    </script>
@endPushOnce
