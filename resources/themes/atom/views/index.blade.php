@extends('layouts.app')

@push('title', __('Welcome to the best hotel on the web!'))

@section('content')
    <div class="col-span-12">
        <div class="flex flex-col lg:flex-row gap-4 w-full">
            {{-- Bobba Login Card --}}
            <div class="bobba-card rounded-3xl p-6 w-full lg:w-1/3" style="height: fit-content;">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <img src="{{ asset('images/bobba/Icon24.png') }}" class="story-img scaleed">
                    </div>
                    <h3 class="text-white boxtitle">{{ __('Login to :hotel', ['hotel' => $settings->get('hotel_name')]) }}</h3>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-full p-6 rounded-[46px] flex flex-col items-center gap-4">
                            <p class="text-white font-bold">{{ __('I already have an account') }}</p>
                            <x-form.form route="{{ route('login.store') }}" class="w-full">
                                <div class="flex items-center gap-2 w-full max-w-xs mx-auto mt-3 mb-3">
                                    <img src="{{ asset('images/bobba/A3a30aL.png') }}" alt="user icon">
                                    <input type="text" placeholder="{{ __('Username') }}" name="username" value="{{ old('username') }}"
                                        class="flex-1 px-4 py-2 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 text-sm"
                                        style="border-radius: 9px;">
                                </div>
                                <div class="flex items-center gap-2 w-full max-w-xs mx-auto mt-3">
                                    <img src="{{ asset('images/bobba/PT725.png') }}" alt="password icon">
                                    <input type="password" placeholder="{{ __('Password') }}" name="password"
                                        class="flex-1 px-4 py-2 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 text-sm"
                                        style="border-radius: 9px;">
                                </div>

                                @if (config('services.turnstile.enabled'))
                                    <div class="flex justify-center my-3">
                                        <x-turnstile />
                                    </div>
                                @endif

                                <div class="grid w-full gap-4 mt-4">
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-6" style="border-radius: 9px;">
                                        {{ __('Login') }}
                                    </button>
                                    <a href="{{ route('register.index') }}"
                                        class="text-white font-bold py-2 px-6 text-center"
                                        style="height: 65px; border-radius: 9px; background: #347ae2; color: white; border: 0; display: flex; align-items: center; justify-content: center;">
                                        {{ __('Create an account') }}
                                    </a>
                                </div>
                            </x-form.form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bobba Discord + News --}}
            <div class="flex-1 rounded-3xl w-full">
                @if ($settings->get('discord_widget_id'))
                    <div class="bobba-card rounded-3xl p-6 w-full mb-7">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-6 h-6 flex items-center justify-center">
                                <img src="{{ asset('images/bobba/Boost24Ay.gif') }}" class="story-img">
                            </div>
                            <h3 class="text-white boxtitle">{{ __('Discord') }}</h3>
                        </div>
                        <div class="flex items-center justify-between bg-white bg-opacity-10 p-4 rounded-xl">
                            <p class="text-bold text-white text-sm">
                                {{ __('Join our Discord server to stay up to date with the latest news and events!') }}
                            </p>
                        </div>
                    </div>
                @endif

                {{-- News Card --}}
                <div class="bobba-card rounded-3xl p-6 w-full">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-6 h-6 flex items-center justify-center">
                            <img src="{{ asset('images/bobba/Icon48.png') }}" class="story-img">
                        </div>
                        <h3 class="text-white boxtitle">{{ __('Latest news') }}</h3>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <x-article.list :articles="$articles" />
                    </div>
                </div>
            </div>

            {{-- Bobba Last Registered + Photos --}}
            <div class="flex-1 rounded-3xl w-full">
                <div class="bobba-card rounded-3xl p-6 w-full mb-7">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-6 h-6 flex items-center justify-center">
                            <img src="{{ asset('images/bobba/login.png') }}" class="story-img scaleed">
                        </div>
                        <h3 class="text-white boxtitle">{{ __('Latest members') }}</h3>
                    </div>
                    <div class="w-full p-3 rounded-[46px] flex flex-wrap justify-center gap-4">
                        @if(isset($latestUsers))
                            @foreach($latestUsers as $user)
                                <div class="homeForumAvatar flex flex-col items-center justify-center text-center">
                                    <div class="homeForumAvatarImage">
                                        <img src="{{ $user->avatar }}&direction=2&head_direction=2" class="AvatarFigureCustom">
                                    </div>
                                    <span class="text-sm mt-1 text-white">{{ $user->username }}</span>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                {{-- Photos --}}
                @if(isset($photos) && $photos->count())
                    <div class="bobba-card rounded-3xl p-6 w-full">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-6 h-6 flex items-center justify-center">
                                <img src="{{ asset('images/bobba/Icon77.png') }}" class="story-img">
                            </div>
                            <h3 class="text-white boxtitle">{{ __('Latest photos') }}</h3>
                        </div>
                        <x-photo.list :photos="$photos" guest />
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
