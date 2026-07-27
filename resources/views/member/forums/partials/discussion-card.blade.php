<div class="pb-8">
    <!-- HEADER -->

    <div class="p-6 flex justify-between items-start">

        <div class="flex gap-4">

            <!-- Avatar -->

            <div class="w-12 h-12 rounded-full bg-[#123f5e] text-white flex items-center justify-center font-semibold">

                {{ strtoupper(substr($forumPost->user->memberProfile->first_name ?? 'U', 0, 1)) }}
                {{ strtoupper(substr($forumPost->user->memberProfile->last_name ?? 'N', 0, 1)) }}

            </div>

            <div>

                <div class="flex items-center gap-2 flex-wrap">

                    <h2 class="font-semibold text-lg">

                        {{ $forumPost->user->memberProfile->fullName() }}

                    </h2>

                    @php

                        $roleClasses = [
                            'admin' => 'bg-red-100 text-red-700',

                            'officer' => 'bg-blue-100 text-blue-700',

                            'member' => 'bg-green-100 text-green-700',

                            'applicant' => 'bg-yellow-100 text-yellow-700',
                        ];

                    @endphp

                    <span
                        class="px-2 py-1 rounded text-xs {{ $roleClasses[$forumPost->user->role] ?? 'bg-gray-100 text-gray-700' }}">

                        {{ ucfirst($forumPost->user->role) }}

                    </span>

                    <span class="px-2 py-1 rounded text-xs bg-[#eef3f7] text-[#123f5e]">

                        {{ $forumPost->category->name }}

                    </span>

                </div>

                <p class="text-sm text-gray-500 mt-1">

                    {{ $forumPost->created_at->diffForHumans() }}

                    @if ($forumPost->is_edited)
                        • Edited
                    @endif

                </p>

            </div>

        </div>

    </div>

    <!-- TITLE -->

    <div class="px-6">

        <h1 class="text-2xl font-bold text-gray-800">

            {{ $forumPost->title }}

        </h1>

    </div>

    <!-- BODY -->

    <div class="px-6 mt-5">

        <div class="prose max-w-none">

            {!! $forumPost->body !!}

        </div>

    </div>

    <!-- IMAGE -->

    @if ($forumPost->image_path)
        <div class="mt-6">

            <img src="{{ asset('storage/' . $forumPost->image_path) }}" class="w-full max-h-[600px] object-cover">

        </div>
    @endif

    <!-- POLL -->

    @if ($forumPost->post_type === 'poll')

        @php

            $userVote = $forumPost->pollVotes->where('user_id', auth()->id())->first();

            $totalVotes = max($forumPost->pollVotes->count(), 1);

        @endphp

        <div class="border-t mt-6 p-6">

            <h3 class="text-lg font-semibold mb-5">

                Poll

            </h3>

            @php

                $canVote = auth()->user()->role === 'member' && !$userVote;

            @endphp

            @if ($canVote)

                <form action="{{ route('forums.poll.vote', $forumPost) }}" method="POST">

                    @csrf

                    @foreach ($forumPost->pollOptions as $option)
                        <label
                            class="flex items-center gap-3 border rounded-lg px-4 py-3 mb-3 cursor-pointer hover:bg-gray-50">

                            <input type="radio" name="option_id" value="{{ $option->id }}" required>

                            <span>

                                {{ $option->option_text }}

                            </span>

                        </label>
                    @endforeach

                    <button class="bg-[#123f5e] text-white px-6 py-2 rounded-lg">

                        Submit Vote

                    </button>

                </form>
            @else
                @if (auth()->user()->role !== 'member')
                    <p class="text-sm text-gray-500 mb-4">

                        Poll Results

                    </p>
                @endif

                @foreach ($forumPost->pollOptions as $option)
                    @php

                        $votes = $option->votes->count();

                        $percentage = round(($votes / $totalVotes) * 100);

                        $isSelected = $userVote && $userVote->forum_poll_option_id == $option->id;

                    @endphp

                    <div class="mb-5">

                        <div class="flex justify-between mb-2">

                            <div class="flex items-center gap-2">

                                <span>

                                    {{ $option->option_text }}

                                </span>

                                @php

                                    $canVote = auth()->user()->role === 'member' && !$userVote;

                                @endphp

                                @if ($canVote)

                                    <form action="{{ route('forums.poll.vote', $forumPost) }}" method="POST">

                                        @csrf

                                        @foreach ($forumPost->pollOptions as $option)

                                            <label
                                                class="flex items-center gap-3 border rounded-lg px-4 py-3 mb-3 cursor-pointer hover:bg-gray-50">

                                                <input type="radio" name="option_id" value="{{ $option->id }}"
                                                    required>

                                                <span>

                                                    {{ $option->option_text }}

                                                </span>

                                            </label>

                                        @endforeach

                                        <button class="bg-[#123f5e] text-white px-6 py-2 rounded-lg">

                                            Submit Vote

                                        </button>

                                    </form>
                                @else
                                    @if (auth()->user()->role !== 'member')

                                        <p class="text-sm text-gray-500 mb-4">

                                            Poll Results

                                        </p>

                                    @endif

                                    @foreach ($forumPost->pollOptions as $option)

                                        @php

                                            $votes = $option->votes->count();

                                            $percentage = round(($votes / $totalVotes) * 100);

                                            $isSelected = $userVote && $userVote->forum_poll_option_id == $option->id;

                                        @endphp

                                        <div class="mb-5">

                                            <div class="flex justify-between mb-2">

                                                <div class="flex items-center gap-2">

                                                    <span>

                                                        {{ $option->option_text }}

                                                    </span>

                                                    @if ($isSelected)

                                                        <span class="text-green-600 text-xs font-medium">

                                                            Your Vote

                                                        </span>

                                                    @endif

                                                </div>

                                                <span>

                                                    {{ $percentage }}%

                                                </span>

                                            </div>

                                            <div class="w-full h-3 bg-gray-200 rounded-full overflow-hidden">

                                                <div class="h-full bg-[#123f5e]" style="width: {{ $percentage }}%">

                                                </div>

                                            </div>

                                            <p class="text-xs text-gray-500 mt-1">

                                                {{ $votes }} vote{{ $votes != 1 ? 's' : '' }}

                                            </p>

                                        </div>

                                    @endforeach

                                    <p class="text-sm text-gray-500 mt-4">

                                        Total Votes: {{ $forumPost->pollVotes->count() }}

                                    </p>

                                @endif

                            </div>

                @endif

        </div>
