{{-- Bobba Navigation Bar (only shown for authenticated users) --}}
<div class="flex justify-center relative mb-6">
    <nav class="mb-8 bobba-card topnotif bobba-nav-bar">
        <div class="flex items-center gap-1">
            {{-- Home --}}
            <div class="relative group">
                <a href="{{ route('users.me') }}" class="bg-white bg-opacity-20 text-white px-6 py-3 rounded-2xl hover-lift flex items-center justify-center" style="{{ request()->routeIs('users*') || request()->routeIs('profiles') ? 'color: #96f35b !important' : '' }}">
                    <img src="{{ asset('images/bobba/Hotel.png') }}" class="rounded-full mb-1 pixel-avatar" alt="{{ __('Home') }}">
                </a>
                <div class="nav-tooltip absolute left-1/2 -translate-x-1/2 bottom-full mb-2 hidden group-hover:flex flex-col items-center z-50">
                    <span class="bg-black bg-opacity-80 text-white text-xs rounded-lg px-3 py-1 whitespace-nowrap">{{ __('Home') }}</span>
                </div>
            </div>

            {{-- Community / Articles --}}
            <div class="relative group">
                <a href="{{ route('community.articles.index') }}" class="bg-white bg-opacity-20 text-white px-6 py-3 rounded-2xl hover-lift flex items-center justify-center" style="{{ request()->routeIs('community*') ? 'color: #96f35b !important' : '' }}">
                    <img src="{{ asset('images/bobba/Icon48.png') }}" class="rounded-full mb-1 pixel-avatar" alt="{{ __('Community') }}">
                </a>
                <div class="nav-tooltip absolute left-1/2 -translate-x-1/2 bottom-full mb-2 hidden group-hover:flex flex-col items-center z-50">
                    <span class="bg-black bg-opacity-80 text-white text-xs rounded-lg px-3 py-1 whitespace-nowrap">{{ __('Community') }}</span>
                </div>
            </div>

            {{-- Staff --}}
            <div class="relative group">
                <a href="{{ route('community.staff') }}" class="bg-white bg-opacity-20 text-white px-6 py-3 rounded-2xl hover-lift flex items-center justify-center" style="{{ request()->routeIs('community.staff') ? 'color: #96f35b !important' : '' }}">
                    <img src="{{ asset('images/bobba/equipe.png') }}" class="rounded-full mb-1 pixel-avatar" alt="{{ __('Staff') }}">
                </a>
                <div class="nav-tooltip absolute left-1/2 -translate-x-1/2 bottom-full mb-2 hidden group-hover:flex flex-col items-center z-50">
                    <span class="bg-black bg-opacity-80 text-white text-xs rounded-lg px-3 py-1 whitespace-nowrap">{{ __('Staff') }}</span>
                </div>
            </div>

            {{-- Leaderboards --}}
            <div class="relative group">
                <a href="{{ route('leaderboards') }}" class="bg-white bg-opacity-20 text-white px-6 py-3 rounded-2xl hover-lift flex items-center justify-center" style="{{ request()->routeIs('leaderboards') ? 'color: #96f35b !important' : '' }}">
                    <img src="{{ asset('images/bobba/head-top.png') }}" class="rounded-full mb-1 pixel-avatar" alt="{{ __('Leaderboards') }}">
                </a>
                <div class="nav-tooltip absolute left-1/2 -translate-x-1/2 bottom-full mb-2 hidden group-hover:flex flex-col items-center z-50">
                    <span class="bg-black bg-opacity-80 text-white text-xs rounded-lg px-3 py-1 whitespace-nowrap">{{ __('Leaderboards') }}</span>
                </div>
            </div>

            {{-- Shop --}}
            <div class="relative group">
                <a href="{{ route('shop.index') }}" class="bg-white bg-opacity-20 text-white px-6 py-3 rounded-2xl hover-lift flex items-center justify-center" style="{{ request()->routeIs('shop*') ? 'color: #96f35b !important' : '' }}">
                    <img src="{{ asset('images/bobba/Icon230.png') }}" class="rounded-full mb-1 pixel-avatar" alt="{{ __('Shop') }}">
                </a>
                <div class="nav-tooltip absolute left-1/2 -translate-x-1/2 bottom-full mb-2 hidden group-hover:flex flex-col items-center z-50">
                    <span class="bg-black bg-opacity-80 text-white text-xs rounded-lg px-3 py-1 whitespace-nowrap">{{ __('Shop') }}</span>
                </div>
            </div>

            {{-- Help Center --}}
            <div class="relative group">
                <a href="{{ route('help-center.index') }}" class="bg-white bg-opacity-20 text-white px-6 py-3 rounded-2xl hover-lift flex items-center justify-center" style="{{ request()->routeIs('help-center*') ? 'color: #96f35b !important' : '' }}">
                    <img src="{{ asset('images/bobba/head-help.png') }}" class="rounded-full mb-1 pixel-avatar" alt="{{ __('Help Center') }}">
                </a>
                <div class="nav-tooltip absolute left-1/2 -translate-x-1/2 bottom-full mb-2 hidden group-hover:flex flex-col items-center z-50">
                    <span class="bg-black bg-opacity-80 text-white text-xs rounded-lg px-3 py-1 whitespace-nowrap">{{ __('Help Center') }}</span>
                </div>
            </div>
        </div>
    </nav>
</div>
