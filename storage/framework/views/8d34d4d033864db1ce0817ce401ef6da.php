<v-flash-group ref='flashes'></v-flash-group>

<?php if (! $__env->hasRenderedOnce('b848012e-ae1a-4087-ba1a-d878a758dab1')): $__env->markAsRenderedOnce('b848012e-ae1a-4087-ba1a-d878a758dab1');
$__env->startPush('scripts'); ?>
    <?php
        $flashes = [];

        foreach (['success', 'warning', 'error', 'info'] as $type) {
            if (session()->has($type)) {
                $flashes[] = [
                    'type' => $type,
                    'message' => session($type)
                ];
            }
        }

        $isResponseCacheMiddlwareActive = false;

        $currentRoute = request()->route();

        if ($currentRoute) {
            $middlewares = $currentRoute->gatherMiddleware();

            $isResponseCacheMiddlwareActive = in_array('cache.response', $middlewares);
        }

        $initialFlashesPayload = (
            config('responsecache.enabled')
            && $isResponseCacheMiddlwareActive
        )
            ? '<alashab-response-cache-session-flashes>'
            : $flashes;
    ?>

    <script
        type="text/x-template"
        id="v-flash-group-template"
    >
        <transition-group
            tag='div'
            name="flash-group"
            enter-from-class="ltr:translate-x-full rtl:-translate-x-full"
            enter-active-class="transform transition duration-200 ease-in-out"
            enter-to-class="ltr:translate-x-0 rtl:-translate-x-0"
            leave-from-class="ltr:translate-x-0 rtl:-translate-x-0"
            leave-active-class="transform transition duration-200 ease-in-out"
            leave-to-class="ltr:translate-x-full rtl:-translate-x-full"
            class='fixed top-5 z-[1001] grid justify-items-end gap-2.5 max-sm:hidden ltr:right-5 rtl:left-5'
        >
            <?php if (isset($component)) { $__componentOriginal1dfdfd11830daf01eb02e80c390cb7c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1dfdfd11830daf01eb02e80c390cb7c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'shop::components.flash-group.item','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop::flash-group.item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1dfdfd11830daf01eb02e80c390cb7c1)): ?>
<?php $attributes = $__attributesOriginal1dfdfd11830daf01eb02e80c390cb7c1; ?>
<?php unset($__attributesOriginal1dfdfd11830daf01eb02e80c390cb7c1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1dfdfd11830daf01eb02e80c390cb7c1)): ?>
<?php $component = $__componentOriginal1dfdfd11830daf01eb02e80c390cb7c1; ?>
<?php unset($__componentOriginal1dfdfd11830daf01eb02e80c390cb7c1); ?>
<?php endif; ?>
        </transition-group>

        <transition-group
            tag='div'
            name="flash-group"
            enter-from-class="ltr:translate-y-full rtl:-translate-y-full"
            enter-active-class="transform transition duration-200 ease-in-out"
            enter-to-class="ltr:translate-y-0 rtl:-translate-y-0"
            leave-from-class="ltr:translate-y-0 rtl:-translate-y-0"
            leave-active-class="transform transition duration-200 ease-in-out"
            leave-to-class="ltr:translate-y-full rtl:-translate-y-full"
            class='fixed bottom-10 left-1/2 z-[1001] grid -translate-x-1/2 -translate-y-1/2 transform justify-items-center gap-2.5 sm:hidden'
        >
            <?php if (isset($component)) { $__componentOriginal1dfdfd11830daf01eb02e80c390cb7c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1dfdfd11830daf01eb02e80c390cb7c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'shop::components.flash-group.item','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop::flash-group.item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1dfdfd11830daf01eb02e80c390cb7c1)): ?>
<?php $attributes = $__attributesOriginal1dfdfd11830daf01eb02e80c390cb7c1; ?>
<?php unset($__attributesOriginal1dfdfd11830daf01eb02e80c390cb7c1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1dfdfd11830daf01eb02e80c390cb7c1)): ?>
<?php $component = $__componentOriginal1dfdfd11830daf01eb02e80c390cb7c1; ?>
<?php unset($__componentOriginal1dfdfd11830daf01eb02e80c390cb7c1); ?>
<?php endif; ?>
        </transition-group>
    </script>

    <script
        type="application/json"
        id="v-initial-flashes"
    ><?php echo json_encode($initialFlashesPayload, 15, 512) ?></script>

    <script type="module">
        app.component('v-flash-group', {
            template: '#v-flash-group-template',

            data() {
                return {
                    uid: 0,

                    initialFlashes: JSON.parse(document.getElementById('v-initial-flashes')?.textContent ?? '[]'),

                    flashes: []
                }
            },

            created() {
                this.loadInitialFlashes();

                this.registerGlobalEvents();
            },

            methods: {
                loadInitialFlashes() {
                    let flashes = this.initialFlashes;

                    if (typeof(flashes) === 'string') {
                        return;
                    }
                    
                    flashes.forEach(flash => {
                        flash.uid = this.uid++;

                        this.flashes.push(flash);
                    });
                },

                add(flash) {
                    flash.uid = this.uid++;

                    this.flashes.push(flash);
                },

                remove(flash) {
                    let index = this.flashes.indexOf(flash);

                    this.flashes.splice(index, 1);
                },

                registerGlobalEvents() {
                    this.$emitter.on('add-flash', this.add);
                },
            }
        });
    </script>
<?php $__env->stopPush(); endif; ?>
<?php /**PATH G:\SwiftEx\swiftshop\alashabshop\resources\views\shop\components\flash-group\index.blade.php ENDPATH**/ ?>