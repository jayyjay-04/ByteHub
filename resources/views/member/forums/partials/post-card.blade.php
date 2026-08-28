@php
    use Illuminate\Support\Facades\Storage;
@endphp

@php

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

    $categoryClasses = [
        'Academic' => 'bg-blue-100 text-blue-700',
        'Technology' => 'bg-green-100 text-green-700',
        'Organization Matter' => 'bg-purple-100 text-purple-700',
    ];

@endphp


<!-- POST CARD -->

<div class="w-full min-w-0 overflow-hidden rounded-xl border border-[#cfd9e5] bg-white shadow-sm">

    <!-- POST CONTENT -->

    <div class="px-4 pb-4 pt-4 sm:px-6 sm:pb-5 sm:pt-6">

        <!-- TITLE + ACTIONS -->

        <div class="flex min-w-0 items-start gap-2">

            <h2 class="min-w-0 flex-1 break-words text-base font-semibold leading-snug text-gray-900 sm:text-[19px]">

                {{ $post->title }}

            </h2>


            <div class="flex shrink-0 items-center gap-2">

                <!-- REPORT -->

                @if (!$isOwner)
                    <button type="button" onclick="openReportModal('post', {{ $post->id }})" title="Report"
                        class="mt-0.5 text-red-500 transition hover:text-red-600">

                        <img src="{{ asset('Images/Member-Side/Forums/r_flag.png') }}" class="h-4 w-4 sm:h-5 sm:w-5"
                            alt="Report">

                    </button>
                @endif


                <!-- THREE DOTS -->

                @if ($isOwner || in_array(auth()->user()->role, ['admin', 'officer']))
                    <div class="relative">

                        <button type="button" onclick="togglePostMenu({{ $post->id }})" title="More Actions"
                            class="flex h-7 w-7 items-center justify-center rounded-full text-gray-500 transition hover:bg-gray-100 hover:text-gray-700">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                fill="currentColor">

                                <path
                                    d="M12 8.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Zm0 5.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Zm0 5.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z" />

                            </svg>

                        </button>


                        <!-- DROPDOWN -->

                        <div id="postMenu{{ $post->id }}"
                            class="absolute right-0 top-8 z-30 hidden w-32 overflow-hidden rounded-lg border border-gray-200 bg-white py-1 shadow-lg">

                            @if ($isOwner)
                                <button type="button"
                                    class="w-full px-4 py-2 text-left text-xs font-medium text-gray-700 transition hover:bg-gray-50"
                                    data-id="{{ $post->id }}" data-title="{{ $post->title }}"
                                    data-category="{{ $post->forum_category_id }}"
                                    data-body="{{ base64_encode($post->body) }}"
                                    data-url="{{ route('forums.update', $post) }}" onclick="openEditPostModal(this)">

                                    Edit

                                </button>
                            @endif

                            <button type="button"
                                onclick="openDeletePostModal('{{ route('forums.destroy', $post) }}')"
                                class="w-full px-4 py-2 text-left text-xs font-medium text-red-600 transition hover:bg-red-50">

                                Delete

                            </button>

                        </div>

                    </div>
                @endif

            </div>

        </div>


        <!-- USER + CATEGORY -->

        <div class="mt-3 flex min-w-0 flex-col gap-3 sm:mt-4 sm:flex-row sm:items-center sm:justify-between">

            <!-- USER -->

            <div class="flex min-w-0 items-center gap-2.5 sm:gap-3">

                <!-- AVATAR -->

                <div
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#123f5e] text-xs font-semibold text-white sm:h-9 sm:w-9 sm:text-sm">

                    {{ $initials }}

                </div>


                <!-- USER INFO -->

                <div class="min-w-0">

                    <div class="flex min-w-0 flex-wrap items-center gap-1.5 text-xs sm:gap-2 sm:text-sm">

                        <span class="max-w-full break-all font-medium text-gray-800">

                            {{ $studentNumber }}

                        </span>

                        <span class="text-gray-300">

                            •

                        </span>

                        <span
                            class="shrink-0 rounded-full px-2 py-1 text-[9px] font-medium sm:text-[10px]
                            {{ $roleClasses[strtolower($post->user->role)] ?? 'bg-gray-100 text-gray-700' }}">

                            {{ $role }}

                        </span>

                    </div>


                    <div class="text-[10px] text-gray-400 sm:text-[11px]">

                        {{ $post->created_at->diffForHumans() }}

                        @if ($post->is_edited)
                            • Edited
                        @endif

                    </div>

                </div>

            </div>


            <!-- CATEGORY -->

            <span
                class="w-fit max-w-full break-words rounded-full px-2.5 py-1 text-[9px] font-medium sm:px-3 sm:text-[10px]
                {{ $categoryClasses[$category] ?? 'bg-gray-100 text-gray-700' }}">

                {{ $category }}

            </span>

        </div>


        <!-- BODY -->

        <div class="mt-4 min-w-0 sm:mt-5">

            <div class="prose prose-sm max-w-none break-words text-sm leading-6 text-gray-700 sm:leading-7">

                {!! $post->body !!}

            </div>

        </div>


        <!-- IMAGE -->

        @if ($post->image_path)
            <div class="mt-4 sm:mt-5">

                <img src="{{ Storage::disk('public-bucket')->url($post->image_path) }}" alt="Forum Image"
                    class="block w-full max-w-full rounded-xl object-cover transition duration-300 hover:scale-[1.01] sm:rounded-2xl sm:max-h-[500px]">

            </div>
        @endif

    </div>


    <!-- FOOTER -->

    <div class="border-t border-gray-100 px-4 py-3 sm:px-6 sm:py-4">

        <div class="flex items-center justify-between">

            <!-- COMMENTS -->

            <a href="{{ route('forums.show', $post) }}" title="Comments"
                class="flex min-w-0 items-center gap-2 text-gray-500 transition hover:text-[#123f5e]">

                <img src="{{ asset('Images/Member-Side/Forums/comments.png') }}" class="h-4 w-4 sm:h-5 sm:w-5"
                    alt="Comments">

                <span class="text-xs font-medium sm:text-sm">

                    {{ $post->comments_count }}

                </span>

            </a>


            <!-- EXPAND -->

            <a href="{{ route('forums.show', $post) }}" title="View Full Size"
                class="shrink-0 text-gray-500 transition hover:text-[#123f5e]">

                <img src="{{ asset('Images/Member-Side/Forums/expand_ic.png') }}" class="h-4 w-4 sm:h-5 sm:w-5"
                    alt="View Full Size">

            </a>

            <div id="deletePostModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/40 p-4">

                <div class="w-full max-w-sm rounded-xl bg-white p-5 shadow-xl">

                    <h2 class="text-base font-bold text-gray-900">

                        Delete Post

                    </h2>


                    <p class="mt-2 text-sm text-gray-500">

                        Are you sure you want to delete this post? This action can be restored by an administrator
                        through the moderation system.

                    </p>


                    <form id="deletePostForm" method="POST" class="mt-5 flex justify-end gap-2">

                        @csrf

                        @method('DELETE')


                        <button type="button" onclick="closeDeletePostModal()"
                            class="rounded-lg border border-gray-300 px-4 py-2 text-xs font-medium text-gray-700 transition hover:bg-gray-50">

                            Cancel

                        </button>


                        <button type="submit"
                            class="rounded-lg bg-red-600 px-4 py-2 text-xs font-medium text-white transition hover:bg-red-700">

                            Delete

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
