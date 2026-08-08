<div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

    <!-- HEADER -->
    <div class="flex items-center justify-between border-b border-gray-200 px-4 py-4 sm:px-6 sm:py-5">

        <div class="min-w-0">

            <h2 class="text-lg font-bold text-gray-900 sm:text-xl">
                Personal Information
            </h2>

            <p class="mt-1 text-xs text-gray-500 sm:text-sm">
                Basic information associated with your membership.
            </p>

        </div>

    </div>


    <!-- CONTENT -->
    <div class="p-4 sm:p-6">

        <div class="flex flex-col gap-6 lg:flex-row lg:gap-8">

            <!-- PROFILE -->
            <div class="flex w-full shrink-0 flex-col items-center lg:w-52">

                <?php

                    $first = $profile->first_name ?? '';

                    $last = $profile->last_name ?? '';

                    $initials = strtoupper(substr($first, 0, 1) . substr($last, 0, 1));

                ?>

                <div class="flex justify-center">

                    <div
                        class="flex h-28 w-28 min-h-[112px] min-w-[112px] max-h-[112px] max-w-[112px] items-center justify-center rounded-full bg-[#123f5e] sm:h-36 sm:w-36 sm:min-h-[144px] sm:min-w-[144px] sm:max-h-[144px] sm:max-w-[144px]">

                        <span class="text-4xl font-bold text-white sm:text-5xl">

                            <?php echo e($initials); ?>


                        </span>

                    </div>

                </div>

                <h3 class="mt-3 max-w-full break-all text-center text-sm font-bold text-gray-900 sm:mt-4 sm:text-base">

                    <?php echo e('@' . $user->username); ?>


                </h3>

                <p class="text-xs text-gray-500">

                    <?php echo e(ucfirst($user->role)); ?>


                </p>

            </div>


            <!-- DETAILS -->
            <div class="min-w-0 flex-1">

                <div class="grid grid-cols-1 gap-x-8 gap-y-5 sm:grid-cols-2 sm:gap-y-6 lg:gap-x-12">

                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Full Name
                        </p>

                        <p class="mt-1 break-words font-semibold text-gray-900">
                            <?php echo e($profile->fullName()); ?>

                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Username
                        </p>

                        <p class="mt-1 break-words font-semibold text-gray-900">
                            <?php echo e($user->username); ?>

                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            School Email
                        </p>

                        <p class="mt-1 break-all font-semibold text-gray-900">
                            <?php echo e($user->email); ?>

                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Contact Number
                        </p>

                        <p class="mt-1 break-words font-semibold text-gray-900">
                            <?php echo e($profile->mobile_number); ?>

                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Course
                        </p>

                        <p class="mt-1 break-words font-semibold text-gray-900">
                            <?php echo e($profile->course); ?>

                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Year Level
                        </p>

                        <p class="mt-1 break-words font-semibold text-gray-900">
                            <?php echo e($profile->year_level); ?>

                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Address
                        </p>

                        <p
                            class="mt-1 break-words font-semibold <?php echo e(empty($profile->address) ? 'text-gray-500 italic' : 'text-gray-900'); ?>">
                            <?php echo e($profile->address ?: 'Edit in Profile Settings'); ?>

                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Date of Birth
                        </p>

                        <p
                            class="mt-1 break-words font-semibold <?php echo e(empty($profile->date_of_birth) ? 'text-gray-500 italic' : 'text-gray-900'); ?>">
                            <?php echo e($profile->date_of_birth
                                ? \Carbon\Carbon::parse($profile->date_of_birth)->format('F d, Y')
                                : 'Edit in Profile Settings'); ?>

                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Gender
                        </p>

                        <p
                            class="mt-1 break-words font-semibold <?php echo e(empty($profile->gender) ? 'text-gray-500 italic' : 'text-gray-900'); ?>">
                            <?php echo e($profile->gender ?: 'Edit in Profile Settings'); ?>

                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Member Since
                        </p>

                        <p class="mt-1 break-words font-semibold text-gray-900">
                            <?php echo e($user->created_at->format('F d, Y')); ?>

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/profile/partials/personal-information.blade.php ENDPATH**/ ?>