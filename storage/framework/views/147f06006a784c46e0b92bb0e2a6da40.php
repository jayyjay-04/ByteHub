<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

<link rel="icon" type="image/png" href="<?php echo e(asset('favicon.png')); ?>">

<title>
    <?php echo $__env->yieldContent('title', 'ByteHub'); ?>
</title>

<?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

<!-- HEADER -->
<?php echo $__env->make('layouts.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<!-- Mobile Overlay -->
<div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/40 lg:hidden">
</div>

<!-- BODY -->
<div class="flex w-full min-w-0 overflow-x-hidden">

    <!-- SIDEBAR -->
    <?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- PAGE CONTENT -->
    <main id="mainContent"
        class="min-w-0 flex-1 max-w-full overflow-x-hidden p-3 sm:p-4 lg:p-6 transition-transform duration-300">

        <!-- SUCCESS ALERT -->
        <?php if(session('success')): ?>
            <div id="successAlert"
                class="mb-5 w-full min-w-0 overflow-hidden rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 break-words">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <!-- ERROR ALERT -->
        <?php if(session('error')): ?>
            <div id="errorAlert"
                class="mb-5 w-full min-w-0 overflow-hidden rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 break-words">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <!-- VALIDATION ALERT -->
        <?php if($errors->any()): ?>
            <div id="validationAlert"
                class="mb-5 w-full min-w-0 overflow-hidden rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

                <ul class="list-disc space-y-1 pl-5 break-words">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="break-words">
                            <?php echo e($error); ?>

                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>

            </div>
        <?php endif; ?>

        <!-- PAGE CONTENT -->
        <div class="w-full min-w-0 max-w-full">
            <?php echo $__env->yieldContent('content'); ?>
        </div>

    </main>

</div>

<script>
    setTimeout(() => {
        document.getElementById('successAlert')?.remove();
        document.getElementById('errorAlert')?.remove();
        document.getElementById('validationAlert')?.remove();
    }, 3000);
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/member.blade.php ENDPATH**/ ?>