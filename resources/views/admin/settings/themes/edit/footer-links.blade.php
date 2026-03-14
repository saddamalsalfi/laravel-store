<v-footer-links :errors="errors">
    <x-admin::shimmer.settings.themes.footer-links />
</v-footer-links>

@php
    $channelLocales = $currentChannel->locales->sortBy('name')->values();

    $cmsPagesByLocale = $channelLocales->mapWithKeys(function ($locale) use ($currentChannel) {
        $pages = \App\CMS\Models\Page::query()
            ->whereHas('channels', function ($query) use ($currentChannel) {
                $query->where('channels.id', $currentChannel->id);
            })
            ->get()
            ->map(function ($page) use ($locale) {
                $translation = $page->translate($locale->code);

                $urlKey = $translation?->url_key;

                if (! $urlKey) {
                    return null;
                }

                return [
                    'page_id' => $page->id,
                    'slug'  => $urlKey,
                    'title' => $translation?->page_title ?: $urlKey,
                    'url'   => route('shop.cms.page', $urlKey),
                ];
            })
            ->filter()
            ->values();

        return [$locale->code => $pages];
    });
@endphp

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-footer-links-template"
    >
        <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <div class="mb-2.5 flex items-center justify-between gap-x-2.5">
                    <div class="flex flex-col gap-1">
                        <p class="text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.settings.themes.edit.footer-link')
                        </p>

                        <p class="text-xs font-medium text-gray-500 dark:text-gray-300">
                            @lang('admin::app.settings.themes.edit.footer-link-description')
                        </p>
                    </div>

                    <div
                        class="secondary-button"
                        @click="openCreate()"
                    >
                        @lang('admin::app.settings.themes.edit.add-link')
                    </div>
                </div>

                <div
                    v-if="combinedLinks.length"
                    class="pt-3"
                >
                    <div
                        v-for="(link, index) in combinedLinks"
                        class="flex cursor-pointer justify-between gap-2.5 py-5"
                        :class="{
                            'border-b border-slate-300 dark:border-gray-800': index < combinedLinks.length - 1
                        }"
                    >
                        <div class="grid place-content-start gap-1.5">
                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.settings.themes.edit.column'):
                                <span class="text-gray-700 dark:text-gray-200">@{{ link.column }}</span>
                            </p>

                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.settings.themes.edit.title-ar'):
                                <span class="text-gray-700 dark:text-gray-200">@{{ link.title_ar || '-' }}</span>
                            </p>

                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.settings.themes.edit.title-en'):
                                <span class="text-gray-700 dark:text-gray-200">@{{ link.title_en || '-' }}</span>
                            </p>

                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.settings.themes.edit.link-ar'):
                                <a :href="link.url_ar || '#'" target="_blank" class="text-blue-600 hover:underline">
                                    @{{ link.url_ar || '-' }}
                                </a>
                            </p>

                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.settings.themes.edit.link-en'):
                                <a :href="link.url_en || '#'" target="_blank" class="text-blue-600 hover:underline">
                                    @{{ link.url_en || '-' }}
                                </a>
                            </p>

                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.settings.themes.edit.sort-order'):
                                <span class="text-gray-700 dark:text-gray-200">@{{ link.sort_order || '-' }}</span>
                            </p>
                        </div>

                        <div class="grid place-content-start gap-1 text-right">
                            <div class="flex items-center gap-x-5">
                                <p
                                    class="cursor-pointer text-blue-600 transition-all hover:underline"
                                    @click="openEdit(link)"
                                >
                                    @lang('admin::app.settings.themes.edit.edit')
                                </p>

                                <p
                                    class="cursor-pointer text-red-600 transition-all hover:underline"
                                    @click="remove(link)"
                                >
                                    @lang('admin::app.settings.themes.edit.delete')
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
                        alt="@lang('admin::app.settings.themes.edit.footer-link')"
                    >

                    <div class="flex flex-col items-center gap-1.5">
                        <p class="text-base font-semibold text-gray-400">
                            @lang('admin::app.settings.themes.edit.footer-link')
                        </p>

                        <p class="text-gray-400">
                            @lang('admin::app.settings.themes.edit.footer-link-description')
                        </p>
                    </div>
                </div>

                <template v-for="locale in locales" :key="locale.code">
                    <template v-for="(columnItems, columnKey) in optionsByLocale[locale.code]" :key="locale.code + '-' + columnKey">
                        <template v-for="(link, key) in columnItems" :key="locale.code + '-' + columnKey + '-' + key">
                            <input type="hidden" :name="locale.code + '[options][' + columnKey + '][' + key + ']'" :value="columnKey">
                            <input type="hidden" :name="locale.code + '[options][' + columnKey + '][' + key + '][title]'" :value="link.title">
                            <input type="hidden" :name="locale.code + '[options][' + columnKey + '][' + key + '][url]'" :value="link.url">
                            <input type="hidden" :name="locale.code + '[options][' + columnKey + '][' + key + '][sort_order]'" :value="link.sort_order">
                            <input type="hidden" :name="locale.code + '[options][' + columnKey + '][' + key + '][link_type]'" :value="link.link_type || 'external'">
                            <input type="hidden" :name="locale.code + '[options][' + columnKey + '][' + key + '][cms_page_slug]'" :value="link.cms_page_slug || ''">
                        </template>
                    </template>
                </template>
            </div>

            <x-admin::modal ref="addLinksModal">
                <x-slot:header>
                    <p class="text-lg font-bold text-gray-800 dark:text-white">
                        @lang('admin::app.settings.themes.edit.footer-link-form-title')
                    </p>
                </x-slot>

                <x-slot:content>
                    <div class="grid gap-4">
                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('admin::app.settings.themes.edit.column')
                            </x-admin::form.control-group.label>

                            <select v-model="form.column" class="custom-select flex min-h-[39px] w-full rounded-md border bg-white px-3 py-1.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                                <option value="column_1">1</option>
                                <option value="column_2">2</option>
                                <option value="column_3">3</option>
                            </select>
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('admin::app.settings.themes.edit.sort-order')
                            </x-admin::form.control-group.label>

                            <input type="number" min="0" v-model="form.sort_order" class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300" />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('admin::app.settings.themes.edit.title-ar')
                            </x-admin::form.control-group.label>

                            <input type="text" v-model="form.title_ar" class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300" />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('admin::app.settings.themes.edit.title-en')
                            </x-admin::form.control-group.label>

                            <input type="text" v-model="form.title_en" class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300" />
                        </x-admin::form.control-group>

                        <div class="grid gap-4 rounded-md border border-gray-200 p-3 dark:border-gray-800">
                            <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">@lang('admin::app.settings.themes.edit.link-ar')</p>

                            <select v-model="form.source_ar" class="custom-select flex min-h-[39px] w-full rounded-md border bg-white px-3 py-1.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                                <option value="external">@lang('admin::app.settings.themes.edit.external-link')</option>
                                <option value="cms">@lang('admin::app.settings.themes.edit.internal-page')</option>
                            </select>

                            <input
                                v-if="form.source_ar === 'external'"
                                type="text"
                                v-model="form.external_url_ar"
                                placeholder="@lang('admin::app.settings.themes.edit.external-link-ar-placeholder')"
                                class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                            />

                            <select
                                v-else
                                v-model="form.cms_slug_ar"
                                class="custom-select flex min-h-[39px] w-full rounded-md border bg-white px-3 py-1.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                            >
                                <option value="">@lang('admin::app.settings.themes.edit.select')</option>
                                <option
                                    v-for="page in cmsPagesByLocale[localeAr] || []"
                                    :key="'ar-' + page.slug"
                                    :value="page.slug"
                                >
                                    @{{ page.title }} (@{{ page.slug }})
                                </option>
                            </select>
                        </div>

                        <div class="grid gap-4 rounded-md border border-gray-200 p-3 dark:border-gray-800">
                            <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">@lang('admin::app.settings.themes.edit.link-en')</p>

                            <select v-model="form.source_en" class="custom-select flex min-h-[39px] w-full rounded-md border bg-white px-3 py-1.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                                <option value="external">@lang('admin::app.settings.themes.edit.external-link')</option>
                                <option value="cms">@lang('admin::app.settings.themes.edit.internal-page')</option>
                            </select>

                            <input
                                v-if="form.source_en === 'external'"
                                type="text"
                                v-model="form.external_url_en"
                                placeholder="@lang('admin::app.settings.themes.edit.external-link-en-placeholder')"
                                class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                            />

                            <select
                                v-else
                                v-model="form.cms_slug_en"
                                class="custom-select flex min-h-[39px] w-full rounded-md border bg-white px-3 py-1.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                            >
                                <option value="">@lang('admin::app.settings.themes.edit.select')</option>
                                <option
                                    v-for="page in cmsPagesByLocale[localeEn] || []"
                                    :key="'en-' + page.slug"
                                    :value="page.slug"
                                >
                                    @{{ page.title }} (@{{ page.slug }})
                                </option>
                            </select>
                        </div>
                    </div>
                </x-slot>

                <x-slot:footer>
                    <x-admin::button
                        button-type="button"
                        class="primary-button justify-center"
                        :title="trans('admin::app.settings.themes.edit.save-btn')"
                        @click="save"
                    />
                </x-slot>
            </x-admin::modal>
        </div>
    </script>

    <script
        type="application/json"
        id="v-footer-links-options-by-locale"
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
        id="v-footer-links-locales"
    >
        @json($channelLocales->map(fn ($locale) => ['code' => $locale->code, 'name' => $locale->name])->values())
    </script>

    <script
        type="application/json"
        id="v-footer-links-cms-pages-by-locale"
    >
        @json($cmsPagesByLocale)
    </script>

    <script type="module">
        app.component('v-footer-links', {
            template: '#v-footer-links-template',

            props: ['errors'],

            data() {
                const optionsByLocale = JSON.parse(document.getElementById('v-footer-links-options-by-locale')?.textContent ?? '{}');
                const locales = JSON.parse(document.getElementById('v-footer-links-locales')?.textContent ?? '[]');
                const cmsPagesByLocale = JSON.parse(document.getElementById('v-footer-links-cms-pages-by-locale')?.textContent ?? '{}');

                const localeCodes = locales.map((locale) => locale.code);

                const localeAr = localeCodes.find((code) => String(code).toLowerCase().startsWith('ar'))
                    ?? (localeCodes[0] ?? '{{ $currentLocale->code }}');

                const localeEn = localeCodes.find((code) => String(code).toLowerCase().startsWith('en'))
                    ?? (localeCodes.find((code) => code !== localeAr) ?? localeAr);

                return {
                    locales,
                    optionsByLocale,
                    cmsPagesByLocale,
                    localeAr,
                    localeEn,
                    form: {
                        key: null,
                        column: 'column_1',
                        sort_order: 0,
                        title_ar: '',
                        title_en: '',
                        source_ar: 'external',
                        source_en: 'external',
                        external_url_ar: '',
                        external_url_en: '',
                        cms_slug_ar: '',
                        cms_slug_en: '',
                    },
                };
            },

            created() {
                this.locales.forEach((locale) => this.ensureLocale(locale.code));
            },

            computed: {
                combinedLinks() {
                    const result = [];

                    const left = this.optionsByLocale[this.localeAr] ?? {};
                    const right = this.optionsByLocale[this.localeEn] ?? {};

                    ['column_1', 'column_2', 'column_3'].forEach((columnKey) => {
                        const leftItems = Array.isArray(left[columnKey]) ? left[columnKey] : [];
                        const rightItems = Array.isArray(right[columnKey]) ? right[columnKey] : [];

                        const max = Math.max(leftItems.length, rightItems.length);

                        for (let key = 0; key < max; key++) {
                            const arItem = leftItems[key] ?? {};
                            const enItem = rightItems[key] ?? {};

                            result.push({
                                column: columnKey,
                                key,
                                sort_order: arItem.sort_order ?? enItem.sort_order ?? '',
                                title_ar: arItem.title ?? '',
                                title_en: enItem.title ?? '',
                                url_ar: arItem.url ?? '',
                                url_en: enItem.url ?? '',
                                source_ar: this.inferSource(this.localeAr, arItem),
                                source_en: this.inferSource(this.localeEn, enItem),
                                cms_slug_ar: arItem.cms_page_slug ?? this.findCmsSlugByUrl(this.localeAr, arItem.url ?? ''),
                                cms_slug_en: enItem.cms_page_slug ?? this.findCmsSlugByUrl(this.localeEn, enItem.url ?? ''),
                            });
                        }
                    });

                    return result;
                },
            },

            methods: {
                ensureLocale(localeCode) {
                    if (! this.optionsByLocale[localeCode] || typeof this.optionsByLocale[localeCode] !== 'object') {
                        this.optionsByLocale[localeCode] = {};
                    }

                    const normalized = {
                        column_1: [],
                        column_2: [],
                        column_3: [],
                    };

                    ['column_1', 'column_2', 'column_3'].forEach((columnKey) => {
                        const items = Array.isArray(this.optionsByLocale[localeCode][columnKey])
                            ? this.optionsByLocale[localeCode][columnKey]
                            : [];

                        normalized[columnKey] = items
                            .filter((item) => item && typeof item === 'object')
                            .map((item) => ({
                                ...item,
                                column: columnKey,
                            }));
                    });

                    this.optionsByLocale[localeCode] = normalized;
                },

                findCmsUrl(localeCode, slug) {
                    const page = (this.cmsPagesByLocale[localeCode] || []).find((item) => item.slug === slug);

                    return page?.url || '';
                },

                findCmsSlugByUrl(localeCode, url) {
                    if (! url) {
                        return '';
                    }

                    const page = (this.cmsPagesByLocale[localeCode] || []).find((item) => item.url === url);

                    return page?.slug || '';
                },

                inferSource(localeCode, item) {
                    if (! item || typeof item !== 'object') {
                        return 'external';
                    }

                    if (item.link_type === 'cms' || item.cms_page_slug) {
                        return 'cms';
                    }

                    return this.findCmsSlugByUrl(localeCode, item.url || '') ? 'cms' : 'external';
                },

                openCreate() {
                    this.form = {
                        key: null,
                        column: 'column_1',
                        sort_order: 0,
                        title_ar: '',
                        title_en: '',
                        source_ar: 'external',
                        source_en: 'external',
                        external_url_ar: '',
                        external_url_en: '',
                        cms_slug_ar: '',
                        cms_slug_en: '',
                    };

                    this.$refs.addLinksModal.toggle();
                },

                openEdit(link) {
                    this.form = {
                        key: link.key,
                        column: link.column,
                        sort_order: link.sort_order || 0,
                        title_ar: link.title_ar || '',
                        title_en: link.title_en || '',
                        source_ar: link.source_ar || 'external',
                        source_en: link.source_en || 'external',
                        external_url_ar: link.source_ar === 'external' ? (link.url_ar || '') : '',
                        external_url_en: link.source_en === 'external' ? (link.url_en || '') : '',
                        cms_slug_ar: link.cms_slug_ar || '',
                        cms_slug_en: link.cms_slug_en || '',
                    };

                    this.$refs.addLinksModal.toggle();
                },

                buildLocaleItem(localeCode, title, source, externalUrl, cmsSlug, column, sortOrder) {
                    const url = source === 'cms'
                        ? this.findCmsUrl(localeCode, cmsSlug)
                        : (externalUrl || '');

                    return {
                        column,
                        title,
                        url,
                        sort_order: sortOrder,
                        link_type: source,
                        cms_page_slug: source === 'cms' ? (cmsSlug || '') : '',
                    };
                },

                save() {
                    this.ensureLocale(this.localeAr);
                    this.ensureLocale(this.localeEn);

                    const sortOrder = Number(this.form.sort_order) || 0;

                    const arItem = this.buildLocaleItem(
                        this.localeAr,
                        this.form.title_ar,
                        this.form.source_ar,
                        this.form.external_url_ar,
                        this.form.cms_slug_ar,
                        this.form.column,
                        sortOrder,
                    );

                    const enItem = this.buildLocaleItem(
                        this.localeEn,
                        this.form.title_en,
                        this.form.source_en,
                        this.form.external_url_en,
                        this.form.cms_slug_en,
                        this.form.column,
                        sortOrder,
                    );

                    const arColumn = this.optionsByLocale[this.localeAr][this.form.column];
                    const enColumn = this.optionsByLocale[this.localeEn][this.form.column];

                    if (this.form.key === null || this.form.key === undefined) {
                        arColumn.push(arItem);
                        enColumn.push(enItem);
                    } else {
                        arColumn[this.form.key] = arItem;
                        enColumn[this.form.key] = enItem;
                    }

                    this.$refs.addLinksModal.toggle();
                },

                remove(link) {
                    this.$emitter.emit('open-confirm-modal', {
                        agree: () => {
                            this.ensureLocale(this.localeAr);
                            this.ensureLocale(this.localeEn);

                            this.optionsByLocale[this.localeAr][link.column].splice(link.key, 1);
                            this.optionsByLocale[this.localeEn][link.column].splice(link.key, 1);
                        },
                    });
                },

                getCmsPage(localeCode, slug) {
                    return (this.cmsPagesByLocale[localeCode] || []).find((page) => page.slug === slug) || null;
                },

                findSiblingCmsPage(localeCode, pageId) {
                    if (! pageId) {
                        return null;
                    }

                    return (this.cmsPagesByLocale[localeCode] || []).find((page) => Number(page.page_id) === Number(pageId)) || null;
                },

                applyCmsSelection(sourceLocale) {
                    if (sourceLocale === 'ar') {
                        if (this.form.source_ar !== 'cms') {
                            return;
                        }

                        const selected = this.getCmsPage(this.localeAr, this.form.cms_slug_ar);

                        if (! selected) {
                            return;
                        }

                        this.form.title_ar = selected.title || this.form.title_ar;

                        const sibling = this.findSiblingCmsPage(this.localeEn, selected.page_id);

                        if (sibling) {
                            this.form.source_en = 'cms';
                            this.form.cms_slug_en = sibling.slug;
                            this.form.external_url_en = '';
                            this.form.title_en = sibling.title || this.form.title_en;
                        }

                        this.form.external_url_ar = '';

                        return;
                    }

                    if (this.form.source_en !== 'cms') {
                        return;
                    }

                    const selected = this.getCmsPage(this.localeEn, this.form.cms_slug_en);

                    if (! selected) {
                        return;
                    }

                    this.form.title_en = selected.title || this.form.title_en;

                    const sibling = this.findSiblingCmsPage(this.localeAr, selected.page_id);

                    if (sibling) {
                        this.form.source_ar = 'cms';
                        this.form.cms_slug_ar = sibling.slug;
                        this.form.external_url_ar = '';
                        this.form.title_ar = sibling.title || this.form.title_ar;
                    }

                    this.form.external_url_en = '';
                },
            },

            watch: {
                'form.source_ar'(value) {
                    if (value === 'external') {
                        this.form.cms_slug_ar = '';
                    }
                },

                'form.source_en'(value) {
                    if (value === 'external') {
                        this.form.cms_slug_en = '';
                    }
                },

                'form.cms_slug_ar'() {
                    this.applyCmsSelection('ar');
                },

                'form.cms_slug_en'() {
                    this.applyCmsSelection('en');
                },
            },
        });
    </script>
@endPushOnce
