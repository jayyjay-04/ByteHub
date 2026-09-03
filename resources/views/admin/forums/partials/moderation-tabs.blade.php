<div class="flex-shrink-0 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">

    <div class="flex items-center gap-8 text-sm">

        <!-- ALL -->

        <a href="{{ route('admin.forums.moderation', ['tab' => 'all']) }}"
            class="{{ $tab === 'all'
                ? 'text-[#123f5e] font-semibold border-b-2 border-[#123f5e] pb-2'
                : 'text-gray-500 hover:text-gray-700' }}">

            All Reports

        </a>


        <!-- HIDDEN -->

        <a href="{{ route('admin.forums.moderation', ['tab' => 'hidden']) }}"
            class="{{ $tab === 'hidden'
                ? 'text-[#123f5e] font-semibold border-b-2 border-[#123f5e] pb-2'
                : 'text-gray-500 hover:text-gray-700' }}">

            Hidden

        </a>


        <!-- DELETED -->

        <a href="{{ route('admin.forums.moderation', ['tab' => 'deleted']) }}"
            class="{{ $tab === 'deleted'
                ? 'text-[#123f5e] font-semibold border-b-2 border-[#123f5e] pb-2'
                : 'text-gray-500 hover:text-gray-700' }}">

            Deleted

        </a>


        <!-- RESOLVED -->

        <a href="{{ route('admin.forums.moderation', ['tab' => 'resolved']) }}"
            class="{{ $tab === 'resolved'
                ? 'text-[#123f5e] font-semibold border-b-2 border-[#123f5e] pb-2'
                : 'text-gray-500 hover:text-gray-700' }}">

            Resolved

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
