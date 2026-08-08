<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" href="<?php echo e(asset('favicon.png')); ?>">

    <title><?php echo e($title ?? 'ByteHub Registration'); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>

<body class="bg-[#eef0f3]">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- LEFT SIDE -->

        <div
            class="
                w-full
                lg:w-[400px]
                bg-[#4D6E88]
                flex
                flex-col
                justify-center
                items-center
                px-6
                py-8
                text-center
            ">

            <img src="<?php echo e(asset('Images/Logos/white_logo.png')); ?>" alt="ByteHub Logo" class="w-40 md:w-52">

            <p class="text-white text-xs md:text-sm leading-5 mt-6 max-w-[320px]">
                A centralized system for the
                <strong>CS-BYTE</strong> organization at
                <strong>Bulacan State University – Meneses Campus</strong>,
                enabling seamless management and collaboration.
            </p>

        </div>

        <!-- RIGHT SIDE -->

        <div
            class="
                flex-1
                bg-white
                rounded-t-[30px]
                lg:rounded-t-none
                lg:rounded-l-[30px]
                px-6
                md:px-10
                lg:px-12
                py-8
                flex
                flex-col
            ">

            <div class="max-w-[900px] mx-auto w-full">

                <h1 class="text-[24px] md:text-[28px] font-bold text-[#1f1f1f]">
                    <?php echo $__env->yieldContent('page-title', 'Register new account'); ?>
                </h1>

                <p class="text-sm md:text-[15px] text-gray-400 mt-2 leading-6">
                    <?php echo $__env->yieldContent('page-subtitle', 'Join ByteHub and start connecting, creating, and collaborating in one place.'); ?>
                </p>

                <?php echo $__env->yieldContent('progress'); ?>

                <div class="mt-8 md:mt-12">
                    <?php echo $__env->yieldContent('content'); ?>
                </div>

            </div>

        </div>

    </div>

    <!-- ERROR ALERT -->

    <?php if($errors->any()): ?>

        <div id="errorAlert" class="fixed top-4 right-4 left-4 lg:left-auto lg:right-6 z-50">

            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div
                    class="flex items-center bg-[#EF665B] text-white rounded-lg shadow-lg px-4 py-3 w-full lg:min-w-[350px] mb-3">

                    <div class="mr-3">

                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24">

                            <path fill="white"
                                d="M13 13H11V7H13ZM13 17H11V15H13ZM12 2C6.48 2 2 6.48 2 12S6.48 22 12 22 22 17.52 22 12 17.52 2 12 2Z" />

                        </svg>

                    </div>

                    <div class="flex-1 text-sm">
                        <?php echo e($error); ?>

                    </div>

                    <button type="button" onclick="this.parentElement.remove()" class="ml-4">

                        ✕

                    </button>

                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    <?php endif; ?>

</body>

</html>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/registration.blade.php ENDPATH**/ ?>