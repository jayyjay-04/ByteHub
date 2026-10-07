<div id="createPostModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">

    <div class="flex w-full max-w-2xl max-h-[85vh] flex-col overflow-hidden rounded-2xl bg-white shadow-xl">

        <!-- Header -->
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">

            <div>
                <h2 id="forumModalTitle" class="text-2xl font-semibold text-gray-900">
                    Create Discussion
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Share ideas, ask questions, or start a discussion.
                </p>
            </div>

            <button type="button" id="closeCreatePostModal"
                class="text-3xl leading-none text-gray-500 transition hover:text-red-500">
                ×
            </button>

        </div>

        <form id="forumForm" action="{{ route('forums.store') }}" method="POST" enctype="multipart/form-data"
            class="flex flex-1 flex-col overflow-hidden">

            @csrf

            <input type="hidden" id="formMethod" name="_method" value="POST">

            <div class="flex-1 overflow-y-auto px-5 py-4 space-y-4">

                <!-- TITLE -->
                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Title
                    </label>

                    <input id="forumTitle" type="text" name="title" maxlength="255" required
                        placeholder="Enter a discussion title..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-[#123f5e] focus:ring-2 focus:ring-[#123f5e]/20">

                </div>

                <!-- CATEGORY + TYPE -->
                <div class="flex items-end justify-between gap-6">

                    <div class="w-64">

                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Category
                        </label>

                        <select id="forumCategory" name="forum_category_id" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-[#123f5e] focus:ring-2 focus:ring-[#123f5e]/20">

                            @foreach ($categories->sortBy(fn($category) => strtolower($category->name) === 'others' ? 1 : 0) as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    @if (auth()->user()->role === 'admin' ||
                            (auth()->user()->role === 'officer' &&
                                in_array(auth()->user()->officer_position, ['president', 'vice_president_internal', 'pro'])))
                        <div>

                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Post Type
                            </label>

                            <input type="hidden" id="postType" name="post_type" value="text">

                            <div class="flex rounded-lg bg-gray-100 p-1">

                                <button type="button" id="textTab"
                                    class="min-w-24 rounded-md px-4 py-2 text-sm font-medium forum-tab-active">

                                    Text

                                </button>

                                <button type="button" id="pollTab"
                                    class="min-w-24 rounded-md px-4 py-2 text-sm font-medium forum-tab-inactive">

                                    Poll

                                </button>

                            </div>

                        </div>
                    @else
                        <input type="hidden" id="postType" name="post_type" value="text">
                    @endif

                </div>

                <!-- CONTENT -->
                <div id="contentContainer">

                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Content
                    </label>

                    <div class="overflow-hidden rounded-xl border border-gray-300 bg-white">

                        <div id="forumEditor" class="min-h-[180px] text-sm">
                        </div>

                    </div>

                    <input type="hidden" id="forumBody" name="body">

                </div>

                <style>
                    .ql-toolbar.ql-snow {
                        border: none !important;
                        border-bottom: 1px solid #e5e7eb !important;
                        background: #f9fafb;
                        padding: 10px 12px;
                    }

                    .ql-container.ql-snow {
                        border: none !important;
                        font-size: 14px;
                    }

                    .ql-editor {
                        min-height: 140px;
                        padding: 18px;
                        line-height: 1.7;
                    }

                    .ql-editor.ql-blank::before {
                        color: #9ca3af;
                        font-style: normal;
                    }
                </style>

                <!-- IMAGE -->
                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Image (Optional)
                    </label>

                    <input id="postImage" type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                        class="block w-full text-sm text-gray-600
                        file:mr-4 file:rounded-lg file:border-0
                        file:bg-[#123f5e] file:px-4 file:py-2
                        file:text-sm file:font-medium file:text-white
                        hover:file:bg-[#0f3550]">

                </div>

                <!-- POLL -->
                <div id="pollOptionsContainer" class="hidden space-y-5">

                    <div>

                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Poll Question
                        </label>

                        <textarea id="pollQuestion" name="body" rows="3" placeholder="Ask your question..."
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-[#123f5e] focus:ring-2 focus:ring-[#123f5e]/20"></textarea>

                    </div>

                    <div>

                        <label class="mb-3 block text-sm font-medium text-gray-700">
                            Poll Options
                        </label>

                        <div class="space-y-3">

                            <input type="text" name="options[]" placeholder="Option 1"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-[#123f5e] focus:ring-2 focus:ring-[#123f5e]/20">

                            <input type="text" name="options[]" placeholder="Option 2"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-[#123f5e] focus:ring-2 focus:ring-[#123f5e]/20">

                            <input type="text" name="options[]" placeholder="Option 3 (Optional)"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-[#123f5e] focus:ring-2 focus:ring-[#123f5e]/20">

                            <input type="text" name="options[]" placeholder="Option 4 (Optional)"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-[#123f5e] focus:ring-2 focus:ring-[#123f5e]/20">

                        </div>

                    </div>

                </div>

            </div>

            <!-- FOOTER -->
            <div class="shrink-0 flex justify-end gap-3 border-t px-5 py-3">

                <button type="button" id="cancelCreatePost" class="border rounded-lg px-5 py-2 text-sm">

                    Cancel

                </button>

                <button id="forumSubmitButton" type="submit"
                    class="bg-[#123f5e] text-white rounded-lg px-6 py-2 text-sm transition disabled:cursor-not-allowed disabled:opacity-60">

                    Publish

                </button>

            </div>

        </form>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const forumForm =
            document.getElementById('forumForm');

        const submitButton =
            document.getElementById('forumSubmitButton');

        if (!forumForm || !submitButton) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent Multiple Form Submissions
        |--------------------------------------------------------------------------
        */

        let isSubmitting = false;

        forumForm.addEventListener('submit', function(event) {

            /*
            |--------------------------------------------------------------------------
            | Block Second Submission
            |--------------------------------------------------------------------------
            */

            if (isSubmitting) {

                event.preventDefault();

                return false;
            }

            /*
            |--------------------------------------------------------------------------
            | Allow Browser Validation First
            |--------------------------------------------------------------------------
            */

            if (!forumForm.checkValidity()) {

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | Lock Form
            |--------------------------------------------------------------------------
            */

            isSubmitting = true;

            submitButton.disabled = true;

            submitButton.innerHTML = `
                <span class="inline-flex items-center gap-2">

                    <svg
                        class="h-4 w-4 animate-spin"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24">

                        <circle
                            class="opacity-25"
                            cx="12"
                            cy="12"
                            r="10"
                            stroke="currentColor"
                            stroke-width="4">
                        </circle>

                        <path
                            class="opacity-75"
                            fill="currentColor"
                            d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                        </path>

                    </svg>

                    Publishing...

                </span>
            `;

        });

        /*
        |--------------------------------------------------------------------------
        | Reset Lock When Browser Restores Page From Back/Forward Cache
        |--------------------------------------------------------------------------
        */

        window.addEventListener('pageshow', function() {

            isSubmitting = false;

            submitButton.disabled = false;

            submitButton.textContent = 'Publish';

        });

    });
</script>
