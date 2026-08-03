<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Membership Renewal Pending</title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

</head>

<body class="bg-[#eef0f3] min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8 text-center">

        <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-yellow-100 flex items-center justify-center">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-yellow-600" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">

                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4m0 4h.01M21 12A9 9 0 1112 3a9 9 0 019 9z" />

            </svg>

        </div>

        <h1 class="text-2xl font-bold text-[#123f5e]">

            Renewal Submitted

        </h1>

        <p class="mt-4 text-gray-600">

            Your membership renewal request has been submitted successfully.

        </p>

        <p class="mt-2 text-sm text-gray-500">

            Please wait while an officer reviews and approves your payment.
            Your account will automatically become active again once your
            renewal has been approved.

        </p>

        <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-8">

            <?php echo csrf_field(); ?>

            <button type="submit" class="w-full bg-[#123f5e] hover:bg-[#0f3550] text-white py-3 rounded-lg">

                Logout

            </button>

        </form>

    </div>

</body>

</html>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/renew/pending.blade.php ENDPATH**/ ?>