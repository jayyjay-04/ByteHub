<div class="pb-8">
    <!-- HEADER -->

    <div class="p-6 flex justify-between items-start">

        <div class="flex gap-4">

            <!-- Avatar -->

            <div class="w-12 h-12 rounded-full bg-[#123f5e] text-white flex items-center justify-center font-semibold">

                <?php echo e(strtoupper(substr($forumPost->user->memberProfile->first_name ?? 'U', 0, 1))); ?>

                <?php echo e(strtoupper(substr($forumPost->user->memberProfile->last_name ?? 'N', 0, 1))); ?>


            </div>

            <div>

                <div class="flex items-center gap-2 flex-wrap">

                    <h2 class="font-semibold text-lg">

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
                        class="px-2 py-1 rounded text-xs <?php echo e($roleClasses[$forumPost->user->role] ?? 'bg-gray-100 text-gray-700'); ?>">

                        <?php echo e(ucfirst($forumPost->user->role)); ?>


                    </span>

                    <span class="px-2 py-1 rounded text-xs bg-[#eef3f7] text-[#123f5e]">

                        <?php echo e($forumPost->category->name); ?>


                    </span>

                </div>

                <p class="text-sm text-gray-500 mt-1">

                    <?php echo e($forumPost->created_at->diffForHumans()); ?>


                    <?php if($forumPost->is_edited): ?>
                        • Edited
                    <?php endif; ?>

                </p>

            </div>

        </div>

    </div>

    <!-- TITLE -->

    <div class="px-6">

        <h1 class="text-2xl font-bold text-gray-800">

            <?php echo e($forumPost->title); ?>


        </h1>

    </div>

    <!-- BODY -->

    <div class="px-6 mt-5">

        <div class="prose max-w-none">

            <?php echo $forumPost->body; ?>


        </div>

    </div>

    <!-- IMAGE -->

    <?php if($forumPost->image_path): ?>
        <div class="mt-6">

            <img src="<?php echo e(asset('storage/' . $forumPost->image_path)); ?>" class="w-full max-h-[600px] object-cover">

        </div>
    <?php endif; ?>

    <!-- POLL -->

    <?php if($forumPost->post_type === 'poll'): ?>

        <?php

            $userVote = $forumPost->pollVotes->where('user_id', auth()->id())->first();

            $totalVotes = $forumPost->pollVotes->count();

            $canVote = auth()->user()->role === 'member' && !$userVote;

        ?>

        <div class="border-t mt-6 p-6">

            <h3 class="text-lg font-semibold mb-5">

                Poll

            </h3>

            <?php if($canVote): ?>

                <form action="<?php echo e(route('forums.poll.vote', $forumPost)); ?>" method="POST">

                    <?php echo csrf_field(); ?>

                    <?php $__currentLoopData = $forumPost->pollOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label
                            class="flex items-center gap-3 border rounded-lg px-4 py-3 mb-3 cursor-pointer hover:bg-gray-50">

                            <input type="radio" name="option_id" value="<?php echo e($option->id); ?>" required>

                            <span>

                                <?php echo e($option->option_text); ?>


                            </span>

                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <button type="submit" class="bg-[#123f5e] text-white px-6 py-2 rounded-lg">

                        Submit Vote

                    </button>

                </form>
            <?php else: ?>
                <?php if(auth()->user()->role !== 'member'): ?>
                    <p class="text-sm text-gray-500 mb-4">

                        Poll Results

                    </p>
                <?php endif; ?>

                <?php $__currentLoopData = $forumPost->pollOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php

                        $votes = $option->votes->count();

                        $percentage = $totalVotes > 0 ? round(($votes / $totalVotes) * 100) : 0;

                        $isSelected = $userVote && $userVote->forum_poll_option_id == $option->id;

                    ?>

                    <div class="mb-5">

                        <div class="flex justify-between items-center mb-2">

                            <div class="flex items-center gap-2">

                                <span>

                                    <?php echo e($option->option_text); ?>


                                </span>

                                <?php if($isSelected): ?>
                                    <span class="text-xs font-medium text-green-600">

                                        Your Vote

                                    </span>
                                <?php endif; ?>

                            </div>

                            <span>

                                <?php echo e($percentage); ?>%

                            </span>

                        </div>

                        <div class="w-full h-3 bg-gray-200 rounded-full overflow-hidden">

                            <div class="h-full bg-[#123f5e]" style="width: <?php echo e($percentage); ?>%">

                            </div>

                        </div>

                        <p class="text-xs text-gray-500 mt-1">

                            <?php echo e($votes); ?> vote<?php echo e($votes != 1 ? 's' : ''); ?>


                        </p>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <p class="text-sm text-gray-500 mt-4">

                    Total Votes: <?php echo e($totalVotes); ?>


                </p>

            <?php endif; ?>

        </div>

    <?php endif; ?>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/forums/partials/discussion-card.blade.php ENDPATH**/ ?>