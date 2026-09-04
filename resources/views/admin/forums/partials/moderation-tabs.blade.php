<div class="flex-shrink-0 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">

    <div class="flex items-center gap-8 text-sm">

        <!-- ALL REPORTS -->

        <a href="{{ route('admin.forums.moderation', ['tab' => 'all']) }}"
            class="{{ $tab === 'all'
                ? 'text-[#123f5e] font-semibold border-b-2 border-[#123f5e] pb-2'
                : 'text-gray-500 hover:text-gray-700' }}">

            All Reports

        </a>


        <!-- PENDING -->

        <a href="{{ route('admin.forums.moderation', ['tab' => 'pending']) }}"
            class="{{ $tab === 'pending'
                ? 'text-[#123f5e] font-semibold border-b-2 border-[#123f5e] pb-2'
                : 'text-gray-500 hover:text-gray-700' }}">

            Pending

        </a>


        <!-- RESOLVED -->

        <a href="{{ route('admin.forums.moderation', ['tab' => 'resolved']) }}"
            class="{{ $tab === 'resolved'
                ? 'text-[#123f5e] font-semibold border-b-2 border-[#123f5e] pb-2'
                : 'text-gray-500 hover:text-gray-700' }}">

            Resolved

        </a>


        <!-- DISMISSED -->

        <a href="{{ route('admin.forums.moderation', ['tab' => 'dismissed']) }}"
            class="{{ $tab === 'dismissed'
                ? 'text-[#123f5e] font-semibold border-b-2 border-[#123f5e] pb-2'
                : 'text-gray-500 hover:text-gray-700' }}">

            Dismissed

        </a>


        <!-- SUSPENDED USERS -->

        <a href="{{ route('admin.forums.moderation', ['tab' => 'suspended']) }}"
            class="{{ $tab === 'suspended'
                ? 'text-[#123f5e] font-semibold border-b-2 border-[#123f5e] pb-2'
                : 'text-gray-500 hover:text-gray-700' }}">

            Suspended Users

        </a>

    </div>

</div>
