@extends('layouts.member')

@section('title', 'Forums')

@section('content')

    <x-alert-error />

    <x-alert-success />

    @php
        $canManageUsefulLinks = auth()->check() && in_array(auth()->user()->role, ['admin', 'officer'], true);
    @endphp

    <div id="forumScrollContainer"
        class="mx-auto h-[calc(100vh-120px)] w-full max-w-6xl overflow-y-auto overflow-x-hidden px-1 py-2 sm:px-2">

        <!-- SEARCH BAR + CREATE POST -->

        <div class="mb-4 flex w-full min-w-0 items-stretch gap-2 sm:mb-5 sm:gap-3">

            <!-- SEARCH -->

            <form method="GET" action="{{ route('forums.index') }}" class="min-w-0 flex-1">

                <div
                    class="flex h-10 w-full items-center overflow-hidden rounded-xl border border-[#cfd9e5] bg-white shadow-md">

                    <div class="shrink-0 px-3 text-[#123f5e] sm:px-4">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35m1.35-5.15a7 7 0 11-14 0a7 7 0 0114 0z" />

                        </svg>

                    </div>

                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Find a topic"
                        class="h-full min-w-0 flex-1 border-0 bg-transparent px-1 text-xs focus:outline-none focus:ring-0 placeholder:text-gray-400 sm:text-sm">

                </div>

            </form>

            <!-- CREATE POST -->

            <button id="createPostBtn" type="button"
                class="flex h-10 shrink-0 items-center justify-center gap-1.5 rounded-xl bg-[#123f5e] px-3 text-xs font-medium text-white shadow-md transition hover:bg-[#0f3650] sm:gap-2 sm:px-6 sm:text-sm">

                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />

                </svg>

                <span class="whitespace-nowrap">
                    Create a post
                </span>

            </button>

        </div>

        <!-- ============================================================= -->
        <!-- USEFUL LINKS -->
        <!-- ============================================================= -->

        <div class="mb-5 overflow-hidden rounded-xl border border-[#cfd9e5] bg-white shadow-md">

            <!-- HEADER -->

            <div class="flex items-center justify-between gap-3 border-b border-gray-200 bg-[#f7fafc] px-4 py-3 sm:px-5">

                <div class="flex min-w-0 items-center gap-3">

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#e8f0f6] text-[#123f5e]">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.828 10.172a4 4 0 010 5.656l-3 3a4 4 0 01-5.656-5.656l1.5-1.5m3.5-3.5l3-3a4 4 0 015.656 5.656l-1.5 1.5" />

                        </svg>

                    </div>

                    <div class="min-w-0">

                        <div class="flex items-center gap-2">

                            <h2 class="text-sm font-bold text-gray-800 sm:text-base">
                                Useful Links
                            </h2>

                            <span
                                class="rounded-full bg-[#123f5e] px-2 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-white">

                                Pinned

                            </span>

                        </div>

                        <p class="mt-0.5 text-[10px] text-gray-500 sm:text-xs">
                            Helpful websites, downloads, documentation, and resources.
                        </p>

                    </div>

                </div>

                @if ($canManageUsefulLinks)
                    <button type="button" onclick="openAddUsefulLinkModal()"
                        class="flex shrink-0 items-center gap-1.5 rounded-lg bg-[#123f5e] px-3 py-2 text-[10px] font-medium text-white transition hover:bg-[#0f3650] sm:text-xs">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />

                        </svg>

                        Add Link

                    </button>
                @endif

            </div>

            <!-- LINKS -->

            @if ($usefulLinks->isNotEmpty())

                <div class="divide-y divide-gray-100">

                    @foreach ($usefulLinks as $usefulLink)
                        <div
                            class="flex flex-col gap-3 px-4 py-3 transition hover:bg-gray-50 sm:flex-row sm:items-center sm:justify-between sm:px-5">

                            <div class="min-w-0 flex-1">

                                <div class="flex items-start gap-2">

                                    <div
                                        class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-gray-100 text-[#123f5e]">

                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 13a5 5 0 007.07 0l2-2a5 5 0 00-7.07-7.07l-1.15 1.15M14 11a5 5 0 00-7.07 0l-2 2A5 5 0 0012 20.07l1.15-1.15" />

                                        </svg>

                                    </div>

                                    <div class="min-w-0">

                                        <h3 class="truncate text-xs font-semibold text-gray-800 sm:text-sm">

                                            {{ $usefulLink->title }}

                                        </h3>

                                        @if ($usefulLink->description)
                                            <p class="mt-1 text-[10px] leading-4 text-gray-500 sm:text-xs">

                                                {{ $usefulLink->description }}

                                            </p>
                                        @endif

                                        <p class="mt-1 max-w-full truncate text-[9px] text-gray-400 sm:text-[10px]">

                                            {{ $usefulLink->url }}

                                        </p>

                                    </div>

                                </div>

                            </div>

                            <div class="flex shrink-0 items-center gap-2 pl-9 sm:pl-0">

                                <a href="{{ $usefulLink->url }}" target="_blank" rel="noopener noreferrer"
                                    class="rounded-lg bg-[#123f5e] px-3 py-1.5 text-[10px] font-medium text-white transition hover:bg-[#0f3650] sm:text-xs">

                                    Open

                                </a>

                                @if ($canManageUsefulLinks)
                                    <button type="button"
                                        onclick='openEditUsefulLinkModal(
                                            @json($usefulLink->id),
                                            @json($usefulLink->title),
                                            @json($usefulLink->description),
                                            @json($usefulLink->url)
                                        )'
                                        class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-[10px] font-medium text-gray-600 transition hover:bg-gray-100 sm:text-xs">

                                        Edit

                                    </button>

                                    <button type="button"
                                        onclick='openDeleteUsefulLinkModal(
                                            @json($usefulLink->id),
                                            @json($usefulLink->title)
                                        )'
                                        class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-[10px] font-medium text-red-600 transition hover:bg-red-100 sm:text-xs">

                                        Delete

                                    </button>
                                @endif

                            </div>

                        </div>
                    @endforeach

                </div>
            @else
                <div class="px-5 py-7 text-center">

                    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-8 w-8 text-gray-300" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.828 10.172a4 4 0 010 5.656l-3 3a4 4 0 01-5.656-5.656l1.5-1.5m3.5-3.5l3-3a4 4 0 015.656 5.656l-1.5 1.5" />

                    </svg>

                    <p class="mt-2 text-xs font-medium text-gray-500">
                        No useful links have been added yet.
                    </p>

                    @if ($canManageUsefulLinks)
                        <button type="button" onclick="openAddUsefulLinkModal()"
                            class="mt-3 text-xs font-medium text-[#123f5e] hover:underline">

                            Add the first useful link

                        </button>
                    @endif

                </div>

            @endif

        </div>

        <!-- ============================================================= -->
        <!-- FORUM FEED -->
        <!-- ============================================================= -->

        @include('member.forums.partials.forum-feed')

    </div>

    <!-- ============================================================= -->
    <!-- EXISTING FORUM MODALS -->
    <!-- ============================================================= -->

    @include('member.forums.partials.create-post')

    @include('member.forums.partials.edit-post-modal')

    @include('member.forums.partials.report-modal')

    @include('member.forums.partials.delete-post-modal')

    <!-- ============================================================= -->
    <!-- USEFUL LINK MODALS -->
    <!-- ============================================================= -->

    @if ($canManageUsefulLinks)
        <!-- ADD LINK MODAL -->

        <div id="addUsefulLinkModal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/50 p-4">

            <div class="w-full max-w-md overflow-hidden rounded-xl bg-white shadow-xl">

                <div class="flex items-center justify-between border-b px-5 py-4">

                    <div>

                        <h2 class="text-base font-bold text-gray-800">

                            Add Useful Link

                        </h2>

                        <p class="mt-0.5 text-[11px] text-gray-500">

                            Add a resource that members can easily access.

                        </p>

                    </div>

                    <button type="button" onclick="closeAddUsefulLinkModal()"
                        class="text-2xl leading-none text-gray-400 hover:text-gray-600">

                        ×

                    </button>

                </div>

                <form method="POST" action="{{ route('forums.useful-links.store') }}">

                    @csrf

                    <div class="space-y-4 px-5 py-5">

                        <div>

                            <label for="usefulLinkTitle" class="mb-1 block text-xs font-medium text-gray-700">

                                Title

                            </label>

                            <input id="usefulLinkTitle" type="text" name="title" required maxlength="100"
                                placeholder="Visual Studio Code"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                        </div>

                        <div>

                            <label for="usefulLinkDescription" class="mb-1 block text-xs font-medium text-gray-700">

                                Description

                            </label>

                            <textarea id="usefulLinkDescription" name="description" rows="3" maxlength="500"
                                placeholder="Official download page for Visual Studio Code."
                                class="w-full resize-none rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]"></textarea>

                        </div>

                        <div>

                            <label for="usefulLinkUrl" class="mb-1 block text-xs font-medium text-gray-700">

                                URL

                            </label>

                            <input id="usefulLinkUrl" type="url" name="url" required maxlength="2048"
                                placeholder="https://code.visualstudio.com/download"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                        </div>

                    </div>

                    <div class="flex justify-end gap-2 border-t bg-gray-50 px-5 py-4">

                        <button type="button" onclick="closeAddUsefulLinkModal()"
                            class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-xs font-medium text-gray-600 hover:bg-gray-100">

                            Cancel

                        </button>

                        <button type="submit"
                            class="rounded-lg bg-[#123f5e] px-4 py-2 text-xs font-medium text-white hover:bg-[#0f3650]">

                            Add Link

                        </button>

                    </div>

                </form>

            </div>

        </div>

        <!-- EDIT LINK MODAL -->

        <div id="editUsefulLinkModal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/50 p-4">

            <div class="w-full max-w-md overflow-hidden rounded-xl bg-white shadow-xl">

                <div class="flex items-center justify-between border-b px-5 py-4">

                    <div>

                        <h2 class="text-base font-bold text-gray-800">

                            Edit Useful Link

                        </h2>

                        <p class="mt-0.5 text-[11px] text-gray-500">

                            Update the link information.

                        </p>

                    </div>

                    <button type="button" onclick="closeEditUsefulLinkModal()"
                        class="text-2xl leading-none text-gray-400 hover:text-gray-600">

                        ×

                    </button>

                </div>

                <form id="editUsefulLinkForm" method="POST">

                    @csrf

                    @method('PUT')

                    <div class="space-y-4 px-5 py-5">

                        <div>

                            <label for="editUsefulLinkTitle" class="mb-1 block text-xs font-medium text-gray-700">

                                Title

                            </label>

                            <input id="editUsefulLinkTitle" type="text" name="title" required maxlength="100"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                        </div>

                        <div>

                            <label for="editUsefulLinkDescription" class="mb-1 block text-xs font-medium text-gray-700">

                                Description

                            </label>

                            <textarea id="editUsefulLinkDescription" name="description" rows="3" maxlength="500"
                                class="w-full resize-none rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]"></textarea>

                        </div>

                        <div>

                            <label for="editUsefulLinkUrl" class="mb-1 block text-xs font-medium text-gray-700">

                                URL

                            </label>

                            <input id="editUsefulLinkUrl" type="url" name="url" required maxlength="2048"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                        </div>

                    </div>

                    <div class="flex justify-end gap-2 border-t bg-gray-50 px-5 py-4">

                        <button type="button" onclick="closeEditUsefulLinkModal()"
                            class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-xs font-medium text-gray-600 hover:bg-gray-100">

                            Cancel

                        </button>

                        <button type="submit"
                            class="rounded-lg bg-[#123f5e] px-4 py-2 text-xs font-medium text-white hover:bg-[#0f3650]">

                            Save Changes

                        </button>

                    </div>

                </form>

            </div>

        </div>

        <!-- DELETE LINK MODAL -->

        <div id="deleteUsefulLinkModal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/50 p-4">

            <div class="w-full max-w-sm overflow-hidden rounded-xl bg-white shadow-xl">

                <div class="px-5 py-5">

                    <h2 class="text-base font-bold text-gray-800">

                        Delete Useful Link

                    </h2>

                    <p class="mt-2 text-xs leading-5 text-gray-500">

                        Are you sure you want to delete
                        <span id="deleteUsefulLinkTitle" class="font-semibold text-gray-700"></span>?

                    </p>

                </div>

                <form id="deleteUsefulLinkForm" method="POST">

                    @csrf

                    @method('DELETE')

                    <div class="flex justify-end gap-2 border-t bg-gray-50 px-5 py-4">

                        <button type="button" onclick="closeDeleteUsefulLinkModal()"
                            class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-xs font-medium text-gray-600 hover:bg-gray-100">

                            Cancel

                        </button>

                        <button type="submit"
                            class="rounded-lg bg-red-600 px-4 py-2 text-xs font-medium text-white hover:bg-red-700">

                            Delete

                        </button>

                    </div>

                </form>

            </div>

        </div>
    @endif

    @push('scripts')

        @include('member.forums.scripts.forum-js')

        @if ($canManageUsefulLinks)
            <script>
                function showUsefulLinkModal(id) {

                    const modal =
                        document.getElementById(id);

                    if (!modal) {
                        return;
                    }

                    modal.classList.remove('hidden');
                    modal.classList.add('flex');

                    document.body.classList.add(
                        'overflow-hidden'
                    );
                }

                function hideUsefulLinkModal(id) {

                    const modal =
                        document.getElementById(id);

                    if (!modal) {
                        return;
                    }

                    modal.classList.remove('flex');
                    modal.classList.add('hidden');

                    document.body.classList.remove(
                        'overflow-hidden'
                    );
                }

                function openAddUsefulLinkModal() {

                    showUsefulLinkModal(
                        'addUsefulLinkModal'
                    );
                }

                function closeAddUsefulLinkModal() {

                    hideUsefulLinkModal(
                        'addUsefulLinkModal'
                    );
                }

                function openEditUsefulLinkModal(
                    id,
                    title,
                    description,
                    url
                ) {

                    const form =
                        document.getElementById(
                            'editUsefulLinkForm'
                        );

                    document
                        .getElementById(
                            'editUsefulLinkTitle'
                        )
                        .value =
                        title || '';

                    document
                        .getElementById(
                            'editUsefulLinkDescription'
                        )
                        .value =
                        description || '';

                    document
                        .getElementById(
                            'editUsefulLinkUrl'
                        )
                        .value =
                        url || '';

                    form.action =
                        "{{ url('/forums/useful-links') }}/" +
                        id;

                    showUsefulLinkModal(
                        'editUsefulLinkModal'
                    );
                }

                function closeEditUsefulLinkModal() {

                    hideUsefulLinkModal(
                        'editUsefulLinkModal'
                    );
                }

                function openDeleteUsefulLinkModal(
                    id,
                    title
                ) {

                    document
                        .getElementById(
                            'deleteUsefulLinkTitle'
                        )
                        .textContent =
                        title || 'this link';

                    document
                        .getElementById(
                            'deleteUsefulLinkForm'
                        )
                        .action =
                        "{{ url('/forums/useful-links') }}/" +
                        id;

                    showUsefulLinkModal(
                        'deleteUsefulLinkModal'
                    );
                }

                function closeDeleteUsefulLinkModal() {

                    hideUsefulLinkModal(
                        'deleteUsefulLinkModal'
                    );
                }

                document.addEventListener(
                    'click',
                    function(event) {

                        [
                            'addUsefulLinkModal',
                            'editUsefulLinkModal',
                            'deleteUsefulLinkModal',
                        ].forEach(
                            function(id) {

                                const modal =
                                    document
                                    .getElementById(id);

                                if (
                                    modal &&
                                    event.target === modal
                                ) {

                                    hideUsefulLinkModal(id);
                                }
                            }
                        );
                    }
                );

                document.addEventListener(
                    'keydown',
                    function(event) {

                        if (
                            event.key !==
                            'Escape'
                        ) {
                            return;
                        }

                        closeAddUsefulLinkModal();
                        closeEditUsefulLinkModal();
                        closeDeleteUsefulLinkModal();
                    }
                );
            </script>
        @endif

    @endpush

@endsection
