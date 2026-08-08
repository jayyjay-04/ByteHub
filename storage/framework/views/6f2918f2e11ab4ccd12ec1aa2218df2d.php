<!-- COMMENTS SECTION -->

<div class="mt-6 min-w-0 sm:mt-8">

    <!-- HEADER -->

    <h3 class="mb-3 text-base font-semibold text-gray-800 sm:mb-4 sm:text-[18px]">

        Comments (<?php echo e($forumPost->comments->whereNull('parent_comment_id')->count()); ?>)

    </h3>


    <!-- CREATE COMMENT -->

    <?php if(!$forumPost->is_locked): ?>
        <div class="mb-6 flex min-w-0 items-start gap-2.5 sm:mb-8 sm:items-center sm:gap-3">

            <!-- AVATAR -->

            <div
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#123f5e] text-xs font-semibold text-white sm:h-10 sm:w-10 sm:text-sm">

                <?php echo e(strtoupper(substr(auth()->user()->memberProfile->first_name ?? 'U', 0, 1))); ?>

                <?php echo e(strtoupper(substr(auth()->user()->memberProfile->last_name ?? 'N', 0, 1))); ?>


            </div>


            <!-- COMMENT FORM -->

            <form action="<?php echo e(route('forums.comments.store', $forumPost)); ?>" method="POST"
                class="flex min-w-0 flex-1 flex-col gap-2 sm:flex-row sm:items-center">

                <?php echo csrf_field(); ?>

                <input type="text" name="content" required autocomplete="off" placeholder="Join the discussion"
                    class="h-10 min-w-0 w-full flex-1 rounded-xl border border-gray-300 px-3 text-xs focus:outline-none focus:ring-2 focus:ring-[#123f5e] sm:h-11 sm:px-4 sm:text-sm">


                <button
                    class="flex h-10 w-full shrink-0 items-center justify-center gap-1.5 rounded-xl bg-[#123f5e] px-4 text-xs font-medium text-white transition hover:bg-[#0f3650] sm:h-11 sm:w-auto sm:gap-2 sm:px-5 sm:text-sm">

                    <img src="<?php echo e(asset('Images/Member-Side/Forums/post_comment.png')); ?>" alt="Post Reply"
                        class="h-4 w-4 sm:h-5 sm:w-5">

                    <span>
                        Post Reply
                    </span>

                </button>

            </form>

        </div>
    <?php endif; ?>


    <!-- COMMENTS -->

    <?php $__empty_1 = true; $__currentLoopData = $forumPost->comments->whereNull('parent_comment_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

        <?php

            $initials =
                strtoupper(substr($comment->user->memberProfile->first_name ?? 'U', 0, 1)) .
                strtoupper(substr($comment->user->memberProfile->last_name ?? 'N', 0, 1));

            $studentNumber = $comment->user->memberProfile->student_number ?? '--------';

            $isOwner = auth()->id() == $comment->user_id;

        ?>


        <!-- COMMENT CARD -->

        <div
            class="mb-4 w-full min-w-0 overflow-hidden rounded-2xl bg-white px-4 py-4 shadow-md sm:mb-5 sm:px-5 sm:py-5">

            <!-- COMMENT HEADER -->

            <div class="flex min-w-0 items-start justify-between gap-3">

                <!-- USER -->

                <div class="flex min-w-0 items-start gap-2.5 sm:gap-3">

                    <!-- AVATAR -->

                    <div
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#123f5e] text-xs font-semibold text-white sm:h-10 sm:w-10 sm:text-sm">

                        <?php echo e($initials); ?>


                    </div>


                    <!-- USER INFO -->

                    <div class="min-w-0 flex-1">

                        <div class="flex min-w-0 flex-wrap items-center gap-1.5 sm:gap-2">

                            <span class="max-w-full break-all text-xs font-medium text-gray-700 sm:text-[15px]">

                                <?php echo e($studentNumber); ?>


                            </span>

                        </div>


                        <p class="mt-0.5 text-[9px] text-gray-400 sm:text-[11px]">

                            <?php echo e($comment->created_at->diffForHumans()); ?>


                            <?php if($comment->is_edited): ?>
                                • Edited
                            <?php endif; ?>

                        </p>

                    </div>

                </div>


                <!-- REPORT -->

                <?php if(!$isOwner): ?>
                    <button type="button" onclick="openReportModal(<?php echo e($comment->id); ?>)"
                        class="flex h-5 w-5 shrink-0 items-center justify-center text-red-500 transition hover:text-red-600 sm:h-6 sm:w-6">

                        <img src="<?php echo e(asset('Images/Member-Side/Forums/reply.png')); ?>" alt="Reply"
                            class="h-3.5 w-3.5 sm:h-4 sm:w-4">

                    </button>
                <?php endif; ?>

            </div>


            <!-- COMMENT BODY -->

            <div class="mt-3 min-w-0 sm:mt-4">

                <p class="break-words whitespace-pre-wrap text-xs leading-6 text-gray-700 sm:text-[15px] sm:leading-7">

                    <?php echo e($comment->content); ?>


                </p>

            </div>


            <!-- COMMENT ACTIONS -->

            <div class="mt-3 flex flex-col gap-2 sm:mt-4">

                <button type="button"
                    class="replyToggle flex w-fit items-center gap-1.5 text-xs text-[#123f5e] hover:underline sm:gap-2 sm:text-sm">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h10V6l8 6-8 6v-4H3v-4z" />

                    </svg>

                    Reply

                </button>


                <!-- REPLY FORM -->

                <?php if(!$forumPost->is_locked): ?>
                    <div class="replyForm hidden mt-2 w-full min-w-0">

                        <form action="<?php echo e(route('forums.comments.reply', $comment)); ?>" method="POST">

                            <?php echo csrf_field(); ?>

                            <div class="flex min-w-0 items-start gap-2.5 sm:gap-3">

                                <!-- CURRENT USER AVATAR -->

                                <div
                                    class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#123f5e] text-[10px] font-semibold text-white sm:h-9 sm:w-9 sm:text-xs">

                                    <?php echo e(strtoupper(substr(auth()->user()->memberProfile->first_name ?? 'U', 0, 1))); ?>

                                    <?php echo e(strtoupper(substr(auth()->user()->memberProfile->last_name ?? 'N', 0, 1))); ?>


                                </div>


                                <div class="min-w-0 flex-1">

                                    <textarea name="content" rows="2" required placeholder="Write a reply..."
                                        class="w-full resize-none rounded-xl border border-gray-300 px-3 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#123f5e] sm:px-4 sm:py-3 sm:text-sm"></textarea>


                                    <div class="mt-2 flex justify-end sm:mt-3">

                                        <button
                                            class="rounded-xl bg-[#123f5e] px-4 py-2 text-xs text-white transition hover:bg-[#0f3650] sm:px-5 sm:text-sm">

                                            Reply

                                        </button>

                                    </div>

                                </div>

                            </div>

                        </form>

                    </div>
                <?php endif; ?>

            </div>


            <!-- REPLIES -->

            <?php $__currentLoopData = $comment->replies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reply): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php

                    $replyInitials =
                        strtoupper(substr($reply->user->memberProfile->first_name ?? 'U', 0, 1)) .
                        strtoupper(substr($reply->user->memberProfile->last_name ?? 'N', 0, 1));

                    $replyStudentNumber = $reply->user->memberProfile->student_number ?? '--------';

                    $replyOwner = auth()->id() == $reply->user_id;

                ?>


                <!-- REPLY -->

                <div class="mt-4 min-w-0 border-l-2 border-gray-200 pl-3 sm:ml-12 sm:mt-5 sm:pl-6">

                    <div class="flex min-w-0 items-start justify-between gap-3">

                        <!-- USER -->

                        <div class="flex min-w-0 items-start gap-2.5 sm:gap-3">

                            <!-- AVATAR -->

                            <div
                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#123f5e] text-[10px] font-semibold text-white sm:h-9 sm:w-9 sm:text-xs">

                                <?php echo e($replyInitials); ?>


                            </div>


                            <!-- USER INFO -->

                            <div class="min-w-0">

                                <div class="max-w-full break-all text-xs font-medium text-gray-700 sm:text-sm">

                                    <?php echo e($replyStudentNumber); ?>


                                </div>

                                <div class="mt-0.5 text-[9px] text-gray-400 sm:mt-1 sm:text-[11px]">

                                    <?php echo e($reply->created_at->diffForHumans()); ?>


                                    <?php if($reply->is_edited): ?>
                                        • Edited
                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>


                        <!-- REPORT -->

                        <?php if(!$replyOwner): ?>
                            <button type="button" onclick="openReportModal(<?php echo e($reply->id); ?>)"
                                class="flex h-5 w-5 shrink-0 items-center justify-center text-red-500 transition hover:text-red-600 sm:h-6 sm:w-6">

                                <img src="<?php echo e(asset('Images/Member-Side/Forums/r_flag.png')); ?>" alt="Report"
                                    class="h-4 w-4 sm:h-5 sm:w-5">

                            </button>
                        <?php endif; ?>

                    </div>


                    <!-- REPLY BODY -->

                    <div class="mt-3 min-w-0 sm:ml-[48px] sm:mt-4">

                        <p
                            class="break-words whitespace-pre-wrap text-xs leading-6 text-gray-700 sm:text-[15px] sm:leading-7">

                            <?php echo e($reply->content); ?>


                        </p>

                    </div>

                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

        <!-- EMPTY STATE -->

        <div class="flex flex-col items-center justify-center py-12 text-center sm:py-16">

            <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-[#eef3f7] sm:h-16 sm:w-16">

                <img src="<?php echo e(asset('Images/Member-Side/Forums/comments.png')); ?>" alt="Comments"
                    class="h-7 w-7 sm:h-8 sm:w-8">

            </div>

            <h4 class="text-base font-semibold text-gray-700 sm:text-lg">

                No comments yet

            </h4>

            <p class="mt-2 text-xs text-gray-500 sm:text-sm">

                Be the first to join this discussion.

            </p>

        </div>

    <?php endif; ?>

</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {

        document.querySelectorAll('.replyToggle').forEach(button => {

            button.addEventListener('click', function() {

                const form =
                    this.closest('.flex-col')?.querySelector('.replyForm');

                if (!form) return;

                form.classList.toggle('hidden');

            });

        });


        document.addEventListener('click', function() {

            document.querySelectorAll('.commentMenu').forEach(menu => {

                menu.classList.add('hidden');

            });

        });

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/forums/partials/comments-section.blade.php ENDPATH**/ ?>