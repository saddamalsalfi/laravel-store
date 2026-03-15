<v-time-picker <?php echo e($attributes); ?>>
    <?php echo e($slot); ?>

</v-time-picker>

<?php if (! $__env->hasRenderedOnce('05059455-aa97-4dc0-8c76-2a38a31334b8')): $__env->markAsRenderedOnce('05059455-aa97-4dc0-8c76-2a38a31334b8');
$__env->startPush('scripts'); ?>
    <script type="text/x-template" id="v-time-picker-template">
        <span class="w-full relative inline-block">
            <slot></slot>

            <i class="icon-clock text-[24px] text-gray-400 absolute ltr:right-[8px] rtl:left-[8px] top-[50%] -translate-y-[50%]"></i>
        </span>
    </script>

    <script type="module">
        app.component('v-time-picker', {
            template: '#v-time-picker-template',

            data () {
                return {
                    timepicker: null
                };
            },

            mounted () {
                let options = this.setOptions();

                this.activate(options);
            },

            methods: {
                setOptions () {
                    let self = this;

                    return {
                        dateFormat: 'H:i',
                        altFormat: 'H:i',
                        noCalendar: true,
                        altInput: true,
                        enableTime: true,
                        time_24hr: true,

                        onChange: function(selectedDates, timeStr, instance) {
                            self.$emit("onChange", timeStr);
                        }
                    };
                },

                activate (options) {
                    let element = this.$el.getElementsByTagName("input")[0];

                    this.timepicker = new Flatpickr(element, options);
                },
            }
        });
    </script>
<?php $__env->stopPush(); endif; ?>
<?php /**PATH G:\SwiftEx\swiftshop\alashabshop\resources\views\admin\components\flat-picker\time.blade.php ENDPATH**/ ?>