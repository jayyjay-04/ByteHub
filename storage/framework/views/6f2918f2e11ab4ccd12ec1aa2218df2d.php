<!-- COMMENTS SECTION -->

<div class="mt-8">

    <!-- HEADER -->

    <h3 class="text-[18px] font-semibold text-gray-800 mb-4">

        Comments (<?php echo e($forumPost->comments->whereNull('parent_comment_id')->count()); ?>)

    </h3>


    <!-- CREATE COMMENT -->

    <?php if(!$forumPost->is_locked): ?>
        <div class="flex items-center gap-3 mb-8">

            <!-- CURRENT USER AVATAR -->

            <div
                class="w-10 h-10 rounded-full bg-[#123f5e] text-white flex items-center justify-center font-semibold text-sm shrink-0">

                <?php echo e(strtoupper(substr(auth()->user()->memberProfile->first_name ?? 'U', 0, 1))); ?>

                <?php echo e(strtoupper(substr(auth()->user()->memberProfile->last_name ?? 'N', 0, 1))); ?>


            </div>


            <!-- COMMENT FORM -->

            <form action="<?php echo e(route('forums.comments.store', $forumPost)); ?>" method="POST"
                class="flex-1 flex items-center gap-2">

                <?php echo csrf_field(); ?>

                <input type="text" name="content" required autocomplete="off" placeholder="Join the discussion"
                    class="flex-1 h-11 rounded-xl border border-gray-300 px-4 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                <button
                    class="flex h-11 items-center gap-2 rounded-xl bg-[#123f5e] px-5 text-sm font-medium text-white transition hover:bg-[#0f3650]">

                    <img src="<?php echo e(asset('Images/Member-Side/Forums/post_comment.png')); ?>" alt="Post Reply"
                        class="h-5 w-5">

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

        <div data-comment-id="<?php echo e($comment->id); ?>" class="bg-white rounded-[22px] shadow-md px-5 py-5 mb-5">

            <!-- COMMENT HEADER -->

            <div class="flex justify-between items-start">

                <!-- USER -->

                <div class="flex items-start gap-3">

                    <!-- AVATAR -->

                    <div
                        class="w-10 h-10 rounded-full bg-[#123f5e] text-white flex items-center justify-center text-sm font-semibold shrink-0">

                        <?php echo e($initials); ?>


                    </div>


                    <!-- USER INFO -->

                    <div>

                        <div class="flex items-center gap-2">

                            <span class="text-[15px] text-gray-700 font-medium">

                                <?php echo e($studentNumber); ?>


                            </span>

                        </div>


                        <p class="text-[11px] text-gray-400 mt-0.5">

                            <?php echo e($comment->created_at->diffForHumans()); ?>


                            <?php if($comment->is_edited): ?>
                                • Edited
                            <?php endif; ?>

                        </p>

                    </div>

                </div>


                <!-- REPORT -->

                <?php if(!$isOwner): ?>
                    <div class="flex items-center">

                        <button type="button" onclick="openReportModal('comment', <?php echo e($reply->id); ?>)"
                            class="text-red-500 hover:text-red-600 transition">

                            <img src="<?php echo e(asset('Images/Member-Side/Forums/reply.png')); ?>" alt="Reply"
                                class="w-4 h-4">

                        </button>

                    </div>
                <?php endif; ?>

            </div>


            <!-- COMMENT BODY -->

            <div class="commentContent mt-4 ml-[52px]">

                <p class="text-[15px] leading-7 text-gray-700">

                    <?php echo e($comment->content); ?>


                </p>

            </div>


            <!-- COMMENT ACTIONS -->

            <div class="mt-4 ml-[52px] flex items-center gap-5">

                <!-- REPLY -->

                <button type="button"
                    class="replyToggle flex items-center gap-2 text-[#123f5e] text-sm hover:underline">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h10V6l8 6-8 6v-4H3v-4z" />

                    </svg>

                    Reply

                </button>


                <!-- EDIT -->

                <?php if($isOwner): ?>
                    <button type="button"
                        class="editCommentBtn text-gray-500 text-sm hover:text-[#123f5e] hover:underline"
                        data-id="<?php echo e($comment->id); ?>" data-content="<?php echo e($comment->content); ?>">

                        Edit

                    </button>
                <?php endif; ?>


                <!-- REPLY FORM -->

                <?php if(!$forumPost->is_locked): ?>
                    <div class="replyForm hidden mt-4 w-full">

                        <form action="<?php echo e(route('forums.comments.reply', $comment)); ?>" method="POST">

                            <?php echo csrf_field(); ?>

                            <div class="flex items-start gap-3">

                                <div
                                    class="w-9 h-9 rounded-full bg-[#123f5e] text-white flex items-center justify-center text-xs font-semibold shrink-0">

                                    <?php echo e(strtoupper(substr(auth()->user()->memberProfile->first_name ?? 'U', 0, 1))); ?>

                                    <?php echo e(strtoupper(substr(auth()->user()->memberProfile->last_name ?? 'N', 0, 1))); ?>


                                </div>


                                <div class="flex-1">

                                    <textarea name="content" rows="2" required placeholder="Write a reply..."
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-[#123f5e]"></textarea>


                                    <div class="flex justify-end mt-3">

                                        <button
                                            class="bg-[#123f5e] hover:bg-[#0f3650] text-white rounded-xl px-5 py-2 text-sm transition">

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

                <div data-comment-id="<?php echo e($reply->id); ?>" class="ml-12 mt-5 border-l-2 border-gray-200 pl-6">

                    <!-- REPLY HEADER -->

                    <div class="flex justify-between items-start">

                        <!-- USER -->

                        <div class="flex items-start gap-3">

                            <!-- AVATAR -->

                            <div
                                class="w-9 h-9 rounded-full bg-[#123f5e] text-white flex items-center justify-center text-xs font-semibold">

                                <?php echo e($replyInitials); ?>


                            </div>


                            <!-- USER INFO -->

                            <div>

                                <div class="text-sm font-medium text-gray-700">

                                    <?php echo e($replyStudentNumber); ?>


                                </div>

                                <div class="text-[11px] text-gray-400 mt-1">

                                    <?php echo e($reply->created_at->diffForHumans()); ?>


                                    <?php if($reply->is_edited): ?>
                                        • Edited
                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>


                        <!-- REPORT -->

                        <?php if(!$replyOwner): ?>
                            <div class="flex items-center">

                                <button type="button" onclick="openReportModal('comment', <?php echo e($reply->id); ?>)"
                                    class="text-red-500 hover:text-red-600 transition">

                                    <img src="<?php echo e(asset('Images/Member-Side/Forums/r_flag.png')); ?>" alt="Reply"
                                        class="w-5 h-5">

                                </button>

                            </div>
                        <?php endif; ?>

                    </div>


                    <!-- REPLY BODY -->

                    <div class="replyContent mt-4 ml-[48px]">

                        <p class="text-[15px] leading-7 text-gray-700">

                            <?php echo e($reply->content); ?>


                        </p>


                        <!-- REPLY EDIT -->

                        <?php if($replyOwner): ?>
                            <div class="mt-2">

                                <button type="button"
                                    class="editCommentBtn text-gray-500 text-sm hover:text-[#123f5e] hover:underline"
                                    data-id="<?php echo e($reply->id); ?>" data-content="<?php echo e($reply->content); ?>">

                                    Edit

                                </button>

                            </div>
                        <?php endif; ?>

                    </div>

                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

        <!-- EMPTY STATE -->

        <div class="py-16 flex flex-col items-center justify-center text-center">

            <div class="w-16 h-16 rounded-full bg-[#eef3f7] flex items-center justify-center mb-4">

                <img src="<?php echo e(asset('Images/Member-Side/Forums/comments.png')); ?>" alt="Comments" class="w-8 h-8">

            </div>

            <h4 class="text-lg font-semibold text-gray-700">

                No comments yet

            </h4>

            <p class="text-sm text-gray-500 mt-2">

                Be the first to join this discussion.

            </p>

        </div>

    <?php endif; ?>

</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {


        /*
        |--------------------------------------------------------------------------
        | REPLY TOGGLE
        |--------------------------------------------------------------------------
        */

        document.querySelectorAll('.replyToggle').forEach(button => {

            button.addEventListener('click', function() {

                const commentCard =
                    this.closest('[data-comment-id]');

                if (!commentCard) {
                    return;
                }

                const form =
                    commentCard.querySelector('.replyForm');

                if (!form) {
                    return;
                }

                form.classList.toggle('hidden');

            });

        });


        /*
        |--------------------------------------------------------------------------
        | EDIT COMMENT
        |--------------------------------------------------------------------------
        */

        document.querySelectorAll('.editCommentBtn').forEach(button => {

            button.addEventListener('click', function() {

                const commentId =
                    this.dataset.id;

                const currentContent =
                    this.dataset.content;


                /*
                |--------------------------------------------------------------------------
                | Find exact comment/reply
                |--------------------------------------------------------------------------
                */

                const commentContainer =
                    document.querySelector(
                        `[data-comment-id="${commentId}"]`
                    );


                if (!commentContainer) {

                    console.error(
                        'Edit Comment: comment container not found.'
                    );

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | Find content area
                |--------------------------------------------------------------------------
                */

                let contentContainer =
                    commentContainer.querySelector(
                        '.commentContent'
                    );


                if (!contentContainer) {

                    contentContainer =
                        commentContainer.querySelector(
                            '.replyContent'
                        );

                }


                if (!contentContainer) {

                    console.error(
                        'Edit Comment: content container not found.'
                    );

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | Prevent duplicate edit form
                |--------------------------------------------------------------------------
                */

                if (
                    contentContainer.querySelector(
                        '.editCommentForm'
                    )
                ) {

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | Save original content
                |--------------------------------------------------------------------------
                */

                const originalHTML =
                    contentContainer.innerHTML;


                /*
                |--------------------------------------------------------------------------
                | Create inline edit form
                |--------------------------------------------------------------------------
                */

                contentContainer.innerHTML = `

                    <form
                        method="POST"
                        action="/forums/comments/${commentId}"
                        class="editCommentForm w-full">

                        <input
                            type="hidden"
                            name="_token"
                            value="<?php echo e(csrf_token()); ?>">

                        <input
                            type="hidden"
                            name="_method"
                            value="PUT">


                        <textarea
                            name="content"
                            rows="2"
                            required
                            class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm text-gray-700 resize-none focus:outline-none focus:ring-2 focus:ring-[#123f5e]"></textarea>


                        <div class="flex justify-end gap-2 mt-2">

                            <button
                                type="button"
                                class="cancelEditComment border border-gray-300 rounded-lg px-4 py-1.5 text-sm text-gray-600 hover:bg-gray-50">

                                Cancel

                            </button>


                            <button
                                type="submit"
                                class="bg-[#123f5e] hover:bg-[#0f3650] text-white rounded-lg px-4 py-1.5 text-sm">

                                Save

                            </button>

                        </div>

                    </form>

                `;


                /*
                |--------------------------------------------------------------------------
                | Put current content into textarea
                |--------------------------------------------------------------------------
                */

                const textarea =
                    contentContainer.querySelector(
                        'textarea'
                    );


                if (textarea) {

                    textarea.value =
                        currentContent;

                    textarea.focus();

                    textarea.setSelectionRange(
                        textarea.value.length,
                        textarea.value.length
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | Cancel edit
                |--------------------------------------------------------------------------
                */

                const cancelButton =
                    contentContainer.querySelector(
                        '.cancelEditComment'
                    );


                if (cancelButton) {

                    cancelButton.addEventListener(
                        'click',
                        function() {

                            contentContainer.innerHTML =
                                originalHTML;

                        }
                    );

                }

            });

        });

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/forums/partials/comments-section.blade.php ENDPATH**/ ?>