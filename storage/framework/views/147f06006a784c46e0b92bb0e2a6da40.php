<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <link rel="icon" type="image/png" href="<?php echo e(asset('favicon.png')); ?>">

    <title>
        <?php echo $__env->yieldContent('title', 'ByteHub'); ?>
    </title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

</head>

<body class="bg-[#eef0f3] overflow-x-hidden min-h-screen">

    <!-- HEADER -->
    <?php echo $__env->make('layouts.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Mobile Overlay -->
    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/40 lg:hidden">
    </div>

    <!-- BODY -->
    <div class="flex overflow-x-hidden">

        <!-- SIDEBAR -->
        <?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- PAGE CONTENT -->
        <main id="mainContent" class="flex-1 min-w-0 p-3 sm:p-4 lg:p-6
    transition-transform duration-300">

            <?php if(session('success')): ?>
                <div id="successAlert"
                    class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">

                    <?php echo e(session('success')); ?>


                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div id="errorAlert"
                    class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

                    <?php echo e(session('error')); ?>


                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>

                <div id="validationAlert"
                    class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

                    <ul class="list-disc pl-5">

                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </ul>

                </div>

            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>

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

</body>

</html>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/member.blade.php ENDPATH**/ ?>