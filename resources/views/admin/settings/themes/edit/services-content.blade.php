<v-services-content :errors="errors">
    <x-admin::shimmer.settings.themes.services-content />
</v-services-content>

@php
    $channelLocales = $currentChannel->locales->sortBy('name')->values();
@endphp

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-services-content-template"
    >
        <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <div class="mb-2.5 flex items-center justify-between gap-x-2.5">
                    <div class="flex flex-col gap-1">
                        <p class="text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.settings.themes.edit.services-content.services')
                        </p>

                        <p class="text-xs font-medium text-gray-500 dark:text-gray-300">
                            @lang('admin::app.settings.themes.edit.services-content.service-info')
                        </p>
                    </div>

                    <div
                        class="secondary-button"
                        @click="openCreate()"
                    >
                        @lang('admin::app.settings.themes.edit.services-content.add-btn')
                    </div>
                </div>

                <div
                    v-if="combinedServices.length"
                    class="pt-3"
                >
                    <div
                        v-for="(service, index) in combinedServices"
                        class="flex cursor-pointer justify-between gap-2.5 py-5"
                        :class="{
                            'border-b border-slate-300 dark:border-gray-800': index < combinedServices.length - 1
                        }"
                    >
                        <div class="grid place-content-start gap-1.5">
                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.settings.themes.edit.title-ar'):
                                <span class="text-gray-700 dark:text-gray-200">@{{ service.title_ar || '-' }}</span>
                            </p>

                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.settings.themes.edit.title-en'):
                                <span class="text-gray-700 dark:text-gray-200">@{{ service.title_en || '-' }}</span>
                            </p>

                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.settings.themes.edit.description-ar'):
                                <span class="text-gray-700 dark:text-gray-200">@{{ service.description_ar || '-' }}</span>
                            </p>

                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.settings.themes.edit.description-en'):
                                <span class="text-gray-700 dark:text-gray-200">@{{ service.description_en || '-' }}</span>
                            </p>

                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.settings.themes.edit.services-content.service-icon'):
                                <span class="text-gray-700 dark:text-gray-200">@{{ service.service_icon || '-' }}</span>
                            </p>
                        </div>

                        <div class="grid place-content-start gap-1 text-right">
                            <div class="flex items-center gap-x-5">
                                <p
                                    class="cursor-pointer text-blue-600 transition-all hover:underline"
                                    @click="openEdit(service)"
                                >
                                    @lang('admin::app.settings.themes.edit.edit')
                                </p>

                                <p
                                    class="cursor-pointer text-red-600 transition-all hover:underline"
                                    @click="remove(service)"
                                >
                                    @lang('admin::app.settings.themes.edit.services-content.delete')
                                </p>
                            </div>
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
                        alt="@lang('admin::app.settings.themes.edit.services-content.services')"
                    >

                    <div class="flex flex-col items-center gap-1.5">
                        <p class="text-base font-semibold text-gray-400">
                            @lang('admin::app.settings.themes.edit.services-content.add-btn')
                        </p>

                        <p class="text-gray-400">
                            @lang('admin::app.settings.themes.edit.services-content.service-info')
                        </p>
                    </div>
                </div>

                <template v-for="locale in locales" :key="locale.code">
                    <template v-for="(service, index) in optionsByLocale[locale.code].services" :key="locale.code + '-' + index">
                        <input type="hidden" :name="locale.code + '[options][' + index + '][title]'" :value="service.title">
                        <input type="hidden" :name="locale.code + '[options][' + index + '][description]'" :value="service.description">
                        <input type="hidden" :name="locale.code + '[options][' + index + '][service_icon]'" :value="service.service_icon">
                    </template>
                </template>
            </div>

            <x-admin::modal ref="serviceModal">
                <x-slot:header>
                    <p class="text-lg font-bold text-gray-800 dark:text-white">
                        <template v-if="form.key === null">
                            @lang('admin::app.settings.themes.edit.services-content.add-btn')
                        </template>

                        <template v-else>
                            @lang('admin::app.settings.themes.edit.services-content.update-service')
                        </template>
                    </p>
                </x-slot>

                <x-slot:content>
                    <div class="grid gap-4">
                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('admin::app.settings.themes.edit.title-ar')
                            </x-admin::form.control-group.label>

                            <input
                                type="text"
                                v-model="form.title_ar"
                                class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                            />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('admin::app.settings.themes.edit.title-en')
                            </x-admin::form.control-group.label>

                            <input
                                type="text"
                                v-model="form.title_en"
                                class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                            />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.settings.themes.edit.description-ar')
                            </x-admin::form.control-group.label>

                            <textarea
                                v-model="form.description_ar"
                                class="flex min-h-[90px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                            ></textarea>
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.settings.themes.edit.description-en')
                            </x-admin::form.control-group.label>

                            <textarea
                                v-model="form.description_en"
                                class="flex min-h-[90px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                            ></textarea>
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('admin::app.settings.themes.edit.services-content.service-icon-class')
                            </x-admin::form.control-group.label>

                            <input
                                type="text"
                                v-model="form.service_icon"
                                class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                            />
                        </x-admin::form.control-group>
                    </div>
                </x-slot>

                <x-slot:footer>
                    <x-admin::button
                        button-type="button"
                        class="primary-button justify-center"
                        :title="trans('admin::app.settings.themes.edit.services-content.save-btn')"
                        @click="save"
                    />
                </x-slot>
            </x-admin::modal>
        </div>
    </script>

    <script
        type="application/json"
        id="v-services-content-options-by-locale"
    >
        @json(
            $channelLocales->mapWithKeys(function ($locale) use ($theme) {
                return [
                    $locale->code => $theme->translate($locale->code)?->options ?? null,
                ];
            })
        )
    </script>

    <script
        type="application/json"
        id="v-services-content-locales"
    >
        @json($channelLocales->map(fn ($locale) => ['code' => $locale->code, 'name' => $locale->name, 'direction' => $locale->direction])->values())
    </script>

    <script type="module">
        app.component('v-services-content', {
            template: '#v-services-content-template',

            props: ['errors'],

            data() {
                const optionsByLocale = JSON.parse(document.getElementById('v-services-content-options-by-locale')?.textContent ?? '{}');
                const locales = JSON.parse(document.getElementById('v-services-content-locales')?.textContent ?? '[]');

                const findLocaleCode = (predicate) => locales.find(predicate)?.code;

                const localeAr = findLocaleCode((locale) => /^ar([_-]|$)/i.test(locale.code || ''))
                    ?? findLocaleCode((locale) => /arabic|العربية|عربي/i.test(locale.name || ''))
                    ?? findLocaleCode((locale) => (locale.direction || '').toLowerCase() === 'rtl')
                    ?? locales[0]?.code
                    ?? '{{ $currentLocale->code }}';

                const localeEn = findLocaleCode((locale) => /^en([_-]|$)/i.test(locale.code || ''))
                    ?? findLocaleCode((locale) => /english|الانجليزية|الإنجليزية/i.test(locale.name || ''))
                    ?? findLocaleCode((locale) => locale.code !== localeAr)
                    ?? localeAr;

                return {
                    locales,
                    optionsByLocale,
                    localeAr,
                    localeEn,
                    form: {
                        key: null,
                        title_ar: '',
                        title_en: '',
                        description_ar: '',
                        description_en: '',
                        service_icon: '',
                    },
                };
            },

            created() {
                this.locales.forEach((locale) => this.ensureLocale(locale.code));
            },

            computed: {
                combinedServices() {
                    const result = [];

                    const left = this.optionsByLocale[this.localeAr] ?? { services: [] };
                    const right = this.optionsByLocale[this.localeEn] ?? { services: [] };

                    const leftItems = Array.isArray(left.services) ? left.services : [];
                    const rightItems = Array.isArray(right.services) ? right.services : [];

                    const max = Math.max(leftItems.length, rightItems.length);

                    for (let key = 0; key < max; key++) {
                        const arItem = leftItems[key] ?? {};
                        const enItem = rightItems[key] ?? {};

                        result.push({
                            key,
                            title_ar: arItem.title ?? '',
                            title_en: enItem.title ?? '',
                            description_ar: arItem.description ?? '',
                            description_en: enItem.description ?? '',
                            service_icon: arItem.service_icon ?? enItem.service_icon ?? '',
                        });
                    }

                    return result;
                },
            },

            methods: {
                ensureLocale(localeCode) {
                    const localeOptions = this.optionsByLocale[localeCode];

                    if (Array.isArray(localeOptions)) {
                        this.optionsByLocale[localeCode] = {
                            services: localeOptions,
                        };

                        return;
                    }

                    if (! localeOptions || typeof localeOptions !== 'object') {
                        this.optionsByLocale[localeCode] = {
                            services: [],
                        };

                        return;
                    }

                    if (Array.isArray(localeOptions.services)) {
                        return;
                    }

                    const inferredServices = Object.values(localeOptions)
                        .filter((item) => item && typeof item === 'object' && ('title' in item || 'description' in item || 'service_icon' in item));

                    this.optionsByLocale[localeCode] = {
                        services: inferredServices,
                    };
                },

                openCreate() {
                    this.form = {
                        key: null,
                        title_ar: '',
                        title_en: '',
                        description_ar: '',
                        description_en: '',
                        service_icon: '',
                    };

                    this.$refs.serviceModal.toggle();
                },

                openEdit(service) {
                    this.form = {
                        key: service.key,
                        title_ar: service.title_ar || '',
                        title_en: service.title_en || '',
                        description_ar: service.description_ar || '',
                        description_en: service.description_en || '',
                        service_icon: service.service_icon || '',
                    };

                    this.$refs.serviceModal.toggle();
                },

                save() {
                    this.ensureLocale(this.localeAr);
                    this.ensureLocale(this.localeEn);

                    const arItem = {
                        title: this.form.title_ar,
                        description: this.form.description_ar,
                        service_icon: this.form.service_icon,
                    };

                    const enItem = {
                        title: this.form.title_en,
                        description: this.form.description_en,
                        service_icon: this.form.service_icon,
                    };

                    const arServices = this.optionsByLocale[this.localeAr].services;
                    const enServices = this.optionsByLocale[this.localeEn].services;

                    if (this.form.key === null || this.form.key === undefined) {
                        arServices.push(arItem);
                        enServices.push(enItem);
                    } else {
                        arServices[this.form.key] = arItem;
                        enServices[this.form.key] = enItem;
                    }

                    this.$refs.serviceModal.toggle();
                },

                remove(service) {
                    this.$emitter.emit('open-confirm-modal', {
                        agree: () => {
                            this.ensureLocale(this.localeAr);
                            this.ensureLocale(this.localeEn);

                            this.optionsByLocale[this.localeAr].services.splice(service.key, 1);
                            this.optionsByLocale[this.localeEn].services.splice(service.key, 1);
                        },
                    });
                },
            },
        });
    </script>
@endPushOnce
