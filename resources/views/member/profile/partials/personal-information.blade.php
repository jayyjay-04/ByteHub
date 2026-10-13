<div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

    <!-- HEADER -->
    <div class="flex items-center justify-between border-b border-gray-200 px-4 py-4 sm:px-6 sm:py-5">

        <div class="min-w-0">

            <h2 class="text-lg font-bold text-gray-900 sm:text-xl">
                Personal Information
            </h2>

            <p class="mt-1 text-xs text-gray-500 sm:text-sm">
                Basic information associated with your membership.
            </p>

        </div>

    </div>


    <!-- CONTENT -->
    <div class="p-4 sm:p-6">

        <div class="flex flex-col gap-6 lg:flex-row lg:gap-8">

            <!-- PROFILE -->
            <div class="flex w-full shrink-0 flex-col items-center lg:w-52">

                @php

                    $first = $profile->first_name ?? '';

                    $last = $profile->last_name ?? '';

                    $initials = strtoupper(substr($first, 0, 1) . substr($last, 0, 1));

                @endphp

                <div class="flex justify-center">

                    <div
                        class="flex h-28 w-28 min-h-[112px] min-w-[112px] max-h-[112px] max-w-[112px] items-center justify-center rounded-full bg-[#123f5e] sm:h-36 sm:w-36 sm:min-h-[144px] sm:min-w-[144px] sm:max-h-[144px] sm:max-w-[144px]">

                        <span class="text-4xl font-bold text-white sm:text-5xl">

                            {{ $initials }}

                        </span>

                    </div>

                </div>

                <h3 class="mt-3 max-w-full break-all text-center text-sm font-bold text-gray-900 sm:mt-4 sm:text-base">

                    {{ '@' . $user->username }}

                </h3>

                <p class="text-xs text-gray-500">

                    {{ ucfirst($user->role) }}

                    @if ($user->role === 'officer' && !empty($user->officer_position))
                        <span class="mx-1">
                            •
                        </span>

                        {{ match ($user->officer_position) {
                            'president' => 'President',
                            'vice_president_internal' => 'Vice President Internal',
                            'secretary' => 'Secretary',
                            'treasurer' => 'Treasurer',
                            'pro' => 'PRO',
                            default => ucwords(str_replace('_', ' ', $user->officer_position)),
                        } }}
                    @endif

                </p>

            </div>


            <!-- DETAILS -->
            <div class="min-w-0 flex-1">

                <div class="grid grid-cols-1 gap-x-8 gap-y-5 sm:grid-cols-2 sm:gap-y-6 lg:gap-x-12">

                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Full Name
                        </p>

                        <p class="mt-1 break-words font-semibold text-gray-900">
                            {{ $profile->fullName() }}
                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Username
                        </p>

                        <p class="mt-1 break-words font-semibold text-gray-900">
                            {{ $user->username }}
                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            School Email
                        </p>

                        <p class="mt-1 break-all font-semibold text-gray-900">
                            {{ $user->email }}
                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Contact Number
                        </p>

                        <p class="mt-1 break-words font-semibold text-gray-900">
                            {{ $profile->mobile_number }}
                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Course
                        </p>

                        <p class="mt-1 break-words font-semibold text-gray-900">
                            {{ $profile->course }}
                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Year Level
                        </p>

                        <p class="mt-1 break-words font-semibold text-gray-900">
                            {{ $profile->year_level }}
                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Address
                        </p>

                        <p
                            class="mt-1 break-words font-semibold {{ empty($profile->address) ? 'text-gray-500 italic' : 'text-gray-900' }}">
                            {{ $profile->address ?: 'Edit in Profile Settings' }}
                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Date of Birth
                        </p>

                        <p
                            class="mt-1 break-words font-semibold {{ empty($profile->date_of_birth) ? 'text-gray-500 italic' : 'text-gray-900' }}">
                            {{ $profile->date_of_birth
                                ? \Carbon\Carbon::parse($profile->date_of_birth)->format('F d, Y')
                                : 'Edit in Profile Settings' }}
                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Gender
                        </p>

                        <p
                            class="mt-1 break-words font-semibold {{ empty($profile->gender) ? 'text-gray-500 italic' : 'text-gray-900' }}">
                            {{ $profile->gender ?: 'Edit in Profile Settings' }}
                        </p>

                    </div>


                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Member Since
                        </p>

                        <p class="mt-1 break-words font-semibold text-gray-900">
                            {{ $user->created_at->format('F d, Y') }}
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
