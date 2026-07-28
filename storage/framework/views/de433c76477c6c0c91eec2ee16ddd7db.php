<div class="bg-white rounded-2xl border border-gray-200 shadow-sm flex-1">

    <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">

        <div>

            <h2 class="text-xl font-bold text-gray-900">

                Personal Information

            </h2>

            <p class="text-sm text-gray-500 mt-1">

                Basic information associated with your membership.

            </p>

        </div>

    </div>

    <div class="p-6">

        <div class="flex gap-8">

            <!-- PROFILE -->

            <div class="w-52 shrink-0 flex flex-col items-center">

                <?php

                    $first = $profile->first_name ?? '';

                    $last = $profile->last_name ?? '';

                    $initials = strtoupper(substr($first, 0, 1) . substr($last, 0, 1));

                ?>

                <div class="flex justify-center">

                    <div
                        class="w-36 h-36 min-w-[144px] min-h-[144px] max-w-[144px] max-h-[144px] rounded-full bg-[#123f5e] flex items-center justify-center">

                        <span class="text-white text-5xl font-bold">

                            <?php echo e($initials); ?>


                        </span>

                    </div>

                </div>

                <h3 class="mt-4 text-base font-bold text-center text-gray-900">

                    <?php echo e('@' . $user->username); ?>


                </h3>

                <p class="text-xs text-gray-500">

                    <?php echo e(ucfirst($user->role)); ?>


                </p>

            </div>

            <!-- DETAILS -->

            <div class="flex-1">

                <div class="grid grid-cols-2 gap-x-12 gap-y-6">

                    <div>

                        <p class="text-xs text-gray-500">

                            Full Name

                        </p>

                        <p class="mt-1 font-semibold">

                            <?php echo e($profile->fullName()); ?>


                        </p>

                    </div>

                    <div>

                        <p class="text-xs text-gray-500">

                            Username

                        </p>

                        <p class="mt-1 font-semibold">

                            <?php echo e($user->username); ?>


                        </p>

                    </div>

                    <div>

                        <p class="text-xs text-gray-500">

                            School Email

                        </p>

                        <p class="mt-1 font-semibold break-all">

                            <?php echo e($user->email); ?>


                        </p>

                    </div>

                    <div>

                        <p class="text-xs text-gray-500">

                            Contact Number

                        </p>

                        <p class="mt-1 font-semibold">

                            <?php echo e($profile->mobile_number); ?>


                        </p>

                    </div>

                    <div>

                        <p class="text-xs text-gray-500">

                            Course

                        </p>

                        <p class="mt-1 font-semibold">

                            <?php echo e($profile->course); ?>


                        </p>

                    </div>

                    <div>

                        <p class="text-xs text-gray-500">

                            Year Level

                        </p>

                        <p class="mt-1 font-semibold">

                            <?php echo e($profile->year_level); ?>


                        </p>

                    </div>

                    <div>

                        <p class="text-xs text-gray-500">

                            Address

                        </p>

                        <p
                            class="mt-1 font-semibold <?php echo e(empty($profile->address) ? 'text-gray-500 italic' : 'text-gray-900'); ?>">

                            <?php echo e($profile->address ?: 'Edit in Profile Settings'); ?>


                        </p>

                    </div>

                    <div>

                        <p class="text-xs text-gray-500">

                            Date of Birth

                        </p>

                        <p
                            class="mt-1 font-semibold <?php echo e(empty($profile->date_of_birth) ? 'text-gray-500 italic' : 'text-gray-900'); ?>">

                            <?php echo e($profile->date_of_birth
                                ? \Carbon\Carbon::parse($profile->date_of_birth)->format('F d, Y')
                                : 'Edit in Profile Settings'); ?>


                        </p>

                    </div>

                    <div>

                        <p class="text-xs text-gray-500">

                            Gender

                        </p>

                        <p
                            class="mt-1 font-semibold <?php echo e(empty($profile->gender) ? 'text-gray-500 italic' : 'text-gray-900'); ?>">

                            <?php echo e($profile->gender ?: 'Edit in Profile Settings'); ?>


                        </p>

                    </div>

                    <div>

                        <p class="text-xs text-gray-500">

                            Member Since

                        </p>

                        <p class="mt-1 font-semibold">

                            <?php echo e($user->created_at->format('F d, Y')); ?>


                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/profile/partials/personal-information.blade.php ENDPATH**/ ?>