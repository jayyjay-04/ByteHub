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

        <!-- ============================================================= -->
        <!-- SEARCH BAR + CREATE POST -->
        <!-- ============================================================= -->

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
                        class="h-full min-w-0 flex-1 border-0 bg-transparent px-1 text-xs placeholder:text-gray-400 focus:outline-none focus:ring-0 sm:text-sm">

                </div>

            </form>


            <!-- CREATE POST -->

            <button id="createPostBtn" type="button"
                class="flex h-10 shrink-0 items-center justify-center gap-1.5 rounded-xl bg-[#123f5e] px-3 text-xs font-medium text-white shadow-md transition hover:bg-[#0f3650] sm:gap-2 sm:px-6 sm:text-sm">

                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />

                </svg>

                <span class="hidden whitespace-nowrap xs:inline sm:inline">
                    Create a post
                </span>

                <span class="whitespace-nowrap xs:hidden sm:hidden">
                    Post
                </span>

            </button>

        </div>

        <!-- ============================================================= -->
        <!-- USEFUL LINKS -->
        <!-- ============================================================= -->

        <div class="mb-5 w-full overflow-hidden rounded-xl border border-[#cfd9e5] bg-white shadow-md">

            <!-- ============================================================= -->
            <!-- USEFUL LINKS HEADER -->
            <!-- ============================================================= -->

            <div class="flex flex-col gap-3 bg-[#f7fafc] px-3 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-5">

                <!-- LEFT SIDE -->

                <button id="usefulLinksToggle" type="button" aria-expanded="false" aria-controls="usefulLinksContent"
                    class="flex min-w-0 flex-1 items-center gap-2.5 text-left sm:gap-3">

                    <!-- ICON -->

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#e8f0f6] text-[#123f5e]">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.828 10.172a4 4 0 010 5.656l-3 3a4 4 0 01-5.656-5.656l1.5-1.5m3.5-3.5l3-3a4 4 0 015.656 5.656l-1.5 1.5" />

                        </svg>

                    </div>

                    <!-- TITLE -->

                    <div class="min-w-0 flex-1">

                        <div class="flex flex-wrap items-center gap-2">

                            <h2 class="text-sm font-bold text-gray-800 sm:text-base">

                                Useful Links

                            </h2>

                            <span
                                class="rounded-full bg-[#123f5e] px-2 py-0.5 text-[8px] font-semibold uppercase tracking-wide text-white sm:text-[9px]">

                                Pinned

                            </span>

                            @if ($usefulLinks->isNotEmpty())
                                <span class="text-[9px] font-medium text-gray-400 sm:text-[10px]">

                                    {{ $usefulLinks->count() }}
                                    {{ $usefulLinks->count() === 1 ? 'link' : 'links' }}

                                </span>
                            @endif

                        </div>

                        <p class="mt-1 text-[10px] leading-4 text-gray-500 sm:text-xs">

                            Helpful websites, downloads, documentation,
                            and resources.

                        </p>

                    </div>

                    <!-- CHEVRON -->

                    <div
                        class="ml-auto flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-[#123f5e] transition hover:bg-[#e8f0f6]">

                        <svg id="usefulLinksChevron" xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4 transition-transform duration-300" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />

                        </svg>

                    </div>

                </button>


                <!-- ============================================================= -->
                <!-- RIGHT SIDE -->
                <!-- ============================================================= -->

                <div class="flex w-full items-center gap-2 sm:w-auto">

                    <!-- VIEW LINKS BUTTON -->

                    <button id="usefulLinksViewButton" type="button"
                        class="inline-flex h-9 flex-1 items-center justify-center rounded-lg border border-[#123f5e] bg-white px-3 text-[10px] font-medium text-[#123f5e] transition hover:bg-[#eef4f8] sm:flex-none sm:text-xs">

                        <span id="usefulLinksButtonText">
                            View Links
                        </span>

                    </button>


                    <!-- ADD LINK -->

                    @if ($canManageUsefulLinks)
                        <button type="button" onclick="openAddUsefulLinkModal()"
                            class="inline-flex h-9 flex-1 items-center justify-center gap-1.5 rounded-lg bg-[#123f5e] px-3 text-[10px] font-medium text-white transition hover:bg-[#0f3650] sm:flex-none sm:text-xs">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />

                            </svg>

                            Add Link

                        </button>
                    @endif

                </div>

            </div>


            <!-- ============================================================= -->
            <!-- COLLAPSIBLE CONTENT -->
            <!-- ============================================================= -->

            <div id="usefulLinksContent" class="hidden border-t border-gray-200">

                @if ($usefulLinks->isNotEmpty())

                    <!-- ============================================================= -->
                    <!-- SCROLLABLE LINK LIST -->
                    <!-- ============================================================= -->

                    <div id="usefulLinksList" class="divide-y divide-gray-100">

                        @foreach ($usefulLinks as $usefulLink)
                            <div
                                class="flex w-full min-w-0 flex-col gap-3 px-3 py-4 transition hover:bg-gray-50 sm:px-5 lg:flex-row lg:items-center lg:justify-between">

                                <!-- ============================================================= -->
                                <!-- LINK INFORMATION -->
                                <!-- ============================================================= -->

                                <div class="min-w-0 flex-1">

                                    <div class="flex min-w-0 items-start gap-2.5">

                                        <!-- LINK ICON -->

                                        <div
                                            class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-gray-100 text-[#123f5e]">

                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M10 13a5 5 0 007.07 0l2-2a5 5 0 00-7.07-7.07l-1.15 1.15M14 11a5 5 0 00-7.07 0l-2 2A5 5 0 0012 20.07l1.15-1.15" />

                                            </svg>

                                        </div>


                                        <!-- LINK TEXT -->

                                        <div class="min-w-0 flex-1">

                                            <!-- TITLE -->

                                            <h3
                                                class="break-words text-xs font-semibold leading-5 text-gray-800 sm:text-sm">

                                                {{ $usefulLink->title }}

                                            </h3>


                                            <!-- DESCRIPTION -->

                                            @if ($usefulLink->description)
                                                <p
                                                    class="mt-1 break-words text-[10px] leading-4 text-gray-500 sm:text-xs sm:leading-5">

                                                    {{ $usefulLink->description }}

                                                </p>
                                            @endif


                                            <!-- URL -->

                                            <p
                                                class="mt-1 max-w-full break-all text-[9px] leading-4 text-gray-400 sm:text-[10px]">

                                                {{ $usefulLink->url }}

                                            </p>

                                        </div>

                                    </div>

                                </div>


                                <!-- ============================================================= -->
                                <!-- ACTIONS -->
                                <!-- ============================================================= -->

                                @if ($canManageUsefulLinks)
                                    <div
                                        class="grid w-full grid-cols-3 gap-2 pl-[38px]
                                       lg:flex lg:w-auto lg:shrink-0 lg:items-center lg:gap-2 lg:pl-0">

                                        <!-- OPEN -->

                                        <a href="{{ $usefulLink->url }}" target="_blank" rel="noopener noreferrer"
                                            class="inline-flex h-9 min-w-0 items-center justify-center rounded-lg bg-[#123f5e] px-2 text-[10px] font-medium text-white transition hover:bg-[#0f3650] sm:px-3 sm:text-xs lg:w-auto">

                                            Open

                                        </a>


                                        <!-- EDIT -->

                                        <button type="button"
                                            onclick='openEditUsefulLinkModal(
                                        @json($usefulLink->id),
                                        @json($usefulLink->title),
                                        @json($usefulLink->description),
                                        @json($usefulLink->url)
                                    )'
                                            class="inline-flex h-9 min-w-0 items-center justify-center rounded-lg border border-gray-300 bg-white px-2 text-[10px] font-medium text-gray-600 transition hover:bg-gray-100 sm:px-3 sm:text-xs lg:w-auto">

                                            Edit

                                        </button>


                                        <!-- DELETE -->

                                        <button type="button"
                                            onclick='openDeleteUsefulLinkModal(
                                        @json($usefulLink->id),
                                        @json($usefulLink->title)
                                    )'
                                            class="inline-flex h-9 min-w-0 items-center justify-center rounded-lg border border-red-200 bg-red-50 px-2 text-[10px] font-medium text-red-600 transition hover:bg-red-100 sm:px-3 sm:text-xs lg:w-auto">

                                            Delete

                                        </button>

                                    </div>
                                @else
                                    <!-- MEMBER OPEN BUTTON -->

                                    <div class="w-full pl-[38px] lg:w-auto lg:shrink-0 lg:pl-0">

                                        <a href="{{ $usefulLink->url }}" target="_blank" rel="noopener noreferrer"
                                            class="inline-flex h-9 w-full items-center justify-center rounded-lg bg-[#123f5e] px-4 text-[10px] font-medium text-white transition hover:bg-[#0f3650] sm:text-xs lg:w-auto">

                                            Open Link

                                        </a>

                                    </div>
                                @endif

                            </div>
                        @endforeach

                    </div>
                @else
                    <!-- ============================================================= -->
                    <!-- EMPTY STATE -->
                    <!-- ============================================================= -->

                    <div class="px-4 py-8 text-center sm:px-5">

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
        <!-- ============================================================= -->
        <!-- ADD USEFUL LINK MODAL -->
        <!-- ============================================================= -->

        <div id="addUsefulLinkModal"
            class="fixed inset-0 z-[70] hidden items-center justify-center overflow-y-auto bg-black/50 p-3 sm:p-4">

            <div class="my-auto w-full max-w-md overflow-hidden rounded-xl bg-white shadow-xl">

                <!-- HEADER -->

                <div class="flex items-start justify-between gap-3 border-b px-4 py-4 sm:px-5">

                    <div class="min-w-0 flex-1">

                        <h2 class="text-base font-bold text-gray-800">

                            Add Useful Link

                        </h2>

                        <p class="mt-0.5 text-[11px] leading-4 text-gray-500">

                            Add a resource that members can easily access.

                        </p>

                    </div>

                    <button type="button" onclick="closeAddUsefulLinkModal()"
                        class="shrink-0 text-2xl leading-none text-gray-400 transition hover:text-gray-600">

                        ×

                    </button>

                </div>


                <!-- FORM -->

                <form method="POST" action="{{ route('forums.useful-links.store') }}">

                    @csrf

                    <div class="space-y-4 px-4 py-4 sm:px-5 sm:py-5">

                        <!-- TITLE -->

                        <div>

                            <label for="usefulLinkTitle" class="mb-1 block text-xs font-medium text-gray-700">

                                Title

                            </label>

                            <input id="usefulLinkTitle" type="text" name="title" required maxlength="100"
                                placeholder="Visual Studio Code"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                        </div>


                        <!-- DESCRIPTION -->

                        <div>

                            <label for="usefulLinkDescription" class="mb-1 block text-xs font-medium text-gray-700">

                                Description

                            </label>

                            <textarea id="usefulLinkDescription" name="description" rows="3" maxlength="500"
                                placeholder="Official download page for Visual Studio Code."
                                class="w-full resize-none rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]"></textarea>

                        </div>


                        <!-- URL -->

                        <div>

                            <label for="usefulLinkUrl" class="mb-1 block text-xs font-medium text-gray-700">

                                URL

                            </label>

                            <input id="usefulLinkUrl" type="url" name="url" required maxlength="2048"
                                placeholder="https://code.visualstudio.com/download"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                        </div>

                    </div>


                    <!-- FOOTER -->

                    <div
                        class="flex flex-col-reverse gap-2 border-t bg-gray-50 px-4 py-4 sm:flex-row sm:justify-end sm:px-5">

                        <button type="button" onclick="closeAddUsefulLinkModal()"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-xs font-medium text-gray-600 transition hover:bg-gray-100 sm:w-auto sm:py-2">

                            Cancel

                        </button>

                        <button type="submit"
                            class="w-full rounded-lg bg-[#123f5e] px-4 py-2.5 text-xs font-medium text-white transition hover:bg-[#0f3650] sm:w-auto sm:py-2">

                            Add Link

                        </button>

                    </div>

                </form>

            </div>

        </div>


        <!-- ============================================================= -->
        <!-- EDIT USEFUL LINK MODAL -->
        <!-- ============================================================= -->

        <div id="editUsefulLinkModal"
            class="fixed inset-0 z-[70] hidden items-center justify-center overflow-y-auto bg-black/50 p-3 sm:p-4">

            <div class="my-auto w-full max-w-md overflow-hidden rounded-xl bg-white shadow-xl">

                <!-- HEADER -->

                <div class="flex items-start justify-between gap-3 border-b px-4 py-4 sm:px-5">

                    <div class="min-w-0 flex-1">

                        <h2 class="text-base font-bold text-gray-800">

                            Edit Useful Link

                        </h2>

                        <p class="mt-0.5 text-[11px] leading-4 text-gray-500">

                            Update the link information.

                        </p>

                    </div>

                    <button type="button" onclick="closeEditUsefulLinkModal()"
                        class="shrink-0 text-2xl leading-none text-gray-400 transition hover:text-gray-600">

                        ×

                    </button>

                </div>


                <!-- FORM -->

                <form id="editUsefulLinkForm" method="POST">

                    @csrf

                    @method('PUT')

                    <div class="space-y-4 px-4 py-4 sm:px-5 sm:py-5">

                        <!-- TITLE -->

                        <div>

                            <label for="editUsefulLinkTitle" class="mb-1 block text-xs font-medium text-gray-700">

                                Title

                            </label>

                            <input id="editUsefulLinkTitle" type="text" name="title" required maxlength="100"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                        </div>


                        <!-- DESCRIPTION -->

                        <div>

                            <label for="editUsefulLinkDescription" class="mb-1 block text-xs font-medium text-gray-700">

                                Description

                            </label>

                            <textarea id="editUsefulLinkDescription" name="description" rows="3" maxlength="500"
                                class="w-full resize-none rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]"></textarea>

                        </div>


                        <!-- URL -->

                        <div>

                            <label for="editUsefulLinkUrl" class="mb-1 block text-xs font-medium text-gray-700">

                                URL

                            </label>

                            <input id="editUsefulLinkUrl" type="url" name="url" required maxlength="2048"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                        </div>

                    </div>


                    <!-- FOOTER -->

                    <div
                        class="flex flex-col-reverse gap-2 border-t bg-gray-50 px-4 py-4 sm:flex-row sm:justify-end sm:px-5">

                        <button type="button" onclick="closeEditUsefulLinkModal()"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-xs font-medium text-gray-600 transition hover:bg-gray-100 sm:w-auto sm:py-2">

                            Cancel

                        </button>

                        <button type="submit"
                            class="w-full rounded-lg bg-[#123f5e] px-4 py-2.5 text-xs font-medium text-white transition hover:bg-[#0f3650] sm:w-auto sm:py-2">

                            Save Changes

                        </button>

                    </div>

                </form>

            </div>

        </div>


        <!-- ============================================================= -->
        <!-- DELETE USEFUL LINK MODAL -->
        <!-- ============================================================= -->

        <div id="deleteUsefulLinkModal"
            class="fixed inset-0 z-[70] hidden items-center justify-center overflow-y-auto bg-black/50 p-3 sm:p-4">

            <div class="my-auto w-full max-w-sm overflow-hidden rounded-xl bg-white shadow-xl">

                <!-- CONTENT -->

                <div class="px-4 py-5 sm:px-5">

                    <h2 class="text-base font-bold text-gray-800">

                        Delete Useful Link

                    </h2>

                    <p class="mt-2 break-words text-xs leading-5 text-gray-500">

                        Are you sure you want to delete

                        <span id="deleteUsefulLinkTitle" class="font-semibold text-gray-700">
                        </span>?

                    </p>

                </div>


                <!-- FORM -->

                <form id="deleteUsefulLinkForm" method="POST">

                    @csrf

                    @method('DELETE')

                    <div
                        class="flex flex-col-reverse gap-2 border-t bg-gray-50 px-4 py-4 sm:flex-row sm:justify-end sm:px-5">

                        <button type="button" onclick="closeDeleteUsefulLinkModal()"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-xs font-medium text-gray-600 transition hover:bg-gray-100 sm:w-auto sm:py-2">

                            Cancel

                        </button>

                        <button type="submit"
                            class="w-full rounded-lg bg-red-600 px-4 py-2.5 text-xs font-medium text-white transition hover:bg-red-700 sm:w-auto sm:py-2">

                            Delete

                        </button>

                    </div>

                </form>

            </div>

        </div>
    @endif


    <!-- ============================================================= -->
    <!-- SCRIPTS -->
    <!-- ============================================================= -->

    @push('scripts')

        @include('member.forums.scripts.forum-js')


        <!-- ============================================================= -->
        <!-- USEFUL LINKS COLLAPSE -->
        <!-- ============================================================= -->

        <script>
            document.addEventListener(
                'DOMContentLoaded',
                function() {

                    const toggleButton =
                        document.getElementById(
                            'usefulLinksToggle'
                        );

                    const viewButton =
                        document.getElementById(
                            'usefulLinksViewButton'
                        );

                    const content =
                        document.getElementById(
                            'usefulLinksContent'
                        );

                    const chevron =
                        document.getElementById(
                            'usefulLinksChevron'
                        );

                    const buttonText =
                        document.getElementById(
                            'usefulLinksButtonText'
                        );

                    /*
                    |--------------------------------------------------------------------------
                    | Required Elements
                    |--------------------------------------------------------------------------
                    */

                    if (
                        !toggleButton ||
                        !viewButton ||
                        !content ||
                        !chevron ||
                        !buttonText
                    ) {

                        return;

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Set Useful Links State
                    |--------------------------------------------------------------------------
                    */

                    function setUsefulLinksOpen(
                        shouldOpen
                    ) {

                        if (shouldOpen) {

                            /*
                            |--------------------------------------------------------------------------
                            | Show Links
                            |--------------------------------------------------------------------------
                            */

                            content.classList.remove(
                                'hidden'
                            );

                            /*
                            |--------------------------------------------------------------------------
                            | Rotate Arrow
                            |--------------------------------------------------------------------------
                            */

                            chevron.classList.add(
                                'rotate-180'
                            );

                            /*
                            |--------------------------------------------------------------------------
                            | Update Button
                            |--------------------------------------------------------------------------
                            */

                            buttonText.textContent =
                                'Hide Links';

                            /*
                            |--------------------------------------------------------------------------
                            | Accessibility
                            |--------------------------------------------------------------------------
                            */

                            toggleButton.setAttribute(
                                'aria-expanded',
                                'true'
                            );

                        } else {

                            /*
                            |--------------------------------------------------------------------------
                            | Hide Links
                            |--------------------------------------------------------------------------
                            */

                            content.classList.add(
                                'hidden'
                            );

                            /*
                            |--------------------------------------------------------------------------
                            | Reset Arrow
                            |--------------------------------------------------------------------------
                            */

                            chevron.classList.remove(
                                'rotate-180'
                            );

                            /*
                            |--------------------------------------------------------------------------
                            | Update Button
                            |--------------------------------------------------------------------------
                            */

                            buttonText.textContent =
                                'View Links';

                            /*
                            |--------------------------------------------------------------------------
                            | Accessibility
                            |--------------------------------------------------------------------------
                            */

                            toggleButton.setAttribute(
                                'aria-expanded',
                                'false'
                            );

                        }

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Toggle
                    |--------------------------------------------------------------------------
                    */

                    function toggleUsefulLinks() {

                        const currentlyHidden =
                            content.classList.contains(
                                'hidden'
                            );

                        setUsefulLinksOpen(
                            currentlyHidden
                        );

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Header Click
                    |--------------------------------------------------------------------------
                    */

                    toggleButton.addEventListener(
                        'click',
                        toggleUsefulLinks
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | View / Hide Button
                    |--------------------------------------------------------------------------
                    */

                    viewButton.addEventListener(
                        'click',
                        toggleUsefulLinks
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | Start Collapsed
                    |--------------------------------------------------------------------------
                    */

                    setUsefulLinksOpen(
                        false
                    );

                }
            );
        </script>


        @if ($canManageUsefulLinks)
            <script>
                /*
                                                                            |--------------------------------------------------------------------------
                                                                            | Show Useful Link Modal
                                                                            |--------------------------------------------------------------------------
                                                                            */

                function showUsefulLinkModal(id) {

                    const modal =
                        document.getElementById(id);

                    if (!modal) {

                        return;

                    }

                    modal.classList.remove(
                        'hidden'
                    );

                    modal.classList.add(
                        'flex'
                    );

                    document.body.classList.add(
                        'overflow-hidden'
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | Hide Useful Link Modal
                |--------------------------------------------------------------------------
                */

                function hideUsefulLinkModal(id) {

                    const modal =
                        document.getElementById(id);

                    if (!modal) {

                        return;

                    }

                    modal.classList.remove(
                        'flex'
                    );

                    modal.classList.add(
                        'hidden'
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | Restore Body Scrolling
                    |--------------------------------------------------------------------------
                    |
                    | Only restore scrolling when no Useful Link modal remains open.
                    |
                    */

                    const usefulLinkModals = [
                        'addUsefulLinkModal',
                        'editUsefulLinkModal',
                        'deleteUsefulLinkModal',
                    ];

                    const anotherModalIsOpen =
                        usefulLinkModals.some(
                            function(modalId) {

                                const currentModal =
                                    document.getElementById(
                                        modalId
                                    );

                                return (
                                    currentModal &&
                                    !currentModal.classList.contains(
                                        'hidden'
                                    )
                                );

                            }
                        );

                    if (!anotherModalIsOpen) {

                        document.body.classList.remove(
                            'overflow-hidden'
                        );

                    }

                }


                /*
                |--------------------------------------------------------------------------
                | Add Useful Link
                |--------------------------------------------------------------------------
                */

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


                /*
                |--------------------------------------------------------------------------
                | Edit Useful Link
                |--------------------------------------------------------------------------
                */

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

                    const titleInput =
                        document.getElementById(
                            'editUsefulLinkTitle'
                        );

                    const descriptionInput =
                        document.getElementById(
                            'editUsefulLinkDescription'
                        );

                    const urlInput =
                        document.getElementById(
                            'editUsefulLinkUrl'
                        );

                    if (
                        !form ||
                        !titleInput ||
                        !descriptionInput ||
                        !urlInput
                    ) {

                        return;

                    }

                    titleInput.value =
                        title || '';

                    descriptionInput.value =
                        description || '';

                    urlInput.value =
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


                /*
                |--------------------------------------------------------------------------
                | Delete Useful Link
                |--------------------------------------------------------------------------
                */

                function openDeleteUsefulLinkModal(
                    id,
                    title
                ) {

                    const titleElement =
                        document.getElementById(
                            'deleteUsefulLinkTitle'
                        );

                    const form =
                        document.getElementById(
                            'deleteUsefulLinkForm'
                        );

                    if (
                        !titleElement ||
                        !form
                    ) {

                        return;

                    }

                    titleElement.textContent =
                        title || 'this link';

                    form.action =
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


                /*
                |--------------------------------------------------------------------------
                | Close Modal When Backdrop Is Clicked
                |--------------------------------------------------------------------------
                */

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
                                    document.getElementById(
                                        id
                                    );

                                if (
                                    modal &&
                                    event.target === modal
                                ) {

                                    hideUsefulLinkModal(
                                        id
                                    );

                                }

                            }
                        );

                    }
                );


                /*
                |--------------------------------------------------------------------------
                | Escape Key
                |--------------------------------------------------------------------------
                */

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
