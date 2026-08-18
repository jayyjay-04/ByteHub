<?php
    use Illuminate\Support\Facades\Storage;
?>

<div class="w-full min-w-0 overflow-hidden">

    <!-- HEADER -->

    <div class="flex min-w-0 items-start gap-3 p-4 sm:gap-4 sm:p-6">

        <!-- AVATAR -->

        <div
            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#123f5e] text-xs font-semibold text-white sm:h-12 sm:w-12 sm:text-sm">

            <?php echo e(strtoupper(substr($forumPost->user->memberProfile->first_name ?? 'U', 0, 1))); ?>

            <?php echo e(strtoupper(substr($forumPost->user->memberProfile->last_name ?? 'N', 0, 1))); ?>


        </div>


        <!-- USER INFORMATION -->

        <div class="min-w-0 flex-1">

            <div class="flex min-w-0 flex-wrap items-center gap-1.5 sm:gap-2">

                <h2 class="max-w-full break-words text-sm font-semibold text-gray-900 sm:text-lg">

                    <?php echo e($forumPost->user->memberProfile->fullName()); ?>


                </h2>


                <?php

                    $roleClasses = [
                        'admin' => 'bg-red-100 text-red-700',
                        'officer' => 'bg-blue-100 text-blue-700',
                        'member' => 'bg-green-100 text-green-700',
                        'applicant' => 'bg-yellow-100 text-yellow-700',
                    ];

                ?>


                <span
                    class="shrink-0 rounded px-1.5 py-1 text-[9px] <?php echo e($roleClasses[$forumPost->user->role] ?? 'bg-gray-100 text-gray-700'); ?> sm:px-2 sm:text-xs">

                    <?php echo e(ucfirst($forumPost->user->role)); ?>


                </span>


                <span class="shrink-0 rounded bg-[#eef3f7] px-1.5 py-1 text-[9px] text-[#123f5e] sm:px-2 sm:text-xs">

                    <?php echo e($forumPost->category->name); ?>


                </span>

            </div>


            <p class="mt-1 text-[10px] text-gray-500 sm:text-sm">

                <?php echo e($forumPost->created_at->diffForHumans()); ?>


                <?php if($forumPost->is_edited): ?>
                    • Edited
                <?php endif; ?>

            </p>

        </div>

    </div>


    <!-- TITLE -->

    <div class="px-4 sm:px-6">

        <h1 class="break-words text-xl font-bold leading-snug text-gray-800 sm:text-2xl">

            <?php echo e($forumPost->title); ?>


        </h1>

    </div>


    <!-- BODY -->

    <div class="mt-4 px-4 sm:mt-5 sm:px-6">

        <div class="prose prose-sm max-w-none break-words text-gray-700 sm:prose">

            <?php echo $forumPost->body; ?>


        </div>

    </div>


    <!-- IMAGE -->

    <?php if($forumPost->image_path): ?>
        <div class="mt-4 w-full min-w-0 sm:mt-6">

            <img src="<?php echo e(Storage::disk('public-bucket')->url($forumPost->image_path)); ?>" alt="Forum Image"
                class="block h-auto max-h-[600px] w-full max-w-full object-cover">

        </div>
    <?php endif; ?>


    <!-- POLL -->

    <?php if($forumPost->post_type === 'poll'): ?>

        <?php

            $userVote = $forumPost->pollVotes->where('user_id', auth()->id())->first();

            $totalVotes = $forumPost->pollVotes->count();

            $canVote = auth()->user()->role === 'member' && !$userVote;

        ?>


        <div class="mt-5 border-t p-4 sm:mt-6 sm:p-6">

            <h3 class="mb-4 text-base font-semibold sm:mb-5 sm:text-lg">

                Poll

            </h3>


            <?php if($canVote): ?>

                <form action="<?php echo e(route('forums.poll.vote', $forumPost)); ?>" method="POST">

                    <?php echo csrf_field(); ?>


                    <?php $__currentLoopData = $forumPost->pollOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label
                            class="mb-2 flex min-w-0 cursor-pointer items-start gap-2.5 rounded-lg border px-3 py-2.5 hover:bg-gray-50 sm:mb-3 sm:items-center sm:gap-3 sm:px-4 sm:py-3">

                            <input type="radio" name="option_id" value="<?php echo e($option->id); ?>" required
                                class="mt-0.5 shrink-0 sm:mt-0">

                            <span class="min-w-0 break-words text-xs sm:text-sm">

                                <?php echo e($option->option_text); ?>


                            </span>

                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                    <button type="submit"
                        class="mt-1 rounded-lg bg-[#123f5e] px-4 py-2 text-xs text-white sm:px-6 sm:text-sm">

                        Submit Vote

                    </button>

                </form>
            <?php else: ?>
                <?php if(auth()->user()->role !== 'member'): ?>
                    <p class="mb-3 text-xs text-gray-500 sm:mb-4 sm:text-sm">

                        Poll Results

                    </p>
                <?php endif; ?>


                <?php $__currentLoopData = $forumPost->pollOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php

                        $votes = $option->votes->count();

                        $percentage = $totalVotes > 0 ? round(($votes / $totalVotes) * 100) : 0;

                        $isSelected = $userVote && $userVote->forum_poll_option_id == $option->id;

                    ?>


                    <div class="mb-4 sm:mb-5">

                        <!-- OPTION + PERCENTAGE -->

                        <div class="flex min-w-0 items-start justify-between gap-3 mb-2">

                            <div class="flex min-w-0 flex-wrap items-center gap-1.5 sm:gap-2">

                                <span class="break-words text-xs sm:text-sm">

                                    <?php echo e($option->option_text); ?>


                                </span>


                                <?php if($isSelected): ?>
                                    <span class="shrink-0 text-[9px] font-medium text-green-600 sm:text-xs">

                                        Your Vote

                                    </span>
                                <?php endif; ?>

                            </div>


                            <span class="shrink-0 text-xs sm:text-sm">

                                <?php echo e($percentage); ?>%

                            </span>

                        </div>


                        <!-- PROGRESS BAR -->

                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-gray-200 sm:h-3">

                            <div class="h-full bg-[#123f5e]" style="width: <?php echo e($percentage); ?>%">

                            </div>

                        </div>


                        <!-- VOTE COUNT -->

                        <p class="mt-1 text-[10px] text-gray-500 sm:text-xs">

                            <?php echo e($votes); ?>

                            vote<?php echo e($votes != 1 ? 's' : ''); ?>


                        </p>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                <p class="mt-3 text-xs text-gray-500 sm:mt-4 sm:text-sm">

                    Total Votes: <?php echo e($totalVotes); ?>


                </p>

            <?php endif; ?>

        </div>

    <?php endif; ?>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/forums/partials/discussion-card.blade.php ENDPATH**/ ?>