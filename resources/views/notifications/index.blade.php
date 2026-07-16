@extends('layouts.member')

@section('title', 'Notifications')

@section('content')

    <div class="max-w-5xl mx-auto h-[calc(100vh-120px)] flex flex-col gap-5 overflow-y-auto overflow-x-hidden">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">

            <div class="flex items-center justify-between">

                <div>

                    <h1 class="text-2xl font-bold text-gray-900">

                        Notifications

                    </h1>

                    <p class="mt-1 text-sm text-gray-500">

                        Stay updated with your latest activities.

                    </p>

                </div>

                <form action="{{ route('notifications.readAll') }}" method="POST">

                    @csrf

                    @method('PATCH')

                    <button class="rounded-lg bg-[#123f5e] px-5 py-2 text-sm font-semibold text-white hover:bg-[#0f3650]">

                        Mark all as read

                    </button>

                </form>

            </div>

        </div>

        <!-- FILTERS -->

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4">

            <div class="flex gap-8 text-sm font-medium">

                <a href="?type=all"
                    class="{{ request('type', 'all') == 'all' ? 'text-[#123f5e] border-b-2 border-[#123f5e] pb-2' : 'text-gray-500' }}">

                    All

                </a>

                <a href="?type=event"
                    class="{{ request('type') == 'event' ? 'text-[#123f5e] border-b-2 border-[#123f5e] pb-2' : 'text-gray-500' }}">

                    Event

                </a>

                <a href="?type=payment"
                    class="{{ request('type') == 'payment' ? 'text-[#123f5e] border-b-2 border-[#123f5e] pb-2' : 'text-gray-500' }}">

                    Payment

                </a>

                <a href="?type=forum"
                    class="{{ request('type') == 'forum' ? 'text-[#123f5e] border-b-2 border-[#123f5e] pb-2' : 'text-gray-500' }}">

                    Forum

                </a>

            </div>

        </div>

        <!-- NOTIFICATIONS -->

        <div class="space-y-4">

            @forelse($notifications as $notification)
                @php

                    $item = $notification->notification;

                @endphp

                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">

                    <div class="flex justify-between items-start gap-4">

                        <div class="flex gap-4">

                            @if (!$notification->is_read)
                                <div class="mt-2 w-3 h-3 rounded-full bg-blue-500"></div>
                            @else
                                <div class="mt-2 w-3 h-3 rounded-full bg-transparent"></div>
                            @endif

                            <div>

                                <h3 class="font-semibold text-gray-900">

                                    {{ $item->title }}

                                </h3>

                                <p class="mt-2 text-sm text-gray-600">

                                    {{ $item->message }}

                                </p>

                                <p class="mt-3 text-xs text-gray-400">

                                    {{ $item->created_at->diffForHumans() }}

                                </p>

                                <a href="?type=announcement"
                                    class="{{ request('type') == 'announcement' ? 'text-[#123f5e] border-b-2 border-[#123f5e] pb-2' : 'text-gray-500' }}">

                                    Announcement

                                </a>

                            </div>

                        </div>

                        @unless ($notification->is_read)
                            <form action="{{ route('notifications.read', $notification) }}" method="POST">

                                @csrf

                                @method('PATCH')

                                <button class="text-xs text-[#123f5e] hover:underline">

                                    Mark as read

                                </button>

                            </form>
                        @endunless

                    </div>

                </div>

            @empty

                <div class="bg-white rounded-2xl border border-dashed p-16 text-center">

                    <h3 class="text-lg font-semibold text-gray-700">

                        No Notifications

                    </h3>

                    <p class="mt-2 text-sm text-gray-500">

                        You're all caught up.

                    </p>

                </div>
            @endforelse

        </div>

        <div>

            {{ $notifications->links() }}

        </div>

    </div>

@endsection
