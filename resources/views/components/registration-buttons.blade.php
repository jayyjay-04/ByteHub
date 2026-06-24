<div class="flex justify-center gap-6 mt-12">

    @if (isset($back))
        <a href="{{ $back }}"
            class="w-[82px] h-[36px]
                   flex items-center justify-center
                   border border-[#163f5c]
                   text-[#163f5c]
                   text-sm font-semibold
                   rounded-[4px]
                   bg-white">
            Back
        </a>
    @endif

    <button type="{{ $type ?? 'submit' }}"
        class="w-[200px] h-[36px]
               bg-[#163f5c]
               text-white
               text-sm font-semibold
               rounded-[4px]">
        {{ $label }}
    </button>

</div>
