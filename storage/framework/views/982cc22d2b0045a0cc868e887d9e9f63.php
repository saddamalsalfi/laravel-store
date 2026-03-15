<!DOCTYPE html>

<html
    lang="<?php echo e(app()->getLocale()); ?>"
    dir="<?php echo e(core()->getCurrentLocale()->direction); ?>"
>

<head>
    <title><?php echo e($title ?? ''); ?></title>

    <meta charset="UTF-8">

    <meta
        http-equiv="X-UA-Compatible"
        content="IE=edge"
    >
    <meta
        http-equiv="content-language"
        content="<?php echo e(app()->getLocale()); ?>"
    >

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >
    <meta
        name="base-url"
        content="<?php echo e(url()->to('/')); ?>"
    >
    <meta 
        name="generator" 
        content="Alashab Shop"
    >

    <?php echo $__env->yieldPushContent('meta'); ?>

    <?php echo themes()->setAlashabVite(['src/Resources/assets/css/app.css', 'src/Resources/assets/js/app.js'])->toHtml(); ?>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    />

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&display=swap"
        rel="stylesheet"
    />

    <?php if($favicon = core()->getConfigData('general.design.admin_logo.favicon')): ?>
        <link
            type="image/x-icon"
            href="<?php echo e(Storage::url($favicon)); ?>"
            rel="shortcut icon"
            sizes="16x16"
        />
    <?php else: ?>
        <link
            type="image/x-icon"
            href="<?php echo e(alashab_asset('images/favicon.ico')); ?>"
            rel="shortcut icon"
            sizes="16x16"
        />
    <?php endif; ?>

    <?php echo $__env->yieldPushContent('styles'); ?>

    <?php ($adminCustomCss = core()->getConfigData('general.content.custom_scripts.custom_css')); ?>

    <?php if(! empty($adminCustomCss)): ?>
        <script
            type="application/json"
            id="admin-anon-custom-css-content"
        ><?php echo json_encode($adminCustomCss, 15, 512) ?></script>

        <script>
            (function () {
                const css = JSON.parse(document.getElementById('admin-anon-custom-css-content')?.textContent ?? '""');

                if (! css) {
                    return;
                }

                const style = document.createElement('style');
                style.setAttribute('id', 'admin-anon-custom-css');
                style.textContent = css;
                document.head.appendChild(style);
            })();
        </script>
    <?php endif; ?>

    <?php echo view_render_event('alashab.admin.layout.head'); ?>

</head>

<body>
    <?php echo view_render_event('alashab.admin.layout.body.before'); ?>


    <!-- Built With Alashab Shop -->
    <div id="app">
        <!-- Flash Message Blade Component -->
        <?php if (isset($component)) { $__componentOriginal701f473bf36886c6d0b4697249a816f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal701f473bf36886c6d0b4697249a816f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'admin::components.flash-group.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin::flash-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal701f473bf36886c6d0b4697249a816f6)): ?>
<?php $attributes = $__attributesOriginal701f473bf36886c6d0b4697249a816f6; ?>
<?php unset($__attributesOriginal701f473bf36886c6d0b4697249a816f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal701f473bf36886c6d0b4697249a816f6)): ?>
<?php $component = $__componentOriginal701f473bf36886c6d0b4697249a816f6; ?>
<?php unset($__componentOriginal701f473bf36886c6d0b4697249a816f6); ?>
<?php endif; ?>

        <?php echo view_render_event('alashab.admin.layout.content.before'); ?>


        <!-- Page Content Blade Component -->
        <?php echo e($slot); ?>


        <?php echo view_render_event('alashab.admin.layout.content.after'); ?>

    </div>

    <?php echo view_render_event('alashab.admin.layout.body.after'); ?>


    <?php echo $__env->yieldPushContent('scripts'); ?>

    <?php echo view_render_event('alashab.admin.layout.vue-app-mount.before'); ?>


    <script>
        /**
         * Load event, the purpose of using the event is to mount the application
         * after all of our `Vue` components which is present in blade file have
         * been registered in the app. No matter what `app.mount()` should be
         * called in the last.
         */
        window.addEventListener("load", function(event) {
            app.mount("#app");
        });
    </script>

    <?php echo view_render_event('alashab.admin.layout.vue-app-mount.after'); ?>


    <?php ($adminCustomJavascript = core()->getConfigData('general.content.custom_scripts.custom_javascript')); ?>

    <?php if(! empty($adminCustomJavascript)): ?>
        <script
            type="application/json"
            id="admin-anon-custom-js-content"
        ><?php echo json_encode($adminCustomJavascript, 15, 512) ?></script>

        <script>
            (function () {
                const js = JSON.parse(document.getElementById('admin-anon-custom-js-content')?.textContent ?? '""');

                if (! js) {
                    return;
                }

                const script = document.createElement('script');
                script.type = 'text/javascript';
                script.text = js;
                document.body.appendChild(script);
            })();
        </script>
    <?php endif; ?>
</body>

</html>
<?php /**PATH G:\SwiftEx\swiftshop\alashabshop\resources\views\admin\components\layouts\anonymous.blade.php ENDPATH**/ ?>