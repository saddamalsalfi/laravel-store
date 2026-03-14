<!-- For large screens greater than 1180px. -->
<div class="sticky top-24 flex h-max gap-5 rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm max-1180:hidden">
    <!-- Product Image and Videos Slider -->
    <div class="flex h-[610px] min-w-[104px] max-w-[104px] flex-wrap place-content-start justify-center gap-2.5 overflow-y-auto overflow-x-hidden rounded-xl border border-zinc-100 bg-zinc-50 p-2">
        <!-- Arrow Up -->
        <span
            class="icon-arrow-up cursor-pointer text-xl text-zinc-600 hover:text-zinc-900"
            role="button"
            aria-label="<?php echo app('translator')->get('shop::app.components.products.carousel.previous'); ?>"
            tabindex="0"
            @click="swipeDown"
            v-if="lengthOfMedia"
        >
        </span>

        <!-- Swiper Container -->
        <div
            ref="swiperContainer"
            class="flex flex-col max-h-[540px] gap-2 [&>*]:flex-[0] overflow-auto scroll-smooth scrollbar-hide"
        >
            <template v-for="(media, index) in [...media.images, ...media.videos]">
                <video
                    v-if="media.type == 'videos'"
                    :class="`transparent max-h-[88px] min-w-[88px] cursor-pointer rounded-lg border bg-white ${isActiveMedia(index) ? 'pointer-events-none border-navyBlue ring-2 ring-navyBlue/20' : 'border-zinc-200 hover:border-zinc-300'}`"
                    @click="change(media, index)"
                    alt="<?php echo e($product->name); ?>"
                    tabindex="0"
                >
                    <source
                        :src="media.video_url"
                        type="video/mp4"
                    />
                </video>

                <img
                    v-else
                    :class="`transparent max-h-[88px] min-w-[88px] cursor-pointer rounded-lg border bg-white ${isActiveMedia(index) ? 'pointer-events-none border-navyBlue ring-2 ring-navyBlue/20' : 'border-zinc-200 hover:border-zinc-300'}`"
                    :src="media.small_image_url"
                    alt="<?php echo e($product->name); ?>"
                    width="100"
                    height="100"
                    tabindex="0"
                    @click="change(media, index)"
                />
            </template>
        </div>

        <!-- Arrow Down -->
        <span
            class="icon-arrow-down cursor-pointer text-xl text-zinc-600 hover:text-zinc-900"
            v-if= "lengthOfMedia"
            role="button"
            aria-label="<?php echo app('translator')->get('shop::app.components.products.carousel.previous'); ?>"
            tabindex="0"
            @click="swipeTop"
        >
        </span>
    </div>

    <!-- Product Base Image and Video with Shimmer-->
    <div
        class="max-h-[610px] max-w-[560px] rounded-xl border border-zinc-100 bg-zinc-50 p-2"
        v-show="isMediaLoading"
    >
        <div class="shimmer min-h-[590px] min-w-[540px] rounded-xl bg-zinc-200"></div>
    </div>

    <div
        class="max-h-[610px] max-w-[560px] rounded-xl border border-zinc-100 bg-zinc-50 p-2"
        v-show="! isMediaLoading"
    >
        <img
            class="min-w-[450px] cursor-pointer rounded-xl bg-white object-contain"
            :src="baseFile.path"
            v-if="baseFile.type == 'image'"
            alt="<?php echo e($product->name); ?>"
            width="560"
            height="610"
            tabindex="0"
            @click="isImageZooming = !isImageZooming"
            @load="onMediaLoad()"
            fetchpriority="high"
        />

        <div
            class="min-w-[450px] cursor-pointer rounded-xl"
            tabindex="0"
            v-if="baseFile.type == 'video'"
        >
            <video
                controls
                width="475"
                alt="<?php echo e($product->name); ?>"
                @click="isImageZooming = !isImageZooming"
                @loadeddata="onMediaLoad()"
                :key="baseFile.path"
            >
                <source
                    :src="baseFile.path"
                    type="video/mp4"
                />
            </video>
        </div>
    </div>
</div>
<?php /**PATH G:\SwiftEx\swiftshop\alashabshop\resources\views/shop/products/view/gallery/desktop.blade.php ENDPATH**/ ?>