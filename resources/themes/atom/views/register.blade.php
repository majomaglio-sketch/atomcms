@extends('layouts.app')

@push('title', __('Create account'))

@section('content')
    <div class="flex flex-col justify-center col-span-12 gap-3">
        <div class="w-full max-w-3xl mx-auto">
            <div class="bobba-card rounded-3xl p-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <img src="{{ asset('images/bobba/login.png') }}" class="story-img scaleed">
                    </div>
                    <h3 class="text-white boxtitle">{{ __('Create your account!') }}</h3>
                </div>
                <p class="text-white text-sm mb-6 opacity-80">{{ __('Create a free account, and be a part of a fun online world!') }}</p>

                <x-form.form route="{{ route('register.store') }}" class="flex flex-col gap-3">
                    <div class="flex items-center gap-2 w-full">
                        <img src="{{ asset('images/bobba/A3a30aL.png') }}" alt="user icon">
                        <input type="text" id="username" name="username" placeholder="{{ __('Username') }}" value="{{ old('username') }}"
                            class="flex-1 px-4 py-2 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 text-sm"
                            style="border-radius: 9px;" autofocus>
                    </div>

                    <div class="flex items-center gap-2 w-full">
                        <img src="{{ asset('images/bobba/Icon54.png') }}" alt="email icon" class="w-6">
                        <input type="email" id="mail" name="mail" placeholder="{{ __('Enter your email') }}" value="{{ old('mail') }}"
                            class="flex-1 px-4 py-2 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 text-sm"
                            style="border-radius: 9px;">
                    </div>

                    <div class="bg-white bg-opacity-10 rounded-xl p-4 flex flex-col gap-3">
                        <div class="flex items-center gap-2 w-full">
                            <img src="{{ asset('images/bobba/PT725.png') }}" alt="password icon">
                            <input type="password" id="password" name="password" placeholder="{{ __('Choose a secure password') }}"
                                class="flex-1 px-4 py-2 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 text-sm"
                                style="border-radius: 9px;">
                        </div>

                        <hr class="border-white border-opacity-20">

                        <div class="flex items-center gap-2 w-full">
                            <img src="{{ asset('images/bobba/PT725.png') }}" alt="password icon">
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="{{ __('Repeat your chosen password') }}"
                                class="flex-1 px-4 py-2 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 text-sm"
                                style="border-radius: 9px;">
                        </div>
                    </div>

                    <div class="bg-white bg-opacity-10 rounded-xl p-4 flex flex-col gap-3">
                        <x-form.checkbox
                            id="terms"
                            label="<a href='{{ route('help-center.rules') }}' target='_blank' class='font-semibold text-white hover:text-gray-300 hover:underline'>{{ __('I accept the :hotel terms & rules.', ['hotel' => $settings->get('hotel_name')]) }}</a>"
                        />
                    </div>

                    @if (config('services.turnstile.enabled'))
                        <div class="flex justify-center my-3">
                            <x-turnstile />
                        </div>
                    @endif

                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-6 w-full" style="border-radius: 9px;">
                        {{ __('Create account') }}
                    </button>

                    <div class="text-sm font-semibold text-center text-white">
                        <a href="{{ route('index') }}" class="hover:underline">
                            {{ __('Already have an account? Login!') }}
                        </a>
                    </div>
                </x-form.form>
            </div>
        </div>
    </div>
@endsection
