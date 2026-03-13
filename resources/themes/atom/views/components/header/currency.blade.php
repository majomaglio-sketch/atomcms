{{-- Bobba Currency Bar --}}
<div class="flex justify-center mb-4">
    <div class="bobba-card flex items-center gap-6 px-6 py-3">
        <div class="flex items-center gap-2 text-white">
            <img src="{{ asset('images/bobba/Moeda.png') }}" class="currency-img" alt="Credits">
            <span class="text-sm font-bold">{{ number_format(auth()->user()->credits) }}</span>
        </div>
        <div class="flex items-center gap-2 text-white">
            <img src="{{ asset('images/bobba/Ducket.png') }}" class="currency-img" alt="Duckets">
            <span class="text-sm font-bold">{{ number_format(auth()->user()->currencies->firstWhere('type', 0)?->amount ?? 0) }}</span>
        </div>
        <div class="flex items-center gap-2 text-white">
            <img src="{{ asset('images/bobba/Diamants.png') }}" class="currency-img" alt="Diamonds">
            <span class="text-sm font-bold">{{ number_format(auth()->user()->currencies->firstWhere('type', 5)?->amount ?? 0) }}</span>
        </div>

        {{-- Bobba Color Picker --}}
        <div class="flex items-center gap-2 ml-4">
            <button class="color-btn w-6 h-6 rounded-md border-2 cursor-pointer hover-lift" data-color="#1176cf" style="border-color: #474d5726; background-color: #1176cf;"></button>
            <button class="color-btn w-6 h-6 rounded-md border-2 cursor-pointer hover-lift" data-color="#cf8b11" style="border-color: #474d5726; background-color: #cf8b11;"></button>
            <button class="color-btn w-6 h-6 rounded-md border-2 cursor-pointer hover-lift" data-color="#cf1111" style="border-color: #474d5726; background-color: #cf1111;"></button>
            <button class="color-btn w-6 h-6 rounded-md border-2 cursor-pointer hover-lift" data-color="#cf116e" style="border-color: #474d5726; background-color: #cf116e;"></button>
            <button class="color-btn w-6 h-6 rounded-md border-2 cursor-pointer hover-lift" data-color="#11cf77" style="border-color: #474d5726; background-color: #11cf77;"></button>
            <button class="color-btn w-6 h-6 rounded-md border-2 cursor-pointer hover-lift" data-color="#2011cf" style="border-color: #474d5726; background-color: #2011cf;"></button>
        </div>
    </div>
</div>
