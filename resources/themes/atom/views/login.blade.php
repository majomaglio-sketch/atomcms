@extends('layouts.app')

@push('title', __('Login'))

@section('content')
    <x-messages.flash-messages />

    <div class="flex flex-col justify-center col-span-12 gap-3">
        <div class="w-full max-w-3xl mx-auto">
            <div class="bobba-card rounded-3xl p-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <img src="{{ asset('images/bobba/Icon24.png') }}" class="story-img scaleed">
                    </div>
                    <h3 class="text-white boxtitle">{{ __('Login to :hotel', ['hotel' => $settings->get('hotel_name')]) }}</h3>
                </div>
                <p class="text-white text-sm mb-6 opacity-80">{{ __('Login to :hotel and take part in the most wonderful online world!', ['hotel' => $settings->get('hotel_name')]) }}</p>

                <x-form.form route="{{ route('login.store') }}" class="flex flex-col gap-3">
                    <div class="flex items-center gap-2 w-full max-w-xs mx-auto">
                        <img src="{{ asset('images/bobba/A3a30aL.png') }}" alt="user icon">
                        <input type="text" id="username" name="username" placeholder="{{ __('Username') }}" value="{{ old('username') }}"
                            class="flex-1 px-4 py-2 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 text-sm"
                            style="border-radius: 9px;" autofocus>
                    </div>

                    <div class="flex items-center gap-2 w-full max-w-xs mx-auto">
                        <img src="{{ asset('images/bobba/PT725.png') }}" alt="password icon">
                        <input type="password" id="password" name="password" placeholder="{{ __('Password') }}"
                            class="flex-1 px-4 py-2 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 text-sm"
                            style="border-radius: 9px;">
                    </div>

                    @if (config('services.turnstile.enabled'))
                        <div class="flex justify-center my-3">
                            <x-turnstile />
                        </div>
                    @endif

                    <div class="grid w-full gap-4 mt-4 max-w-xs mx-auto">
                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-6" style="border-radius: 9px;">
                            {{ __('Login') }}
                        </button>
                        <a href="{{ route('register.index') }}"
                            class="text-white font-bold py-2 px-6 text-center"
                            style="height: 50px; border-radius: 9px; background: #347ae2; color: white; border: 0; display: flex; align-items: center; justify-content: center;">
                            {{ __('Create an account') }}
                        </a>
                    </div>
                </x-form.form>
            </div>
        </div>
    </div>
@endsection
