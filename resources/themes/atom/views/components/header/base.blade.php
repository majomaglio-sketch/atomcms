@auth
    {{-- Bobba Auth Header: Logout, Online Count, Profile --}}
    <header class="flex items-center justify-between mb-8 pt-12">
        <div class="flex items-center gap-4 relative top-30 left-6 bobba-card topnotif" style="margin-top: 43px;">
            <a href="{{ route('logout') }}" class="bobba-card flex items-center gap-2 text-white px-4 py-2 rounded-2xl hover-lift" style="text-decoration:none;">
                <div class="w-5 h-5 flex items-center justify-center">
                    <img src="{{ asset('images/bobba/logout.png') }}" class="img-fit-content">
                </div>
                <span class="text-sm onlines">{{ __('Logout') }}</span>
            </a>
            <button class="bobba-card flex items-center gap-2 text-white px-4 py-2 rounded-2xl hover-lift user-online-btn">
                <div class="w-5 h-5 flex items-center justify-center">
                    <img src="{{ asset('images/bobba/Hotel.png') }}" class="img-fit-content">
                </div>
                <span class="text-sm onlines">{{ $online }} {{ __('Online') }}</span>
            </button>
        </div>
        <div class="bobba-card absolute top-6 right-6 text-white text-xs topnotif" style="margin-top: 55px;">
            <a href="{{ route('users.me') }}">
                <button class="flex items-center gap-2 bg-black bg-opacity-20 text-white px-4 py-2 rounded-2xl hover-lift">
                    <div class="w-5 h-5 flex items-center justify-center">
                        <img src="{{ asset('images/bobba/32_icon_profil.png') }}" class="img-fit-content">
                    </div>
                    <span class="text-sm onlines">{{ __('Profile') }}</span>
                </button>
            </a>
        </div>
    </header>

    {{-- Bobba Logo Area --}}
    <div class="flex justify-center relative" style="height: 188px;">
        <div class="absolute worlds-img-container" style="top: 26px;">
            <img src="{{ asset('images/bobba/bobbatok.gif') }}" class="logo-habbo-img">
        </div>
    </div>

    {{-- Bobba Currency Bar --}}
    <x-header.currency />
@endauth

@guest
    {{-- Bobba Guest Header: Logo + Color Picker --}}
    <div class="flex justify-center relative" style="height: 188px;">
        <div class="absolute worlds-img-container" style="top: 26px;">
            <img src="{{ asset('images/bobba/bobbatok.gif') }}" class="logo-habbo-img">
        </div>
    </div>

    {{-- Bobba Color Picker --}}
    <div style="text-align: center;">
        <div class="gap-4 mb-4 topnotif color-btns-bar">
            <button class="color-btn w-8 h-8 rounded-md border-2 cursor-pointer hover-lift" data-color="#1176cf" style="border-color: #474d5726; background-color: #1176cf;"></button>
            <button class="color-btn w-8 h-8 rounded-md border-2 cursor-pointer hover-lift" data-color="#cf8b11" style="border-color: #474d5726; background-color: #cf8b11;"></button>
            <button class="color-btn w-8 h-8 rounded-md border-2 cursor-pointer hover-lift" data-color="#cf1111" style="border-color: #474d5726; background-color: #cf1111;"></button>
            <button class="color-btn w-8 h-8 rounded-md border-2 cursor-pointer hover-lift" data-color="#cf116e" style="border-color: #474d5726; background-color: #cf116e;"></button>
            <button class="color-btn w-8 h-8 rounded-md border-2 cursor-pointer hover-lift" data-color="#11cf77" style="border-color: #474d5726; background-color: #11cf77;"></button>
            <button class="color-btn w-8 h-8 rounded-md border-2 cursor-pointer hover-lift" data-color="#2011cf" style="border-color: #474d5726; background-color: #2011cf;"></button>
        </div>
    </div>
@endguest
