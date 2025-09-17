{{-- resources/views/profile/menu.blade.php --}}
@extends('layouts.master')

@php
$rawTab = $tab ?? request('tab');
$rawTab = is_string($rawTab) ? strtolower(trim($rawTab)) : 'dashboard';
$tab = in_array($rawTab, ['dashboard','subscriptions','settings'], true) ? $rawTab : 'dashboard';
@endphp

@section('content')
<div class="max-w-7xl mx-auto px-4 md:px-8 py-6 pb-20 md:pb-8">
    <div class="grid grid-cols-1 md:grid-cols-[240px_1fr] gap-6">

        {{-- Sidebar (desktop) --}}
        <aside class="hidden md:block" aria-label="Menu">
            <nav class="bg-white border border-patungan-border rounded-2xl p-2">
                <a href="{{ route('dashboard') }}"
                    aria-current="{{ $tab==='dashboard' ? 'page' : 'false' }}"
                    @class([ 'flex items-center gap-3 px-4 py-3 rounded-xl transition border-l-4' , 'bg-patungan-orange/10 text-patungan-green border-patungan-green'=> $tab==='dashboard',
                    'text-patungan-grey hover:bg-patungan-bg-grey border-transparent' => $tab!=='dashboard',
                    ])>
                    {{-- icon dashboard --}}
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M3 10.5L12 3l9 7.5V20a1.5 1.5 0 0 1-1.5 1.5H4.5A1.5 1.5 0 0 1 3 20v-9.5z" />
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>

                <a href="{{ route('subscriptions.index') }}"
                    aria-current="{{ $tab==='subscriptions' ? 'page' : 'false' }}"
                    @class([ 'flex items-center gap-3 px-4 py-3 rounded-xl transition border-l-4' , 'bg-patungan-orange/10 text-patungan-green border-patungan-green'=> $tab==='subscriptions',
                    'text-patungan-grey hover:bg-patungan-bg-grey border-transparent' => $tab!=='subscriptions',
                    ])>
                    {{-- icon subscriptions --}}
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M21 12v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5m18-4H3m6-4h6" />
                    </svg>
                    <span class="font-medium">Langganan Saya</span>
                </a>

                <a href="{{ route('profile.edit') }}"
                    aria-current="{{ $tab==='settings' ? 'page' : 'false' }}"
                    @class([ 'flex items-center gap-3 px-4 py-3 rounded-xl transition border-l-4' , 'bg-patungan-orange/10 text-patungan-green border-patungan-green'=> $tab==='settings',
                    'text-patungan-grey hover:bg-patungan-bg-grey border-transparent' => $tab!=='settings',
                    ])>
                    {{-- icon settings --}}
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M10.325 4.317a1.724 1.724 0 0 1 3.35 0l.201 1.18a1.724 1.724 0 0 0 1.003 1.28l1.06.49a1.724 1.724 0 0 1 .78 2.33l-.522 1.048c-.2.4-.2.87 0 1.27l.522 1.048a1.724 1.724 0 0 1-.78 2.33l-1.06.49a1.724 1.724 0 0 0-1.003 1.28l-.201 1.18a1.724 1.724 0 0 1-3.35 0l-.201-1.18a1.724 1.724 0 0 0-1.003-1.28l-1.06-.49a1.724 1.724 0 0 1-.78-2.33l.522-1.048c.2-.4.2-.87 0-1.27L7.28 9.597a1.724 1.724 0 0 1 .78-2.33l1.06-.49a1.724 1.724 0 0 0 1.003-1.28l.201-1.18z" />
                        <circle cx="12" cy="12" r="2.25" stroke-width="1.8" />
                    </svg>
                    <span class="font-medium">Pengaturan</span>
                </a>
            </nav>

            {{-- kartu info kecil (opsional) --}}
            <div class="mt-4 rounded-2xl border border-patungan-border bg-patungan-bg-grey p-4">
                <p class="text-sm text-patungan-grey">
                    Gunakan menu untuk mengelola akun, langganan, dan pengaturan kamu.
                </p>
            </div>
        </aside>

        {{-- Konten --}}
        <main class="min-w-0">
            @if ($tab === 'dashboard')
            @include('profile.partials.dashboard-content')
            @elseif ($tab === 'subscriptions')
            @include('profile.partials.subscriptions-content')
            @elseif ($tab === 'settings')
            @include('profile.partials.settings-content')
            @else
            <div class="rounded-2xl border border-patungan-border bg-white p-6">
                <p class="text-patungan-grey">Konten tidak ditemukan.</p>
            </div>
            @endif
        </main>
    </div>
</div>

{{-- Bottom Tab Bar (mobile) --}}
<nav class="fixed inset-x-0 bottom-0 z-50 md:hidden border-t border-patungan-border bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/70">
    <ul class="grid grid-cols-3">
        <li>
            <a href="{{ route('dashboard') }}"
                aria-current="{{ $tab==='dashboard' ? 'page' : 'false' }}"
                class="flex flex-col items-center gap-1 py-2.5 text-xs {{ $tab==='dashboard' ? 'text-patungan-green' : 'text-patungan-grey' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M3 10.5L12 3l9 7.5V20a1.5 1.5 0 0 1-1.5 1.5H4.5A1.5 1.5 0 0 1 3 20v-9.5z" />
                </svg>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ route('subscriptions.index') }}"
                aria-current="{{ $tab==='subscriptions' ? 'page' : 'false' }}"
                class="flex flex-col items-center gap-1 py-2.5 text-xs {{ $tab==='subscriptions' ? 'text-patungan-green' : 'text-patungan-grey' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M21 12v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5m18-4H3m6-4h6" />
                </svg>
                <span>Langganan</span>
            </a>
        </li>
        <li>
            <a href="{{ route('profile.edit') }}"
                aria-current="{{ $tab==='settings' ? 'page' : 'false' }}"
                class="flex flex-col items-center gap-1 py-2.5 text-xs {{ $tab==='settings' ? 'text-patungan-green' : 'text-patungan-grey' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M10.325 4.317a1.724 1.724 0 0 1 3.35 0l.201 1.18a1.724 1.724 0 0 0 1.003 1.28l1.06.49a1.724 1.724 0 0 1 .78 2.33l-.522 1.048c-.2.4-.2.87 0 1.27l.522 1.048a1.724 1.724 0 0 1-.78 2.33l-1.06.49a1.724 1.724 0 0 0-1.003 1.28l-.201 1.18a1.724 1.724 0 0 1-3.35 0l-.201-1.18a1.724 1.724 0 0 0-1.003-1.28l-1.06-.49a1.724 1.724 0 0 1-.78-2.33l.522-1.048c.2-.4.2-.87 0-1.27L7.28 9.597a1.724 1.724 0 0 1 .78-2.33l1.06-.49a1.724 1.724 0 0 0 1.003-1.28l.201-1.18z" />
                    <circle cx="12" cy="12" r="2.25" stroke-width="1.8" />
                </svg>
                <span>Pengaturan</span>
            </a>
        </li>
    </ul>
</nav>
@endsection