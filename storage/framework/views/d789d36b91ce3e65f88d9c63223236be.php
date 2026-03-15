<v-tinymce <?php echo e($attributes); ?>></v-tinymce>

<?php if (! $__env->hasRenderedOnce('8be6d1eb-777a-4e37-8156-f6b8c243d1f0')): $__env->markAsRenderedOnce('8be6d1eb-777a-4e37-8156-f6b8c243d1f0');
$__env->startPush('scripts'); ?>
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.6.2/tinymce.min.js"
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    ></script>

    <script
        type="text/x-template"
        id="v-tinymce-template"
    >
    </script>

    <script type="module">
        app.component('v-tinymce', {
            template: '#v-tinymce-template',
                
            props: ['selector', 'field'],

            mounted() {
                this.init();

                this.$emitter.on('change-theme', (theme) => {
                    tinymce.activeEditor.destroy();

                    this.init();
                });
            },

            methods: {
                init() {
                    tinymce.init({
                        selector: this.selector,
                        relative_urls: false,
                        menubar: false,
                        remove_script_host: false,
                        document_base_url: '<?php echo e(asset('/')); ?>',
                        plugins: 'wordcount save fullscreen code table lists link',
                        toolbar1: 'formatselect | bold italic strikethrough forecolor backcolor alignleft aligncenter alignright alignjustify | link hr | numlist bullist outdent indent | removeformat | code | table',
                        directionality: "<?php echo e(core()->getCurrentLocale()->direction); ?>",

                        setup: editor => {
                            editor.on('keyup', () => this.field.onInput(editor.getContent()));
                        },
                    });
                },
            },
        })
    </script>
<?php $__env->stopPush(); endif; ?><?php /**PATH G:\SwiftEx\swiftshop\alashabshop\resources\views\shop\components\tinymce\index.blade.php ENDPATH**/ ?>