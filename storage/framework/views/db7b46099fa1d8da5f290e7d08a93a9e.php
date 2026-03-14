<?php
    $effectiveData = $data;

    $items = collect($effectiveData['items'] ?? [])->filter(fn ($item) => ! empty($item['text']))->values();

    if (
        $items->isEmpty()
        && isset($customization)
    ) {
        $fallbackLocale = core()->getDefaultLocaleCodeFromDefaultChannel();

        $fallbackData = $customization->translate($fallbackLocale)?->options
            ?? $customization->translations->first()?->options
            ?? [];

        $effectiveData = is_array($fallbackData) ? $fallbackData : [];

        $items = collect($effectiveData['items'] ?? [])->filter(fn ($item) => ! empty($item['text']))->values();
    }

    $backgroundColor = $effectiveData['background_color'] ?? '#111827';

    $rawDirection = $effectiveData['direction'] ?? 'left';

    $direction = in_array($rawDirection, ['left', 'right'])
        ? $rawDirection
        : 'left';

    $speed = (int) ($effectiveData['speed'] ?? 30);

    if ($speed < 5 || $speed > 120) {
        $speed = 30;
    }

    $animationName = $direction === 'right'
        ? 'announcementTickerMoveRight'
        : 'announcementTickerMoveLeft';

?>

