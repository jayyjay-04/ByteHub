@if ($events->count())

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        @foreach ($events as $event)
            @include('member.events.partials.event-card')
        @endforeach

    </div>

    <div class="mt-8">

        {{ $events->links() }}

    </div>
@else
    <div class="bg-white rounded-xl border border-[#cfd9e5] shadow-sm p-16">

        <div class="text-center">

            <div class="w-20 h-20 mx-auto rounded-full bg-[#eef3f7] flex items-center justify-center">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-[#123f5e]" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3M5 11h14M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                </svg>

            </div>

            <h2 class="mt-5 text-xl font-semibold">

                No Events Found

            </h2>

            <p class="mt-2 text-gray-500">

                There are currently no events available.

            </p>

        </div>

    </div>

@endif
