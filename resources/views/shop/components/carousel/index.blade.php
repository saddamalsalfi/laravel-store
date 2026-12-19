@props(['options'])

<v-carousel :images="{{ json_encode($options['images'] ?? []) }}">
    <div class="overflow-hidden">
        <div class="shimmer aspect-[2.743/1] max-h-screen w-screen"></div>
    </div>
</v-carousel>

@pushOnce('scripts')
<style>
    /* Modern Carousel Styles */
    .carousel-modern-container {
        border-radius: 1.5rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }

    .modern-arrow {
        background: rgba(255, 255, 255, 0.2) !important;
        backdrop-filter: blur(8px);
        border-radius: 9999px;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        opacity: 0;
        transform: scale(0.9);
        color: #1e293b !important;
        font-size: 24px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.4);
        cursor: pointer;
    }

    .group:hover .modern-arrow {
        opacity: 1;
        transform: scale(1);
    }

    .modern-arrow:hover {
        background: rgba(255, 255, 255, 0.5) !important;
        backdrop-filter: blur(12px);
        transform: scale(1.05);
    }

    .modern-arrow.disabled {
        opacity: 0.3;
        cursor: not-allowed;
        backdrop-filter: blur(4px);
    }

    .modern-pagination {
        display: flex;
        gap: 0.5rem;
        background: rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(8px);
        padding: 0.5rem 1rem;
        border-radius: 2rem;
    }

    .modern-dot {
        width: 2rem;
        height: 0.25rem;
        border-radius: 9999px;
        background-color: rgba(255, 255, 255, 0.5);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .modern-dot.active {
        background-color: white;
        width: 3rem;
        box-shadow: 0 0 8px rgba(255, 255, 255, 0.8);
    }

    .slide-transition {
        transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    /* تحسين الصورة نفسها */
    .modern-image {
        transition: transform 0.3s ease;
    }
</style>

<script type="text/x-template" id="v-carousel-template">
    <div class="relative m-auto flex w-full overflow-hidden group carousel-modern-container">
        <!-- Slider -->
        <div
            class="inline-flex translate-x-0 cursor-pointer transition-transform duration-700 ease-out will-change-transform"
            ref="sliderContainer"
        >
            <div
                class="max-h-screen w-screen bg-cover bg-no-repeat"
                v-for="(image, index) in images"
                :key="index"
                @click="visitLink(image)"
                ref="slide"
            >
                <x-shop::media.images.lazy
                    class="aspect-[2.743/1] max-h-full w-full max-w-full select-none transition-transform duration-300 ease-in-out will-change-transform"
                    ::lazy="index === 0 ? false : true"
                    ::src="image.image"
                    ::srcset="image.image + ' 1920w, ' + image.image.replace('storage', 'cache/large') + ' 1280w,' + image.image.replace('storage', 'cache/medium') + ' 1024w, ' + image.image.replace('storage', 'cache/small') + ' 525w'"
                    ::sizes="
                        '(max-width: 525px) 525px, ' +
                        '(max-width: 1024px) 1024px, ' +
                        '(max-width: 1600px) 1280px, ' +
                        '1920px'
                    "
                    ::alt="image?.title || 'Carousel Image ' + (index + 1)"
                    tabindex="0"
                    ::fetchpriority="index === 0 ? 'high' : 'low'"
                    ::decoding="index === 0 ? 'sync' : 'async'"
                />
            </div>
        </div>

        <!-- Navigation - Modern Design -->
        <div class="absolute inset-0 flex items-center justify-between px-4 opacity-0 transition-opacity duration-300 group-hover:opacity-100 pointer-events-none">
            <span
                class="icon-arrow-left modern-arrow pointer-events-auto flex items-center justify-center"
                :class="{ 'disabled': direction == 'ltr' && currentIndex == 0 }"
                role="button"
                aria-label="@lang('shop::components.carousel.previous')"
                tabindex="0"
                v-if="images?.length >= 2"
                @click="navigate('prev')"
            ></span>

            <span
                class="icon-arrow-right modern-arrow pointer-events-auto flex items-center justify-center"
                :class="{ 'disabled': direction == 'rtl' && currentIndex == 0 }"
                role="button"
                aria-label="@lang('shop::components.carousel.next')"
                tabindex="0"
                v-if="images?.length >= 2"
                @click="navigate('next')"
            ></span>
        </div>

        <!-- Pagination - Modern Design -->
        <div class="absolute bottom-5 left-0 flex w-full justify-center max-md:bottom-3.5 max-sm:bottom-2.5">
            <div class="modern-pagination">
                <div
                    v-for="(image, index) in images"
                    :key="index"
                    class="modern-dot"
                    :class="{ 'active': index === Math.abs(currentIndex) }"
                    role="button"
                    tabindex="0"
                    :aria-label="'Go to slide ' + (index + 1)"
                    @click="navigateByPagination(index)"
                    @keydown.enter="navigateByPagination(index)"
                    @keydown.space.prevent="navigateByPagination(index)"
                ></div>
            </div>
        </div>
    </div>
</script>

<script type="module">
    app.component("v-carousel", {
        template: '#v-carousel-template',

        props: ['images'],

        data() {
            return {
                isDragging: false,
                startPos: 0,
                currentTranslate: 0,
                prevTranslate: 0,
                animationID: 0,
                currentIndex: 0,
                slider: '',
                slides: [],
                autoPlayInterval: null,
                direction: 'ltr',
                startFrom: 1,
            };
        },

        mounted() {
            this.slider = this.$refs.sliderContainer;

            if (
                this.$refs.slide
                && typeof this.$refs.slide[Symbol.iterator] === 'function'
            ) {
                this.slides = Array.from(this.$refs.slide);
            }

            // Use requestIdleCallback for non-critical initialization
            if ('requestIdleCallback' in window) {
                requestIdleCallback(() => {
                    this.init();
                    setTimeout(() => {
                        this.play();
                    }, 4000);
                });
            } else {
                setTimeout(() => {
                    this.init();
                    setTimeout(() => {
                        this.play();
                    }, 4000);
                });
            }
        },

        beforeUnmount() {
            this.cleanup();
        },

        methods: {
            init() {
                this.direction = document.dir;

                if (this.direction == 'rtl') {
                    this.startFrom = -1;
                }

                this.slides.forEach((slide, index) => {
                    slide.querySelector('img')?.addEventListener('dragstart', (e) => e.preventDefault());

                    slide.addEventListener('mousedown', this.handleDragStart);

                    slide.addEventListener('touchstart', this.handleDragStart, { passive: true });

                    slide.addEventListener('mouseup', this.handleDragEnd);

                    slide.addEventListener('mouseleave', this.handleDragEnd);

                    slide.addEventListener('touchend', this.handleDragEnd, { passive: true });

                    slide.addEventListener('mousemove', this.handleDrag);

                    slide.addEventListener('touchmove', this.handleDrag, { passive: true });
                });

                window.addEventListener('resize', this.setPositionByIndex);
            },

            handleDragStart(event) {
                this.startPos = event.type === 'mousedown' ? event.clientX : event.touches[0].clientX;

                this.isDragging = true;

                this.animationID = requestAnimationFrame(this.animation);
            },

            handleDrag(event) {
                if (!this.isDragging) {
                    return;
                }

                const currentPosition = event.type === 'mousemove' ? event.clientX : event.touches[0].clientX;

                this.currentTranslate = this.prevTranslate + currentPosition - this.startPos;
            },

            handleDragEnd(event) {
                clearInterval(this.autoPlayInterval);

                cancelAnimationFrame(this.animationID);

                this.isDragging = false;

                const movedBy = this.currentTranslate - this.prevTranslate;

                if (this.direction == 'ltr') {
                    if (
                        movedBy < -100
                        && this.currentIndex < this.slides.length - 1
                    ) {
                        this.currentIndex += 1;
                    }

                    if (
                        movedBy > 100
                        && this.currentIndex > 0
                    ) {
                        this.currentIndex -= 1;
                    }
                } else {
                    if (
                        movedBy > 100
                        && this.currentIndex < this.slides.length - 1
                    ) {
                        if (Math.abs(this.currentIndex) != this.slides.length - 1) {
                            this.currentIndex -= 1;
                        }
                    }

                    if (
                        movedBy < -100
                        && this.currentIndex < 0
                    ) {
                        this.currentIndex += 1;
                    }
                }

                this.setPositionByIndex();

                this.play();
            },

            animation() {
                this.setSliderPosition();

                if (this.isDragging) {
                    requestAnimationFrame(this.animation);
                }
            },

            setPositionByIndex() {
                this.currentTranslate = this.currentIndex * -window.innerWidth;

                this.prevTranslate = this.currentTranslate;

                this.setSliderPosition();
            },

            setSliderPosition() {
                if (this.slider) {
                    this.slider.style.transform = `translateX(${this.currentTranslate}px)`;
                }
            },

            visitLink(image) {
                if (image.link) {
                    window.location.href = image.link;
                }
            },

            navigate(type) {
                clearInterval(this.autoPlayInterval);

                if (this.direction === 'rtl') {
                    type === 'next' ? this.prev() : this.next();
                } else {
                    type === 'next' ? this.next() : this.prev();
                }

                this.setPositionByIndex();

                this.play();
            },

            next() {
                this.currentIndex = (this.currentIndex + this.startFrom) % this.images.length;
            },

            prev() {
                this.currentIndex = this.direction == 'ltr'
                    ? this.currentIndex > 0 ? this.currentIndex - 1 : 0
                    : this.currentIndex < 0 ? this.currentIndex + 1 : 0;
            },

            navigateByPagination(index) {
                this.direction == 'rtl' ? index = -index : '';

                clearInterval(this.autoPlayInterval);

                this.currentIndex = index;

                this.setPositionByIndex();

                this.play();
            },

            play() {
                clearInterval(this.autoPlayInterval);

                this.autoPlayInterval = setInterval(() => {
                    this.currentIndex = (this.currentIndex + this.startFrom) % this.images.length;

                    this.setPositionByIndex();
                }, 5000);
            },

            cleanup() {
                // Clear intervals and animation frames
                clearInterval(this.autoPlayInterval);
                cancelAnimationFrame(this.animationID);

                // Remove event listeners
                if (this.slides) {
                    this.slides.forEach(slide => {
                        slide.removeEventListener('mousedown', this.handleDragStart);
                        slide.removeEventListener('touchstart', this.handleDragStart);
                        slide.removeEventListener('mouseup', this.handleDragEnd);
                        slide.removeEventListener('mouseleave', this.handleDragEnd);
                        slide.removeEventListener('touchend', this.handleDragEnd);
                        slide.removeEventListener('mousemove', this.handleDrag);
                        slide.removeEventListener('touchmove', this.handleDrag);
                    });
                }

                window.removeEventListener('resize', this.setPositionByIndex);
            },
        },
    });
</script>
@endpushOnce