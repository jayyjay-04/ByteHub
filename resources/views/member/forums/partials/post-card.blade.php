<div class="bg-white rounded-xl border border-[#cfd9e5] shadow-sm overflow-hidden">

    <!-- HEADER -->

    <div class="flex items-start justify-between p-5">

        <div class="flex gap-3">

            <!-- Avatar -->

            <div
                class="w-11 h-11 rounded-full bg-[#123f5e] text-white flex items-center justify-center font-semibold text-sm">

                {{ strtoupper(substr($post->user->memberProfile->first_name ?? 'U', 0, 1)) }}
                {{ strtoupper(substr($post->user->memberProfile->last_name ?? 'N', 0, 1)) }}

            </div>

            <div>

                <div class="flex items-center gap-2 flex-wrap">

                    <h3 class="font-semibold text-gray-800">

                        {{ $post->user->memberProfile->fullName() }}

                    </h3>

                    @php

                        $roleClasses = [
                            'admin' => 'bg-red-100 text-red-700',

                            'officer' => 'bg-blue-100 text-blue-700',

                            'member' => 'bg-green-100 text-green-700',

                            'applicant' => 'bg-yellow-100 text-yellow-700',
                        ];

                    @endphp

                    <span
                        class="px-2 py-0.5 rounded text-[10px] font-medium {{ $roleClasses[$post->user->role] ?? 'bg-gray-100 text-gray-700' }}">

                        {{ ucfirst($post->user->role) }}

                    </span>

                    <span class="px-2 py-0.5 rounded text-[10px] bg-[#eef3f7] text-[#123f5e]">

                        {{ $post->category->name }}

                    </span>

                </div>

                <p class="text-xs text-gray-500 mt-1">

                    {{ $post->created_at->diffForHumans() }}

                    @if ($post->is_edited)
                        • Edited
                    @endif

                </p>

            </div>

        </div>

        @if (auth()->id() === $post->user_id)
            <button class="text-xl text-gray-400 hover:text-gray-700">

                ⋮

            </button>
        @endif

    </div>

    <!-- BODY -->

    <div class="px-5">

        <h2 class="text-lg font-semibold text-gray-800">

            {{ $post->title }}

        </h2>

        <div class="mt-3 text-sm text-gray-700 prose max-w-none">

            {!! $post->body !!}

        </div>

    </div>

    <!-- IMAGE -->

    @if ($post->image_path)
        <div class="mt-4">

            <img src="{{ asset('storage/' . $post->image_path) }}" class="w-full max-h-[500px] object-cover">

        </div>
    @endif

    <!-- FOOTER -->

    <div class="border-t mt-5 px-5 py-4 flex items-center justify-between">

        <span class="text-sm text-gray-500">

            {{ $post->comments_count }}

            {{ Str::plural('Comment', $post->comments_count) }}

        </span>

        <a href="{{ route('forums.show', $post) }}" class="text-sm font-medium text-[#123f5e] hover:underline">

            View Discussion

        </a>

    </div>

</div>
