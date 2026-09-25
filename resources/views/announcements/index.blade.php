@php
    use Illuminate\Support\Facades\Storage;
@endphp

@extends('layouts.member')

@section('title', 'Announcements')

@section('content')

    <div class="max-w-5xl mx-auto h-[calc(100vh-120px)] flex flex-col gap-5 overflow-y-auto overflow-x-hidden">

        <!-- HEADER -->

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">

            <div>

                <h1 class="text-2xl font-bold text-gray-900">

                    Announcements

                </h1>

                <p class="mt-1 text-sm text-gray-500">

                    Stay updated with the latest organization announcements.

                </p>

            </div>

        </div>


        <!-- FILTERS -->

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4">

            <div class="flex gap-8 text-sm font-medium overflow-x-auto">

                <a href="{{ route('announcements.index') }}"
                    class="whitespace-nowrap {{ !request('category') ? 'text-[#123f5e] border-b-2 border-[#123f5e] pb-2' : 'text-gray-500 hover:text-[#123f5e]' }}">

                    All

                </a>

                <a href="{{ route('announcements.index', ['category' => 'important']) }}"
                    class="whitespace-nowrap {{ request('category') === 'important' ? 'text-[#123f5e] border-b-2 border-[#123f5e] pb-2' : 'text-gray-500 hover:text-[#123f5e]' }}">

                    Important

                </a>

                <a href="{{ route('announcements.index', ['category' => 'event']) }}"
                    class="whitespace-nowrap {{ request('category') === 'event' ? 'text-[#123f5e] border-b-2 border-[#123f5e] pb-2' : 'text-gray-500 hover:text-[#123f5e]' }}">

                    Event

                </a>

                <a href="{{ route('announcements.index', ['category' => 'meeting']) }}"
                    class="whitespace-nowrap {{ request('category') === 'meeting' ? 'text-[#123f5e] border-b-2 border-[#123f5e] pb-2' : 'text-gray-500 hover:text-[#123f5e]' }}">

                    Meeting

                </a>

                <a href="{{ route('announcements.index', ['category' => 'fees']) }}"
                    class="whitespace-nowrap {{ request('category') === 'fees' ? 'text-[#123f5e] border-b-2 border-[#123f5e] pb-2' : 'text-gray-500 hover:text-[#123f5e]' }}">

                    Fees

                </a>

            </div>

        </div>


        <!-- ANNOUNCEMENTS -->

        <div class="space-y-4">

            @forelse($announcements as $announcement)

                @php

                    $badge = match ($announcement->category) {
                        'important' => 'bg-red-100 text-red-700',
                        'event' => 'bg-green-100 text-green-700',
                        'meeting' => 'bg-blue-100 text-blue-700',
                        'fees' => 'bg-yellow-100 text-yellow-700',
                        default => 'bg-gray-100 text-gray-700',
                    };

                    $author =
                        $announcement->creator?->role === 'admin'
                            ? trim(
                                ($announcement->creator?->adminProfile?->first_name ?? '') .
                                    ' ' .
                                    ($announcement->creator?->adminProfile?->last_name ?? ''),
                            )
                            : trim(
                                ($announcement->creator?->memberProfile?->first_name ??
                                    ($announcement->creator?->username ?? 'Unknown')) .
                                    ' ' .
                                    ($announcement->creator?->memberProfile?->last_name ?? ''),
                            );

                    $author = $author !== '' ? $author : 'Unknown';

                    $announcementImageUrl = $announcement->cover_photo
                        ? Storage::disk('public-bucket')->url($announcement->cover_photo)
                        : '';

                    $announcementAttachmentUrl = $announcement->attachment
                        ? Storage::disk('public-bucket')->url($announcement->attachment)
                        : '';
                @endphp


                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 hover:bg-gray-50 transition">

                    <div class="flex flex-col gap-4">


                        <!-- TOP -->

                        <div class="flex items-start justify-between gap-4">

                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-center gap-2">

                                    @if ($announcement->pinned)
                                        <span
                                            class="rounded-full bg-[#123f5e] px-2.5 py-1 text-[10px] font-semibold text-white">

                                            Pinned

                                        </span>
                                    @endif


                                    <span class="rounded-full px-2.5 py-1 text-[10px] font-medium {{ $badge }}">

                                        {{ ucfirst($announcement->category) }}

                                    </span>

                                </div>


                                <h3 class="mt-2 font-semibold text-gray-900 break-words">

                                    {{ $announcement->title }}

                                </h3>

                            </div>


                            <div class="shrink-0 text-right">

                                <p class="text-xs text-gray-400">

                                    {{ $announcement->created_at->diffForHumans() }}

                                </p>

                            </div>

                        </div>


                        <!-- BODY -->

                        <p class="text-sm leading-6 text-gray-600">

                            {{ Str::limit(strip_tags($announcement->body), 220) }}

                        </p>


                        <!-- BOTTOM -->

                        <div class="flex flex-wrap items-center justify-between gap-3 border-t pt-4">

                            <div class="flex flex-wrap items-center gap-3 text-xs text-gray-400">

                                <span>

                                    By {{ $author }}

                                </span>

                            </div>


                            @php
                                $meeting = $announcement->meeting_id
                                    ? \App\Models\Meeting::find($announcement->meeting_id)
                                    : null;
                            @endphp

                            <button type="button"
                                class="readAnnouncementBtn text-xs font-semibold text-[#123f5e] hover:underline"
                                data-id="{{ $announcement->id }}" data-title="{{ $announcement->title }}"
                                data-body="{{ $announcement->body }}" data-category="{{ $announcement->category }}"
                                data-pinned="{{ $announcement->pinned ? '1' : '0' }}" data-author="{{ $author }}"
                                data-date="{{ $announcement->created_at->format('F d, Y') }}"
                                data-image="{{ $announcementImageUrl }}"
                                data-attachment="{{ $announcementAttachmentUrl }}"
                                data-meeting="{{ $meeting ? '1' : '0' }}"
                                data-meeting-date="{{ $meeting?->meeting_date ? \Carbon\Carbon::parse($meeting->meeting_date)->format('F d, Y') : '' }}"
                                data-start-time="{{ $meeting?->meeting_time ? \Carbon\Carbon::parse($meeting->meeting_time)->format('g:i A') : '' }}"
                                data-end-time="{{ $meeting?->end_time ? \Carbon\Carbon::parse($meeting->end_time)->format('g:i A') : '' }}"
                                data-meeting-link="{{ $meeting?->meeting_link ?? '' }}">

                                Read More

                            </button>

                        </div>

                    </div>

                </div>

            @empty

                <div class="bg-white rounded-2xl border border-dashed border-gray-300 p-16 text-center">

                    <h3 class="text-lg font-semibold text-gray-700">

                        No Announcements

                    </h3>

                    <p class="mt-2 text-sm text-gray-500">

                        There are currently no announcements to display.

                    </p>

                </div>
            @endforelse

        </div>


        <!-- PAGINATION -->

        <div>

            {{ $announcements->links() }}

        </div>

    </div>

@endsection
