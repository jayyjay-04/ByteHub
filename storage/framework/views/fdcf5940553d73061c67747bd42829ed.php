<?php
    $initials =
        strtoupper(substr($post->user->memberProfile->first_name ?? 'U', 0, 1)) .
        strtoupper(substr($post->user->memberProfile->last_name ?? 'N', 0, 1));

    $studentNumber = $post->user->memberProfile->student_number ?? '--------';

    $role = ucfirst($post->user->role);

    $category = $post->category->name ?? '';

    $isOwner = auth()->id() === $post->user_id;

    $roleClasses = [
        'admin' => 'bg-red-100 text-red-700',
        'officer' => 'bg-blue-100 text-blue-700',
        'member' => 'bg-green-100 text-green-700',
        'applicant' => 'bg-yellow-100 text-yellow-700',
    ];
?>

<div class="bg-white rounded-[24px] shadow-lg overflow-hidden mb-5">

    <div class="px-6 pt-6 pb-5">

        <div class="flex items-start justify-between">

            <h2 class="text-[19px] font-semibold text-gray-900 leading-snug max-w-[88%]">

                <?php echo e($post->title); ?>


            </h2>

            <?php if(!$isOwner): ?>
                <button type="button" onclick="openReportModal(<?php echo e($post->id); ?>)"
                    class="text-red-500 hover:text-red-600 transition">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 3v18m0-18h9l-1 3h6l-2 5h-8l1-3H5" />

                    </svg>

                </button>
            <?php endif; ?>

        </div>

        <div class="flex items-center justify-between mt-4">

            <div class="flex items-center gap-3">

                <div
                    class="w-9 h-9 rounded-full bg-[#123f5e] text-white flex items-center justify-center text-sm font-semibold">

                    <?php echo e($initials); ?>


                </div>

                <div>

                    <div class="flex items-center gap-2 text-sm">

                        <span class="text-gray-800 font-medium">

                            <?php echo e($studentNumber); ?>


                        </span>

                        <span class="text-gray-300">

                            •

                        </span>

                        <span class="text-gray-400">

                            <?php echo e($role); ?>


                        </span>

                    </div>

                    <div class="text-[11px] text-gray-400">

                        <?php echo e($post->created_at->diffForHumans()); ?>


                        <?php if($post->is_edited): ?>
                            • Edited
                        <?php endif; ?>

                    </div>

                </div>

            </div>

            <span class="px-3 py-1 rounded-full border border-[#123f5e] text-[#123f5e] text-[10px]">

                <?php echo e($category); ?>


            </span>

        </div>

        <!-- BODY -->

        <div class="mt-5">

            <div class="prose prose-sm max-w-none text-gray-700 leading-7">

                <?php echo $post->body; ?>


            </div>

        </div>

        <!-- IMAGE -->

        <?php if($post->image_path): ?>
            <div class="mt-5">

                <img src="<?php echo e(asset('storage/' . $post->image_path)); ?>" alt="Forum Image"
                    class="w-full rounded-2xl max-h-[500px] object-cover">

            </div>
        <?php endif; ?>

    </div>

    <!-- FOOTER -->

    <div class="border-t border-gray-100 px-6 py-4">

        <div class="flex items-center justify-between">

            <a href="<?php echo e(route('forums.show', $post)); ?>"
                class="flex items-center gap-2 text-gray-500 hover:text-[#123f5e] transition">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 10h8M8 14h5m7-2a9 9 0 11-18 0a9 9 0 0118 0z" />

                </svg>

                <span class="text-sm font-medium">

                    <?php echo e($post->comments_count); ?>


                </span>

            </a>

            <a href="<?php echo e(route('forums.show', $post)); ?>" class="text-gray-500 hover:text-[#123f5e] transition">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M14 3h7v7m0-7L10 14m-4-7H3v14h14v-3" />

                </svg>

            </a>

        </div>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/forums/partials/post-card.blade.php ENDPATH**/ ?>