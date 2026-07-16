<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['step']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['step']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="mt-8 mb-10">

    <div class="relative">

        <div class="absolute top-1/2 left-0 w-full h-[1px] bg-[#9ab2c4] -translate-y-1/2"></div>

        <div class="flex justify-between relative">

            <?php for($i = 1; $i <= 4; $i++): ?>
                <div
                    class="w-[15px] h-[15px] rounded-full border border-[#163f5c]
                    <?php echo e($i == $step ? 'bg-[#163f5c]' : 'bg-white'); ?>">
                </div>
            <?php endfor; ?>

        </div>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/components/progress-bar.blade.php ENDPATH**/ ?>