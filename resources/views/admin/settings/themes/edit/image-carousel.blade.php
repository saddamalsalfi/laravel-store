<v-image-carousel :errors="errors">
    <x-admin::shimmer.settings.themes.image-carousel />
</v-image-carousel>

<!-- Image Carousel Vue Component -->
@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-image-carousel-template"
    >
        <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <div class="flex items-center justify-between gap-x-2.5">
                    <div class="flex flex-col gap-1">
                        <p class="text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.settings.themes.edit.slider')
                        </p>
                        
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-300">
                            @lang('admin::app.settings.themes.edit.slider-description')
                        </p>
                    </div>

                    <!-- Add Slider Button -->
                    <div
                        class="secondary-button"
                        @click="$refs.addSliderModal.toggle()"
                    >
                        @lang('admin::app.settings.themes.edit.slider-add-btn')
                    </div>
                </div>

                <div class="mb-4 mt-4 flex flex-wrap items-center gap-2">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-300">
                        يتم إضافة صورة واحدة مشتركة، مع عنوان ورابط لكل لغة في نفس النموذج.
                    </p>
                </div>

                <template v-for="(deletedSlider, index) in deletedSliders">
                    <input
                        type="hidden"
                        :name="defaultLocale + '[deleted_sliders]['+ index +'][image]'"
                        :value="deletedSlider.image"
                    />
                </template>

                <div
                    class="grid pt-4"
                    v-if="sliders.length"
                    v-for="(slider, index) in sliders"
                >
                    <!-- Hidden Input -->
                    <input
                        type="file"
                        class="hidden"
                        :name="defaultLocale + '[options]['+ index +'][image]'"
                        :ref="'imageInput_' + index"
                    />
                
                    <!-- Details -->
                    <div 
                        class="flex cursor-pointer justify-between gap-2.5 py-5"
                        :class="{
                            'border-b border-slate-300 dark:border-gray-800': index < sliders.length - 1
                        }"
                    >
                        <div class="flex gap-2.5">
                            <div class="grid place-content-start gap-1.5">
                                <p
                                    class="text-gray-600 dark:text-gray-300"
                                    v-for="locale in locales"
                                >
                                    <span class="font-semibold">@{{ locale.name }} (@{{ locale.code }})</span>

                                    — @lang('admin::app.settings.themes.edit.image-title'):

                                    <span class="text-gray-600 transition-all dark:text-gray-300">
                                        @{{ slider.titles?.[locale.code] || '—' }}
                                    </span>

                                    — @lang('admin::app.settings.themes.edit.link'):

                                    <span class="text-gray-600 transition-all dark:text-gray-300">
                                        @{{ slider.links?.[locale.code] || '—' }}
                                    </span>
                                </p>

                                <p class="text-gray-600 dark:text-gray-300">
                                    @lang('admin::app.settings.themes.edit.image'): 

                                    <span class="text-gray-600 transition-all dark:text-gray-300">
                                        <a
                                            :href="getSliderUrl(slider)"
                                            :ref="'image_' + index"
                                            target="_blank"
                                            class="text-blue-600 transition-all hover:underline ltr:ml-2 rtl:mr-2"
                                        >
                                            <span :ref="'imageName_' + index">
                                                @{{ slider.image }}
                                            </span>
                                        </a>
                                    </span>
                                </p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="grid place-content-start gap-1 text-right">
                            <p 
                                class="cursor-pointer text-red-600 transition-all hover:underline"
                                @click="remove(index)"
                            > 
                                @lang('admin::app.settings.themes.edit.delete')
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Empty Page -->
                <div
                    class="grid justify-center justify-items-center gap-3.5 px-2.5 py-10"
                    v-else
                >
                    <img
                        class="h-[120px] w-[120px] p-2 dark:mix-blend-exclusion dark:invert"
                        src="{{ alashab_asset('images/empty-placeholders/default.svg') }}"
                        alt="@lang('admin::app.settings.themes.edit.slider')"
                    >

                    <div class="flex flex-col items-center gap-1.5">
                        <p class="text-base font-semibold text-gray-400">
                            @lang('admin::app.settings.themes.edit.slider-add-btn')
                        </p>
                        
                        <p class="text-gray-400">
                            @lang('admin::app.settings.themes.edit.slider-description')
                        </p>
                    </div>
                </div>

                <template v-for="locale in locales">
                    <template v-for="(slider, index) in sliders">
                        <input type="hidden" :name="locale.code + '[options][' + index + '][title]'" :value="slider.titles?.[locale.code] || ''">
                        <input type="hidden" :name="locale.code + '[options][' + index + '][link]'" :value="slider.links?.[locale.code] || ''">

                        <input
                            v-if="! slider.file"
                            type="hidden"
                            :name="locale.code + '[options][' + index + '][image]'"
                            :value="slider.image"
                        >
                    </template>
                </template>
            </div>

            <x-admin::form
                v-slot="{ meta, errors, handleSubmit }"
                as="div"
            >
                <form 
                    @submit="handleSubmit($event, saveSliderImage)"
                    enctype="multipart/form-data"
                    ref="createSliderForm"
                >
                    <x-admin::modal ref="addSliderModal">
                        <!-- Modal Header -->
                        <x-slot:header>
                            <p class="text-lg font-bold text-gray-800 dark:text-white">
                                @lang('admin::app.settings.themes.edit.update-slider')
                            </p>
                        </x-slot>

                        <!-- Modal Content -->
                        <x-slot:content>
                            <div
                                v-for="locale in locales"
                                class="rounded-lg border border-gray-200 p-3 dark:border-gray-800"
                            >
                                <p class="mb-3 text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    @{{ locale.name }} (@{{ locale.code }})
                                </p>

                                <x-admin::form.control-group>
                                    <x-admin::form.control-group.label class="required">
                                        @lang('admin::app.settings.themes.edit.image-title')
                                    </x-admin::form.control-group.label>

                                    <x-admin::form.control-group.control
                                        type="text"
                                        ::name="`title_${locale.code}`"
                                        rules="required"
                                        :placeholder="trans('admin::app.settings.themes.edit.image-title')"
                                        :label="trans('admin::app.settings.themes.edit.image-title')"
                                    />
                                </x-admin::form.control-group>

                                <x-admin::form.control-group class="!mb-0">
                                    <x-admin::form.control-group.label>
                                        @lang('admin::app.settings.themes.edit.link')
                                    </x-admin::form.control-group.label>

                                    <x-admin::form.control-group.control
                                        type="text"
                                        ::name="`link_${locale.code}`"
                                        :placeholder="trans('admin::app.settings.themes.edit.link')"
                                    />
                                </x-admin::form.control-group>
                            </div>

                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.settings.themes.edit.slider-image')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="image"
                                    name="slider_image"
                                    rules="required"
                                    :is-multiple="false"
                                />

                                <x-admin::form.control-group.error control-name="slider_image" />
                            </x-admin::form.control-group>

                            <p class="text-xs text-gray-600 dark:text-gray-300">
                                @lang('admin::app.settings.themes.edit.image-size')
                            </p>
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
        id="v-image-carousel-options-by-locale"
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
        id="v-image-carousel-locales"
    >
        @json($currentChannel->locales->sortBy('name')->map(fn ($locale) => ['code' => $locale->code, 'name' => $locale->name])->values())
    </script>

    <script type="module">
        app.component('v-image-carousel', {
            template: '#v-image-carousel-template',

            props: ['errors'],

            data() {
                const optionsSource = document.getElementById('v-image-carousel-options-by-locale')?.textContent ?? '{}';

                const localesSource = document.getElementById('v-image-carousel-locales')?.textContent ?? '[]';

                const slidersByLocale = JSON.parse(optionsSource);

                const locales = JSON.parse(localesSource);

                const activeLocale = locales.find((locale) => locale.code === '{{ $currentLocale->code }}')?.code
                    ?? locales[0]?.code
                    ?? '{{ $currentLocale->code }}';

                return {
                    locales,

                    slidersByLocale,

                    defaultLocale: '{{ $currentChannel->default_locale?->code ?? $currentLocale->code }}',

                    activeLocale,

                    sliders: [],

                    deletedSliders: [],
                };
            },
            
            created() {
                this.locales.forEach((locale) => this.ensureLocale(locale.code));

                this.sliders = this.normalizeSliders(this.slidersByLocale, this.locales);
            },

            methods: {
                ensureLocale(localeCode) {
                    if (! this.slidersByLocale[localeCode]) {
                        this.slidersByLocale[localeCode] = {};
                    }

                    const localeOptions = this.slidersByLocale[localeCode];

                    if (! Array.isArray(localeOptions.images)) {
                        localeOptions.images = [];
                    }
                },

                normalizeSliders(slidersByLocale, locales) {
                    const sliderMap = new Map();

                    locales.forEach((locale) => {
                        const images = slidersByLocale?.[locale.code]?.images || [];

                        images.forEach((imageItem, index) => {
                            const key = imageItem?.image || `__${locale.code}_${index}`;

                            if (! sliderMap.has(key)) {
                                sliderMap.set(key, {
                                    image: imageItem?.image || '',
                                    titles: {},
                                    links: {},
                                    file: null,
                                });
                            }

                            const slider = sliderMap.get(key);

                            slider.titles[locale.code] = imageItem?.title || '';
                            slider.links[locale.code] = imageItem?.link || '';
                        });
                    });

                    return Array.from(sliderMap.values());
                },

                getSliderUrl(slider) {
                    if (! slider?.image) {
                        return '#';
                    }

                    if (slider.image.startsWith('blob:') || slider.image.startsWith('http')) {
                        return slider.image;
                    }

                    return `{{ config('app.url') }}/${slider.image}`;
                },

                saveSliderImage(params, { resetForm ,setErrors }) {
                    let formData = new FormData(this.$refs.createSliderForm);

                    try {
                        const sliderImage = formData.get("slider_image[]");

                        if (! sliderImage) {
                            throw new Error("{{ trans('admin::app.settings.themes.edit.slider-required') }}");
                        }

                        const slider = {
                            image: '',
                            titles: {},
                            links: {},
                            file: sliderImage,
                        };

                        this.locales.forEach((locale) => {
                            slider.titles[locale.code] = formData.get(`title_${locale.code}`) || '';
                            slider.links[locale.code] = formData.get(`link_${locale.code}`) || '';
                        });

                        this.sliders.push(slider);

                        if (sliderImage instanceof File) {
                            this.setFile(sliderImage, this.sliders.length - 1);
                        }

                        resetForm();

                        this.$refs.addSliderModal.toggle();
                    } catch (error) {
                        setErrors({'slider_image': [error.message]});
                    }
                },

                setFile(file, index) {
                    let dataTransfer = new DataTransfer();

                    dataTransfer.items.add(file);

                    setTimeout(() => {
                        const objectUrl = URL.createObjectURL(file);

                        this.sliders[index].image = objectUrl;

                        this.$refs['imageName_' + index][0].innerHTML = file.name;

                        this.$refs['imageInput_' + index][0].files = dataTransfer.files;
                    }, 0);
                },

                remove(index) {
                    this.$emitter.emit('open-confirm-modal', {
                        agree: () => {
                            const slider = this.sliders[index];

                            if (
                                slider?.image
                                && typeof slider.image === 'string'
                                && slider.image.startsWith('storage/')
                            ) {
                                this.deletedSliders.push({ image: slider.image });
                            }

                            this.sliders.splice(index, 1);
                        }
                    });
                },
            },
        });
    </script>
@endPushOnce    