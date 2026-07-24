<div class="relative overflow-hidden rounded-2xl bg-[#123f5e] text-white shadow-lg">

    <div class="absolute inset-0">

        <img src="{{ asset('Images/events-imgs/events-banner.png') }}" class="w-full h-full object-cover opacity-20">

    </div>

    <div class="relative px-8 py-6 flex justify-between items-center">

        <div>

            <div class="inline-flex items-center gap-2 bg-white/20 rounded-lg px-4 py-2 mb-5">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5.121 17.804A9 9 0 1118.88 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />

                </svg>

                My Profile

            </div>

            <h1 class="text-3xl font-bold">

                {{ $profile->fullName() }}

            </h1>

            <p class="mt-2 text-blue-100">

                View and manage your membership information.

            </p>

        </div>

        <div class="text-right">

            <p class="text-sm text-blue-100">

                Membership ID

            </p>

            <p class="text-2xl font-bold">

                {{ $profile->membership_id ?? 'Pending Approval' }}

            </p>

        </div>

    </div>

</div>
