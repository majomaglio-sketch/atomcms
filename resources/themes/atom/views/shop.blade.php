@extends('layouts.app')

@push('title', __('Shop'))

@section('content')
    <div class="flex flex-col col-span-12 gap-3 md:col-span-3">
        <div class="bobba-card rounded-3xl p-6">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-6 h-6 flex items-center justify-center">
                    <img src="{{ asset('images/bobba/Icon230.png') }}" class="story-img">
                </div>
                <h3 class="text-white boxtitle">{{ __('Categories') }}</h3>
            </div>
            <x-shop.categories :categories="$categories" />
        </div>
    </div>

    <div class="flex flex-col col-span-12 gap-3 md:col-span-6">
        <div class="bobba-card rounded-3xl p-6">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-6 h-6 flex items-center justify-center">
                    <img src="{{ asset('images/bobba/Icon230.png') }}" class="story-img">
                </div>
                <h3 class="text-white boxtitle">{{ __('Shop') }}</h3>
            </div>
            <x-shop.list :articles="$articles" />
        </div>
    </div>

    <div class="flex flex-col col-span-12 gap-3 md:col-span-3">
        <div class="bobba-card rounded-3xl p-6">
            <x-shop.balance />
        </div>
        <div class="bobba-card rounded-3xl p-6">
            <x-shop.voucher />
        </div>
    </div>
@endsection
