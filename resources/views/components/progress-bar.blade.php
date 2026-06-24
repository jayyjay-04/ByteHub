@props(['step'])

<div class="mt-8 mb-10">

    <div class="relative">

        <div class="absolute top-1/2 left-0 w-full h-[1px] bg-[#9ab2c4] -translate-y-1/2"></div>

        <div class="flex justify-between relative">

            @for ($i = 1; $i <= 4; $i++)
                <div
                    class="w-[15px] h-[15px] rounded-full border border-[#163f5c]
                    {{ $i == $step ? 'bg-[#163f5c]' : 'bg-white' }}">
                </div>
            @endfor

        </div>

    </div>

</div>
