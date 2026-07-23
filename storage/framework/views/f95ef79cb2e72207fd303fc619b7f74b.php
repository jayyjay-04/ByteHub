

<?php $__env->startSection('content'); ?>
    <div class="h-[calc(100vh-64px)] overflow-hidden bg-[#eef1f6] p-4 lg:p-5 flex flex-col">
        
        <div class="shrink-0">
            <h1 class="text- font-bold text-gray-900 leading-none">My Profile</h1>
            <div class="flex items-center gap-2 text- text-gray-500 mt-1.5 mb-4">
                <a href="<?php echo e(route('dashboard')); ?>" class="hover:underline">Home</a>
                <span>></span>
                <span class="text-[#123f5e] font-medium">My Profile</span>
            </div>
        </div>

        <div class="flex-1 grid grid-cols-1 xl:grid-cols-12 gap-4 overflow-hidden">
            
            <div class="xl:col-span-8 flex flex-col gap-4 overflow-hidden">
                
                <div class="bg-white rounded- border border-gray-200 p-6">
                    <div class="flex items-center gap-2.5 mb-6">
                        <div class="w-6 h-6 rounded-full bg-[#123f5e] flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 10a3 3 0 100-6 3 3 0 000 6zM2 17a8 8 0 0116 0v1H2v-1z" />
                            </svg>
                        </div>
                        <h2 class="font-semibold text-">Personal Information</h2>
                    </div>

                    <div class="flex gap-10">
                        
                        <div class="shrink-0 flex flex-col items-center w-">
                            <div
                                class="w- h- min-w- min-h- rounded-full bg-[#14344f] text-white text- font-bold flex items-center justify-center leading-none">
                                <?php
                                    $first = $profile->first_name ?? 'R';
                                    $last = $profile->last_name ?? 'L';
                                    $initials = strtoupper(substr($first, 0, 1) . substr($last, 0, 1));
                                ?>
                                <?php echo e($initials); ?>

                            </div>
                            <p class="mt-6 text- font-black uppercase text-center leading-">USER<br>NAME</p>
                        </div>

                        
                        <div class="flex-1 flex gap-6">
                            <div class="shrink-0 space-y- text- min-w-">
                                <div class="flex items-center gap-2.5"><span
                                        class="w-5 h-5 rounded-full bg-[#eef6ff] flex items-center justify-center text-">👤</span>
                                    Full Name</div>
                                <div class="flex items-center gap-2.5"><span
                                        class="w-5 h-5 rounded-full bg-[#eef6ff] flex items-center justify-center text-">👤</span>
                                    Username</div>
                                <div class="flex items-center gap-2.5"><span
                                        class="w-5 h-5 rounded-full bg-[#eef6ff] flex items-center justify-center text-">✉</span>
                                    School Email</div>
                                <div class="flex items-center gap-2.5"><span
                                        class="w-5 h-5 rounded-full bg-[#eef6ff] flex items-center justify-center text-">🎓</span>
                                    Course & Year</div>
                                <div class="flex items-center gap-2.5"><span
                                        class="w-5 h-5 rounded-full bg-[#eef6ff] flex items-center justify-center text-">📞</span>
                                    Contact Number</div>
                                <div class="flex items-center gap-2.5"><span
                                        class="w-5 h-5 rounded-full bg-[#eef6ff] flex items-center justify-center text-">📍</span>
                                    Address</div>
                                <div class="flex items-center gap-2.5"><span
                                        class="w-5 h-5 rounded-full bg-[#eef6ff] flex items-center justify-center text-">🕒</span>
                                    Member Since</div>
                                <div class="flex items-center gap-2.5"><span
                                        class="w-5 h-5 rounded-full bg-[#eef6ff] flex items-center justify-center text-">🛡</span>
                                    Status</div>
                            </div>

                            <div class="w-px bg-gray-300"></div>

                            <div class="flex-1 space-y- text-">
                                <div class="font-medium truncate"><?php echo e($profile->fullName() ?? 'Reymundo G. Lopez Jr.'); ?></div>
                                <div class="truncate"><?php echo e($user->username); ?></div>
                                <div class="truncate"><?php echo e($user->email); ?></div>
                                <div class="truncate"><?php echo e($profile->course); ?> - <?php echo e($profile->year_level); ?></div>
                                <div><?php echo e($profile->mobile_number); ?></div>
                                <div class="truncate"><?php echo e($profile->address ?? 'Sa May, Calumpit, Bulacan'); ?></div>
                                <div><?php echo e($user->created_at->format('F d, Y')); ?></div>
                                <div>
                                    <span
                                        class="bg-[#dcfce7] text-[#15803d] border border-[#bbf7d0] px-4 py-1 rounded-full text- font-extrabold tracking-wide">
                                        ACTIVE MEMBER
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="bg-white rounded- border border-gray-200 p-4 xl:p-5 shrink-0">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-5 h-5 rounded-full bg-[#123f5e] flex items-center justify-center text-white text-">📞
                        </div>
                        <h2 class="font-semibold text-">Emergency Contact</h2>
                    </div>
                    <div class="grid grid-cols-2 gap-y-4 gap-x-6 text-[11.5px]">
                        <div class="flex gap-2.5 items-center">
                            <div class="w-7 h-7 bg-[#eef6ff] rounded-full flex items-center justify-center text-">👤</div>
                            <div class="leading-tight">
                                <p class="text- text-gray-500">Contact Name</p>
                                <p class="font-semibold text-gray-900"><?php echo e($emergency?->guardian_name ?? 'Mama Fe Lopez'); ?>

                                </p>
                            </div>
                        </div>
                        <div class="flex gap-2.5 items-center">
                            <div class="w-7 h-7 bg-[#eef6ff] rounded-full flex items-center justify-center text-">📞</div>
                            <div class="leading-tight">
                                <p class="text- text-gray-500">Contact Number</p>
                                <p class="font-semibold text-gray-900"><?php echo e($emergency?->contact_number ?? '0912 345 6798'); ?>

                                </p>
                            </div>
                        </div>
                        <div class="flex gap-2.5 items-center">
                            <div class="w-7 h-7 bg-[#eef6ff] rounded-full flex items-center justify-center text-">👥</div>
                            <div class="leading-tight">
                                <p class="text- text-gray-500">Relationship</p>
                                <p class="font-semibold text-gray-900"><?php echo e($emergency?->relationship ?? 'Mama Nya'); ?></p>
                            </div>
                        </div>
                        <div class="flex gap-2.5 items-center">
                            <div class="w-7 h-7 bg-[#eef6ff] rounded-full flex items-center justify-center text-">📍</div>
                            <div class="leading-tight">
                                <p class="text- text-gray-500">Address</p>
                                <p class="font-semibold text-gray-900">
                                    <?php echo e($emergency?->address ?? 'Sa May, Calumpit, Bulacan'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="xl:col-span-4 flex flex-col gap-4 overflow-hidden">
                
                <div class="bg-white rounded- border border-gray-200 p-4 shrink-0">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-5 h-5 rounded-full bg-[#123f5e] flex items-center justify-center text-white text-">👤
                        </div>
                        <p class="font-semibold text- leading-">Membership<br>Overview</p>
                    </div>
                    <div class="space-y-2.5">
                        <div class="flex gap-2.5 items-center bg-[#f8fafc] p-2.5 rounded- border">
                            <div class="w-8 h-8 bg-[#e6f0ff] rounded flex items-center justify-center text-">🪪</div>
                            <div class="leading-tight">
                                <p class="text- text-gray-500">Membership ID</p>
                                <p class="text- font-bold"><?php echo e($profile->membership_id ?? 'CS8-2026-0001'); ?></p>
                            </div>
                        </div>
                        <div class="flex gap-2.5 items-center bg-[#f8fafc] p-2.5 rounded- border">
                            <div class="w-8 h-8 bg-[#e6f0ff] rounded flex items-center justify-center text-">✅</div>
                            <div class="leading-tight">
                                <p class="text- text-gray-500">Membership Status</p>
                                <p class="text- font-bold">Valid until September 01, 2026</p>
                            </div>
                        </div>
                        <div class="flex gap-2.5 items-center bg-[#f8fafc] p-2.5 rounded- border">
                            <div class="w-8 h-8 bg-[#e6f0ff] rounded flex items-center justify-center text-">👤</div>
                            <div class="leading-tight">
                                <p class="text- text-gray-500">Role</p>
                                <p class="text- font-bold"><?php echo e(ucfirst($user->role)); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="bg-white rounded- border border-gray-200 p-4 flex-1 flex flex-col items-center justify-center">
                    <div class="flex items-center gap-2 self-start mb-3 w-full">
                        <div class="w-5 h-5 rounded-full bg-[#123f5e] flex items-center justify-center text-white text-">◉
                        </div>
                        <div class="leading-tight">
                            <p class="font-semibold text-">QR Code</p>
                            <p class="text- text-gray-500">Scan for Verification</p>
                        </div>
                    </div>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=<?php echo e($profile->qr_token ?? $profile->membership_id); ?>"
                        class="w- h- object-contain">
                    <button
                        class="mt-4 border border-gray-300 rounded-full px-3.5 py-1.5 text- flex items-center gap-1.5 hover:bg-gray-50">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Download the QR Code
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/member/profile/my-profile.blade.php ENDPATH**/ ?>