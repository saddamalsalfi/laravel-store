<v-categories-carousel
    src="{{ $src }}"
    title="{{ $title }}"
    navigation-link="{{ $navigationLink ?? '' }}"
>
    <x-shop::shimmer.categories.carousel
        :count="8"
        :navigation-link="$navigationLink ?? false"
    />
</v-categories-carousel>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-categories-carousel-template"
    >
        <div
            class="container mt-14 max-lg:px-8 max-md:mt-7 max-md:!px-0 max-sm:mt-5"
            v-if="! isLoading && categories?.length"
        >
            <div class="relative">
                <!-- Categories Grid - wraps all categories side by side -->
                <div
                    ref="swiperContainer"
                    class="scrollbar-hide flex flex-wrap justify-center gap-6 max-lg:gap-4 max-sm:gap-3 px-4"
                >
                    <div
                        class="flex flex-col items-center gap-3 max-md:gap-2 max-sm:gap-1.5"
                        style="width: 100px;"
                        v-for="category in categories"
                    >
                        <a
                            :href="category.url || category.slug"
                            class="block rounded-full overflow-hidden bg-zinc-100 flex-shrink-0"
                            style="width: 90px; height: 90px;"
                            :aria-label="category.name"
                        >
                            <x-shop::media.images.lazy
                                ::src="category.logo?.small_image_url || fallback"
                                ::srcset="`
                                    ${(category.logo?.small_image_url || fallback)} 60w,
                                    ${(category.logo?.medium_image_url || fallback)} 110w,
                                    ${(category.logo?.large_image_url || fallback)} 300w
                                `"
                                sizes="90px"
                                width="90"
                                height="90"
                                class="h-full w-full object-cover rounded-full"
                                ::alt="category.name"
                            />
                        </a>

                        <a
                            :href="category.url || category.slug"
                            class="text-center"
                        >
                            <p
                                class="text-sm text-black font-medium leading-tight max-sm:text-xs"
                                style="max-width: 100px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"
                                v-text="category.name"
                            >
                            </p>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Carousel Shimmer -->
        <template v-if="isLoading">
            <x-shop::shimmer.categories.carousel
                :count="8"
                :navigation-link="$navigationLink ?? false"
            />
        </template>
    </script>

    <script type="module">
        app.component('v-categories-carousel', {
            template: '#v-categories-carousel-template',

            props: [
                'src',
                'title',
                'navigationLink',
            ],

            data() {
                return {
                    isLoading: true,

                    categories: [],

                    fallback: "{{ store_asset('images/small-product-placeholder.webp') }}"
                };
            },

            mounted() {
                this.getCategories();
            },

            methods: {
                getCategories() {
                    this.$axios.get(this.src)
                        .then(response => {
                            this.isLoading = false;

                            this.categories = response.data.data;
                        }).catch(error => {
                            console.log(error);
                        });
                },
            },
        });
    </script>
@endPushOnce