<?php if($items->isNotEmpty()): ?>
    <div
        class="py-2 text-white"
        data-announcement-bg="<?php echo e($backgroundColor); ?>"
    >
        <div class="container px-4">
            <div class="flex items-center gap-4 overflow-hidden">
                <?php if(! empty($effectiveData['title'])): ?>
                    <span class="hidden whitespace-nowrap text-xs font-semibold uppercase tracking-wide text-amber-300 md:inline">
                        <?php echo e($effectiveData['title']); ?>

                    </span>
                <?php endif; ?>

                <div class="announcement-ticker-viewport min-w-0 flex-1 overflow-hidden">
                    <div
                        class="announcement-ticker-track flex w-max items-center whitespace-nowrap"
                        data-speed="<?php echo e($speed); ?>"
                        data-direction="<?php echo e($direction); ?>"
                        data-animation-name="<?php echo e($animationName); ?>"
                    >
                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="announcement-ticker-item announcement-ticker-seed inline-flex items-center">
                                <?php if(! empty($item['link'])): ?>
                                    <a
                                        href="<?php echo e($item['link']); ?>"
                                        class="text-sm text-white/95 transition hover:text-amber-300"
                                    >
                                        <?php echo e($item['text']); ?>

                                    </a>
                                <?php else: ?>
                                    <span class="text-sm text-white/95"><?php echo e($item['text']); ?></span>
                                <?php endif; ?>

                                <span class="announcement-ticker-separator" aria-hidden="true">
                                    <span>🔔</span>
                                    <span>•</span>
                                </span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (! $__env->hasRenderedOnce('dbdbeb40-35a8-4744-9f46-b566d70c31d8')): $__env->markAsRenderedOnce('dbdbeb40-35a8-4744-9f46-b566d70c31d8'); ?>
        <?php $__env->startPush('styles'); ?>
            <style>
                .announcement-ticker-track {
                    animation-timing-function: linear;
                    animation-iteration-count: infinite;
                    width: max-content;
                    will-change: transform;
                    gap: 2.25rem;
                }

                .announcement-ticker-viewport {
                    -webkit-mask-image: linear-gradient(to right, transparent 0, black 5%, black 95%, transparent 100%);
                    mask-image: linear-gradient(to right, transparent 0, black 5%, black 95%, transparent 100%);
                }

                .announcement-ticker-item {
                    flex-shrink: 0;
                }

                .announcement-ticker-separator {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.5rem;
                    margin-inline-start: 0.75rem;
                    color: rgb(255 255 255 / 0.7);
                }

                @keyframes announcementTickerMoveLeft {
                    0% {
                        transform: translate3d(0, 0, 0);
                    }

                    100% {
                        transform: translate3d(calc(-1 * var(--ticker-shift, 50%)), 0, 0);
                    }
                }

                @keyframes announcementTickerMoveRight {
                    0% {
                        transform: translate3d(calc(-1 * var(--ticker-shift, 50%)), 0, 0);
                    }

                    100% {
                        transform: translate3d(0, 0, 0);
                    }
                }
            </style>
        <?php $__env->stopPush(); ?>
    <?php endif; ?>

    <?php if (! $__env->hasRenderedOnce('ed745c6c-dc92-47f6-8344-769a22f96dab')): $__env->markAsRenderedOnce('ed745c6c-dc92-47f6-8344-769a22f96dab'); ?>
        <?php $__env->startPush('scripts'); ?>
            <script>
                (() => {
                    const setupTicker = (track) => {
                        const viewport = track.parentElement;

                        const wrapper = track.closest('[data-announcement-bg]');

                        if (wrapper?.dataset.announcementBg) {
                            wrapper.style.backgroundColor = wrapper.dataset.announcementBg;
                        }

                        if (! viewport) {
                            return;
                        }

                        track.querySelectorAll('.announcement-ticker-clone').forEach((node) => node.remove());

                        const seedItems = Array.from(track.querySelectorAll('.announcement-ticker-seed'));

                        if (! seedItems.length) {
                            return;
                        }

                        const cloneSeedSet = () => {
                            seedItems.forEach((item) => {
                                const clone = item.cloneNode(true);

                                clone.classList.remove('announcement-ticker-seed');
                                clone.classList.add('announcement-ticker-clone');

                                track.appendChild(clone);
                            });
                        };

                        let rounds = 0;

                        while (track.scrollWidth < (viewport.clientWidth * 2.5) && rounds < 24) {
                            cloneSeedSet();
                            rounds++;
                        }

                        cloneSeedSet();

                        const firstSeed = seedItems[0];

                        const firstClone = track.querySelector('.announcement-ticker-clone');

                        const measuredShift = firstSeed && firstClone
                            ? Math.abs(firstClone.getBoundingClientRect().left - firstSeed.getBoundingClientRect().left)
                            : 0;

                        const seedWidth = seedItems.reduce((total, item) => total + item.getBoundingClientRect().width, 0);

                        const trackGap = parseFloat(window.getComputedStyle(track).columnGap || '0') || 0;

                        const seedBlockWidth = seedWidth + (Math.max(seedItems.length - 1, 0) * trackGap);

                        const fallbackShift = Math.max((track.scrollWidth / 2), viewport.clientWidth, 1);

                        const shift = Number.isFinite(measuredShift) && measuredShift > 1
                            ? measuredShift
                            : (Number.isFinite(seedBlockWidth) && seedBlockWidth > 1 ? seedBlockWidth : fallbackShift);

                        track.style.setProperty('--ticker-shift', `${shift}px`);

                        const direction = track.dataset.animationName
                            || (track.dataset.direction === 'right' ? 'announcementTickerMoveRight' : 'announcementTickerMoveLeft');

                        const speed = Number(track.dataset.speed) > 0
                            ? Number(track.dataset.speed)
                            : 30;

                        track.style.animationName = 'none';

                        // Force reflow before re-attaching animation.
                        void track.offsetWidth;

                        track.style.animationName = direction;
                        track.style.animationDuration = `${speed}s`;
                        track.style.animationTimingFunction = 'linear';
                        track.style.animationIterationCount = 'infinite';
                        track.style.animationPlayState = 'running';
                    };

                    const run = () => {
                        document.querySelectorAll('.announcement-ticker-track').forEach(setupTicker);
                    };

                    if (document.readyState === 'loading') {
                        document.addEventListener('DOMContentLoaded', run, { once: true });
                    } else {
                        run();
                    }

                    let resizeTimer;

                    window.addEventListener('resize', () => {
                        clearTimeout(resizeTimer);

                        resizeTimer = setTimeout(run, 150);
                    });
                })();
            </script>
        <?php $__env->stopPush(); ?>
    <?php endif; ?>
<?php endif; ?>
<?php /**PATH G:\SwiftEx\swiftshop\alashabshop\resources\views/shop/home/customizations/announcement-ticker.blade.php ENDPATH**/ ?>