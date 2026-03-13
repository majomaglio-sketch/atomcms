@extends('layouts.app')

@push('title', auth()->user()->username)

@section('content')
    <div class="flex flex-col col-span-12 gap-3 md:col-span-9">
        {{-- Bobba User Hero --}}
        <div class="bobba-card rounded-3xl p-6">
            <x-user.hero />
        </div>

        {{-- Bobba Friends --}}
        <div class="bobba-card rounded-3xl p-6">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-6 h-6 flex items-center justify-center">
                    <img src="{{ asset('images/bobba/Hotel.png') }}" class="story-img">
                </div>
                <h3 class="text-white boxtitle">{{ __('Friends') }}</h3>
            </div>
            <x-user.friends :friends="$friends" />
        </div>

        {{-- Bobba Referrals --}}
        <div class="bobba-card rounded-3xl p-6">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-6 h-6 flex items-center justify-center">
                    <img src="{{ asset('images/bobba/Coracao.png') }}" class="story-img">
                </div>
                <h3 class="text-white boxtitle">{{ __('Referrals') }}</h3>
            </div>
            <x-user.referrals :referrals="$referrals" />
        </div>
    </div>
    
    <div class="flex flex-col col-span-12 gap-3 md:col-span-3">
        @if ($articles->count())
            <div class="bobba-card rounded-3xl p-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <img src="{{ asset('images/bobba/Icon48.png') }}" class="story-img">
                    </div>
                    <h3 class="text-white boxtitle">{{ __('Latest news') }}</h3>
                </div>
                <x-article.item :article="$article" />
            </div>
        @endif

        @if ($settings->get('discord_widget_id'))
            <div class="bobba-card rounded-3xl p-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <img src="{{ asset('images/bobba/Boost24Ay.gif') }}" class="story-img">
                    </div>
                    <h3 class="text-white boxtitle">{{ __('Discord') }}</h3>
                </div>
                <x-user.discord />
            </div>
        @endif
    </div>
@endsection
