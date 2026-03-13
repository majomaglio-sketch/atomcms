@extends('layouts.app')

@push('title', __('Staff'))

@section('content')
    <div class="col-span-12 lg:col-span-9">
        <div class="bobba-card rounded-3xl p-6">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-6 h-6 flex items-center justify-center">
                    <img src="{{ asset('images/bobba/equipe.png') }}" class="story-img">
                </div>
                <h3 class="text-white boxtitle">{{ __(':hotel staff', ['hotel' => $settings->get('hotel_name')]) }}</h3>
            </div>
            <x-staff.list :permissions="$permissions" />
        </div>
    </div>

    <div class="flex flex-col col-span-12 gap-3 lg:col-span-3">
        <div class="bobba-card rounded-3xl p-6">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-6 h-6 flex items-center justify-center">
                    <img src="{{ asset('images/bobba/staff.png') }}" class="story-img">
                </div>
                <h3 class="text-white boxtitle">{{ __('About the :hotel staff', ['hotel' => $settings->get('hotel_name')]) }}</h3>
            </div>
            <div class="text-white text-sm opacity-80">
                <p>{{ __('The :hotel staff team is one big happy family, each staff member has a different role and duties to fulfill.', ['hotel' => $settings->get('hotel_name')]) }}</p>
                <p class="mt-2">{{ __('Most of our team usually consists of players that have been around :hotel for quite a while, but this does not mean we only recruit old & known players, we recruit those who shine out to us!', ['hotel' => $settings->get('hotel_name')]) }}</p>
            </div>
        </div>

        <div class="bobba-card rounded-3xl p-6">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-6 h-6 flex items-center justify-center">
                    <img src="{{ asset('images/bobba/staffs.png') }}" class="story-img">
                </div>
                <h3 class="text-white boxtitle">{{ __('Apply for staff') }}</h3>
            </div>
            <div class="text-white text-sm opacity-80">
                <p>{{ __('Every now and then staff applications may open up. Once they do we always make sure to post a news article explaining the process - So make sure you keep an eye out for those in you are interested in joining the :hotel staff team.', ['hotel' => $settings->get('hotel_name')]) }}</p>
                <p class="mt-2">{!! __('You can occasionally also look at the :startTag Staff application page :endTag which will show you all of our current open positions.', ['startTag' => '<a href="/community/staff-applications" class="underline text-yellow-400">', 'endTag' => '</a>']) !!}</p>
            </div>
        </div>
    </div>
@endsection
