@extends('layouts.master')

@section('content')

@php
$rawTab = $tab ?? request('tab');
$tab = in_array($rawTab, ['dashboard','subscriptions','settings']) ? $rawTab : 'dashboard';

// This logic remains unchanged
$isActive = function (string $name) use ($tab) {
    return $tab === $name ? 'bg-patungan-orange/10 text-patungan-green' : 'text-patungan-grey hover:bg-gray-100 hover:text-gray-900';
};
@endphp

{{-- Use a lighter background for the whole page to make the white cards stand out --}}
<div class="bg-patungan-bg-grey min-h-screen">

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- 
            MAIN LAYOUT:
            - On mobile: A vertical column (flex-col)
            - On large screens (lg): A horizontal row (lg:flex-row) with a gap
        --}}
        <div class="flex flex-col lg:flex-row lg:gap-8">
            
            {{-- === RESPONSIVE NAVIGATION (SIDEBAR ON DESKTOP) === --}}
            {{-- On lg screens, it's a fixed-width sidebar. On mobile, it's full-width. --}}
            <aside class="lg:w-64 lg:flex-shrink-0 mb-6 lg:mb-0">
                <div class="bg-white border border-patungan-border rounded-xl p-2 lg:p-4">
                    {{-- 
                        NAVIGATION LINKS CONTAINER:
                        - On mobile: A horizontal row, with items spaced out
                        - On large screens: A vertical column
                    --}}
                    <nav class="flex flex-row lg:flex-col justify-around lg:justify-start lg:gap-1">

                        {{-- Dashboard Link --}}
                        <a href="{{ route('dashboard') }}"
                           class="flex flex-col lg:flex-row items-center gap-1 lg:gap-3 px-2 py-2 lg:px-4 lg:py-3 rounded-xl transition-colors duration-200 {{ $isActive('dashboard') }}"
                           aria-current="{{ $tab === 'dashboard' ? 'page' : 'false' }}">
                            <svg class="w-6 h-6 lg:w-5 lg:h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M3 3h8v8H3V3zm10 0h8v5h-8V3zM3 13h5v8H3v-8zm7 0h11v8H10v-8z" stroke="currentColor" stroke-width="1.5" fill="none" />
                            </svg>
                            <span class="text-xs sm:text-sm">Dashboard</span>
                        </a>

                        {{-- Subscriptions Link --}}
                        <a href="{{ route('subscriptions.index') }}"
                           class="flex flex-col lg:flex-row items-center gap-1 lg:gap-3 px-2 py-2 lg:px-4 lg:py-3 rounded-xl transition-colors duration-200 {{ $isActive('subscriptions') }}"
                           aria-current="{{ $tab === 'subscriptions' ? 'page' : 'false' }}">
                            <svg class="w-6 h-6 lg:w-5 lg:h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M4 6h16M4 12h16M4 18h10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                            <span class="text-xs sm:text-sm">Subscriptions</span>
                        </a>

                        {{-- Settings Link --}}
                        <a href="{{ route('profile.menu', ['tab'=>'settings']) }}"
                           class="flex flex-col lg:flex-row items-center gap-1 lg:gap-3 px-2 py-2 lg:px-4 lg:py-3 rounded-xl transition-colors duration-200 {{ $isActive('settings') }}"
                           aria-current="{{ $tab === 'settings' ? 'page' : 'false' }}">
                            <svg class="w-6 h-6 lg:w-5 lg:h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 8a4 4 0 100-8 4 4 0 000 8zM3 21a9 9 0 1118 0" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                            <span class="text-xs sm:text-sm">Settings</span>
                        </a>
                        
                        {{-- Dividers are hidden on mobile for a cleaner look --}}
                        <div class="border-t border-patungan-border my-2 hidden lg:block"></div>

                        {{-- Kembali ke Beranda --}}
                        <a href="{{ route('front.index') }}"
                           class="text-patungan-grey hover:bg-gray-100 hover:text-gray-900 flex-col lg:flex-row items-center gap-1 lg:gap-3 px-2 py-2 lg:px-4 lg:py-3 rounded-xl transition-colors duration-200 hidden lg:flex">
                            <svg class="w-6 h-6 lg:w-5 lg:h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                            <span class="text-xs sm:text-sm">Back to Home</span>
                        </a>

                        {{-- Logout Form --}}
                        <form method="POST" action="{{ route('logout') }}" class="flex-1 lg:flex-none">
                            @csrf
                            <button type="submit"
                                    class="w-full text-patungan-grey hover:bg-gray-100 hover:text-gray-900 flex flex-col lg:flex-row items-center gap-1 lg:gap-3 px-2 py-2 lg:px-4 lg:py-3 rounded-xl transition-colors duration-200">
                                <svg class="w-6 h-6 lg:w-5 lg:h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M15 17l5-5-5-5M20 12H9M4 4h5v16H4z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                </svg>
                                <span class="text-xs sm:text-sm">Logout</span>
                            </button>
                        </form>

                    </nav>
                </div>
            </aside>

            {{-- === MAIN CONTENT AREA === --}}
            {{-- The `flex-1` class ensures this section takes up the remaining available space --}}
            <section class="flex-1">
                <div class="bg-white border border-patungan-border rounded-xl shadow-sm">

                    {{-- DYNAMIC HEADER: Provides clear context for the user --}}
                    <div class="p-6 border-b border-patungan-border">
                        <h1 class="text-2xl font-bold text-gray-800">
                            @if ($tab === 'dashboard')
                                Dashboard
                            @elseif ($tab === 'subscriptions')
                                My Subscriptions
                            @elseif ($tab === 'settings')
                                Profile Settings
                            @endif
                        </h1>
                        <p class="mt-1 text-sm text-gray-500">
                           @if ($tab === 'dashboard')
                                Welcome back! Here is an overview of your activity.
                            @elseif ($tab === 'subscriptions')
                                Manage your active and past group subscriptions.
                            @elseif ($tab === 'settings')
                                Update your personal details and account information.
                            @endif
                        </p>
                    </div>

                    {{-- The content is dynamically included here based on the active tab --}}
                    <div class="p-6">
                        @if ($tab === 'dashboard')
                            @include('front.partials.dashboard-content')
                        @elseif ($tab === 'subscriptions')
                            @include('front.partials.subscriptions-content')
                        @elseif ($tab === 'settings')
                            @include('profile.partials.settings-content', ['user' => auth()->user()])
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

{{-- 
    NOTE: The original <script> block was removed.
    Your PHP logic already correctly handles setting the active state on page load.
    The JavaScript was attempting to replicate this on the client-side but was not correctly
    implemented with the given HTML (e.g., missing IDs). Relying on the server-side
    Blade logic is cleaner and more reliable for this setup.
--}}