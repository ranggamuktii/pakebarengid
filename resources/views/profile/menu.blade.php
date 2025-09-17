{{-- resources/views/profile/menu.blade.php --}}
@extends('layouts.master')

@php
$rawTab = $tab ?? request('tab');
$rawTab = is_string($rawTab) ? strtolower(trim($rawTab)) : 'dashboard';
$tab = in_array($rawTab, ['dashboard','subscriptions','settings'], true) ? $rawTab : 'dashboard';
@endphp

@section('content')
<<<<<<< HEAD
  <div class="min-h-screen bg-patungan-bg-grey">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 pb-20 md:pb-8">
      <div class="grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-8">

        {{-- Enhanced sidebar with better styling and icons --}}
        <aside class="hidden lg:block" aria-label="Menu">
          <div class="sticky top-6">
            <nav class="bg-white border border-patungan-border rounded-3xl p-3 shadow-sm">
              <div class="space-y-2">
                <a href="{{ route('dashboard') }}"
                   aria-current="{{ $tab==='dashboard' ? 'page' : 'false' }}"
                   @class([
                      'group flex items-center gap-4 px-4 py-4 rounded-2xl transition-all duration-200 relative overflow-hidden',
                      'bg-gradient-to-r from-patungan-green/10 to-patungan-green/5 text-patungan-green border-l-4 border-patungan-green shadow-sm' => $tab==='dashboard',
                      'text-patungan-grey hover:bg-patungan-bg-grey hover:text-patungan-black border-l-4 border-transparent hover:border-patungan-green/30' => $tab!=='dashboard',
                   ])>
                  {{-- Enhanced dashboard icon --}}
                  <div class="relative">
                    <svg class="w-6 h-6 transition-transform group-hover:scale-110" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <rect x="3" y="3" width="7" height="7" rx="1" stroke-width="2"/>
                      <rect x="14" y="3" width="7" height="7" rx="1" stroke-width="2"/>
                      <rect x="14" y="14" width="7" height="7" rx="1" stroke-width="2"/>
                      <rect x="3" y="14" width="7" height="7" rx="1" stroke-width="2"/>
                    </svg>
                    @if($tab==='dashboard')
                      <div class="absolute -top-1 -right-1 w-2 h-2 bg-patungan-green rounded-full animate-pulse"></div>
                    @endif
                  </div>
                  <span class="font-semibold text-base">Dashboard</span>
                </a>

                <a href="{{ route('subscriptions.index') }}"
                   aria-current="{{ $tab==='subscriptions' ? 'page' : 'false' }}"
                   @class([
                      'group flex items-center gap-4 px-4 py-4 rounded-2xl transition-all duration-200 relative overflow-hidden',
                      'bg-gradient-to-r from-patungan-green/10 to-patungan-green/5 text-patungan-green border-l-4 border-patungan-green shadow-sm' => $tab==='subscriptions',
                      'text-patungan-grey hover:bg-patungan-bg-grey hover:text-patungan-black border-l-4 border-transparent hover:border-patungan-green/30' => $tab!=='subscriptions',
                   ])>
                  {{-- Enhanced subscription icon --}}
                  <div class="relative">
                    
                    <svg class="w-6 h-6 transition-transform group-hover:scale-110" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14"><path fill="currentColor" fill-rule="evenodd" d="M10.213 2.538A5.499 5.499 0 0 0 1.595 8.01a.75.75 0 0 1-1.474.277a6.999 6.999 0 0 1 11.163-6.821l.612-.612a.5.5 0 0 1 .854.353V3.5a.5.5 0 0 1-.5.5H9.957a.5.5 0 0 1-.353-.853zm2.791 2.577a.75.75 0 0 1 .876.598a6.999 6.999 0 0 1-11.164 6.821l-.612.613a.5.5 0 0 1-.854-.354V10.5a.5.5 0 0 1 .5-.5h2.293a.5.5 0 0 1 .354.854l-.61.609a5.499 5.499 0 0 0 8.618-5.472a.75.75 0 0 1 .6-.876ZM7.627 3.657a.75.75 0 0 0-1.5 0V4a1.704 1.704 0 0 0-.085 3.346l1.26.275a.32.32 0 0 1-.068.63H6.52a.32.32 0 0 1-.3-.212a.75.75 0 0 0-1.415.5a1.82 1.82 0 0 0 1.321 1.17v.362a.75.75 0 0 0 1.5 0v-.362a1.82 1.82 0 0 0-.005-3.553l-1.26-.276a.204.204 0 0 1 .044-.403h.828a.32.32 0 0 1 .3.212a.75.75 0 0 0 1.415-.5a1.82 1.82 0 0 0-1.322-1.17v-.36Z" clip-rule="evenodd"/></svg>
                    @if($tab==='subscriptions')
                      <div class="absolute -top-1 -right-1 w-2 h-2 bg-patungan-green rounded-full animate-pulse"></div>
                    @endif
                  </div>
                  <span class="font-semibold text-base">Langganan Saya</span>
                </a>

                <a href="{{ route('profile.edit') }}"
                   aria-current="{{ $tab==='settings' ? 'page' : 'false' }}"
                   @class([
                      'group flex items-center gap-4 px-4 py-4 rounded-2xl transition-all duration-200 relative overflow-hidden',
                      'bg-gradient-to-r from-patungan-green/10 to-patungan-green/5 text-patungan-green border-l-4 border-patungan-green shadow-sm' => $tab==='settings',
                      'text-patungan-grey hover:bg-patungan-bg-grey hover:text-patungan-black border-l-4 border-transparent hover:border-patungan-green/30' => $tab!=='settings',
                   ])>
                  {{-- Enhanced settings icon --}}
                  <div class="relative"> 
                    <svg class="w-5 h-5 transition-transform duration-200 group-hover:rotate-90"  xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="m20.35 8.923l-.366-.204l-.113-.064a2 2 0 0 1-.67-.66c-.018-.027-.034-.056-.066-.112a2 2 0 0 1-.3-1.157l.006-.425c.012-.68.018-1.022-.078-1.328a2 2 0 0 0-.417-.736c-.214-.24-.511-.412-1.106-.754l-.494-.285c-.592-.341-.889-.512-1.204-.577a2 2 0 0 0-.843.007c-.313.07-.606.246-1.191.596l-.003.002l-.354.211c-.056.034-.085.05-.113.066c-.278.155-.588.24-.907.25c-.032.002-.065.002-.13.002l-.13-.001a2 2 0 0 1-.91-.252c-.028-.015-.055-.032-.111-.066l-.357-.214c-.589-.354-.884-.53-1.199-.601a2 2 0 0 0-.846-.006c-.316.066-.612.238-1.205.582l-.003.001l-.488.283l-.005.004c-.588.34-.883.512-1.095.751a2 2 0 0 0-.415.734c-.095.307-.09.649-.078 1.333l.007.424c0 .065.003.097.002.128a2 2 0 0 1-.301 1.027c-.033.056-.048.084-.065.11a2 2 0 0 1-.675.664l-.112.063l-.361.2c-.602.333-.903.5-1.121.738a2 2 0 0 0-.43.73c-.1.307-.1.65-.099 1.338l.002.563c.001.683.003 1.024.104 1.329a2 2 0 0 0 .427.726c.218.236.516.402 1.113.734l.358.199c.061.034.092.05.121.068a2 2 0 0 1 .74.781l.067.12a2 2 0 0 1 .23 1.038l-.007.407c-.012.686-.017 1.03.079 1.337c.085.272.227.523.417.736c.214.24.512.411 1.106.754l.494.285c.593.341.889.512 1.204.577a2 2 0 0 0 .843-.007c.314-.07.607-.246 1.194-.598l.354-.212l.113-.066c.278-.154.588-.24.907-.25l.13-.001h.13c.318.01.63.097.91.252l.092.055l.376.226c.59.354.884.53 1.199.6a2 2 0 0 0 .846.008c.315-.066.613-.239 1.206-.583l.495-.287c.588-.342.883-.513 1.095-.752c.19-.213.33-.463.415-.734c.095-.305.09-.644.078-1.318l-.008-.44v-.127a2 2 0 0 1 .3-1.028l.065-.11a2 2 0 0 1 .675-.664l.11-.061l.002-.001l.361-.2c.602-.334.903-.5 1.122-.738c.194-.21.34-.46.429-.73c.1-.305.1-.647.098-1.327l-.002-.574c-.001-.683-.002-1.025-.103-1.33a2 2 0 0 0-.428-.725c-.217-.236-.515-.402-1.111-.733z"/><path d="M8 12a4 4 0 1 0 8 0a4 4 0 0 0-8 0"/></g></svg>
                    @if($tab==='settings')
                      <div class="absolute -top-1 -right-1 w-2 h-2 bg-patungan-green rounded-full animate-pulse"></div>
                    @endif
                  </div>
                  <span class="font-semibold text-base">Pengaturan</span>
                </a>
              </div>
            </nav>

            {{-- Enhanced info card with better styling --}}
            <div class="mt-6 rounded-3xl border border-patungan-border bg-gradient-to-br from-white to-patungan-bg-grey p-6 shadow-sm">
              <div class="flex items-start gap-3">
                <div class="flex-shrink-0 w-10 h-10 bg-patungan-green/10 rounded-2xl flex items-center justify-center">
                  <svg class="w-5 h-5 text-patungan-green" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                </div>
                <div>
                  <h3 class="font-semibold text-patungan-black text-sm mb-1">Tips</h3>
                  <p class="text-sm text-patungan-grey leading-relaxed">
                    Gunakan menu untuk mengelola akun, langganan, dan pengaturan kamu dengan mudah.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </aside>

        {{-- Enhanced main content area --}}
        <main class="min-w-0">
          @if ($tab === 'dashboard')
            @include('profile.partials.dashboard-content')
          @elseif ($tab === 'subscriptions')
            @include('profile.partials.subscriptions-content')
          @elseif ($tab === 'settings')
            @include('profile.partials.settings-content')
          @else
            <div class="rounded-3xl border border-patungan-border bg-white p-8 text-center shadow-sm">
              <div class="w-16 h-16 bg-patungan-grey/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-patungan-grey" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.291-1.007-5.824-2.709"/>
                </svg>
              </div>
              <p class="text-patungan-grey font-medium">Konten tidak ditemukan.</p>
            </div>
          @endif
        </main>
      </div>
=======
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
>>>>>>> b62e75c40ae6653458a3a190c3ec442bcb2d6a2f
    </div>
</div>

<<<<<<< HEAD
  {{-- Enhanced bottom navigation with better styling and animations --}}
  <nav class="fixed inset-x-0 bottom-0 z-50 lg:hidden border-t border-patungan-border bg-white/95 backdrop-blur-xl supports-[backdrop-filter]:bg-white/80 shadow-2xl">
    <div class="relative">
      {{-- Active indicator background --}}
      <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-patungan-green/20 via-patungan-green to-patungan-green/20"></div>
      
      <ul class="grid grid-cols-3 px-2 py-1">
        <li>
          <a href="{{ route('dashboard') }}"
             aria-current="{{ $tab==='dashboard' ? 'page' : 'false' }}"
             class="group flex flex-col items-center gap-1 py-3 px-2 text-xs transition-all duration-200 {{ $tab==='dashboard' ? 'text-patungan-green' : 'text-patungan-grey' }}">
            <div class="relative p-2 rounded-2xl transition-all duration-200 {{ $tab==='dashboard' ? 'bg-patungan-green/10 scale-110' : 'group-hover:bg-patungan-bg-grey group-hover:scale-105' }}">
              <svg class="w-5 h-5 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <rect x="3" y="3" width="7" height="7" rx="1" stroke-width="2"/>
                <rect x="14" y="3" width="7" height="7" rx="1" stroke-width="2"/>
                <rect x="14" y="14" width="7" height="7" rx="1" stroke-width="2"/>
                <rect x="3" y="14" width="7" height="7" rx="1" stroke-width="2"/>
              </svg>
              @if($tab==='dashboard')
                <div class="absolute -top-1 -right-1 w-2 h-2 bg-patungan-green rounded-full animate-pulse"></div>
              @endif
            </div>
            <span class="font-medium">Dashboard</span>
          </a>
        </li>
        <li>
          <a href="{{ route('subscriptions.index') }}"
             aria-current="{{ $tab==='subscriptions' ? 'page' : 'false' }}"
             class="group flex flex-col items-center gap-1 py-3 px-2 text-xs transition-all duration-200 {{ $tab==='subscriptions' ? 'text-patungan-green' : 'text-patungan-grey' }}">
            <div class="relative p-2 rounded-2xl transition-all duration-200 {{ $tab==='subscriptions' ? 'bg-patungan-green/10 scale-110' : 'group-hover:bg-patungan-bg-grey group-hover:scale-105' }}">
             <svg class="w-6 h-6 transition-transform group-hover:scale-110" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14"><path fill="currentColor" fill-rule="evenodd" d="M10.213 2.538A5.499 5.499 0 0 0 1.595 8.01a.75.75 0 0 1-1.474.277a6.999 6.999 0 0 1 11.163-6.821l.612-.612a.5.5 0 0 1 .854.353V3.5a.5.5 0 0 1-.5.5H9.957a.5.5 0 0 1-.353-.853zm2.791 2.577a.75.75 0 0 1 .876.598a6.999 6.999 0 0 1-11.164 6.821l-.612.613a.5.5 0 0 1-.854-.354V10.5a.5.5 0 0 1 .5-.5h2.293a.5.5 0 0 1 .354.854l-.61.609a5.499 5.499 0 0 0 8.618-5.472a.75.75 0 0 1 .6-.876ZM7.627 3.657a.75.75 0 0 0-1.5 0V4a1.704 1.704 0 0 0-.085 3.346l1.26.275a.32.32 0 0 1-.068.63H6.52a.32.32 0 0 1-.3-.212a.75.75 0 0 0-1.415.5a1.82 1.82 0 0 0 1.321 1.17v.362a.75.75 0 0 0 1.5 0v-.362a1.82 1.82 0 0 0-.005-3.553l-1.26-.276a.204.204 0 0 1 .044-.403h.828a.32.32 0 0 1 .3.212a.75.75 0 0 0 1.415-.5a1.82 1.82 0 0 0-1.322-1.17v-.36Z" clip-rule="evenodd"/></svg>
              </svg>
              @if($tab==='subscriptions')
                <div class="absolute -top-1 -right-1 w-2 h-2 bg-patungan-green rounded-full animate-pulse"></div>
              @endif
            </div>
            <span class="font-medium">Langganan</span>
          </a>
        </li>
        <li>
          <a href="{{ route('profile.edit') }}"
             aria-current="{{ $tab==='settings' ? 'page' : 'false' }}"
             class="group flex flex-col items-center gap-1 py-3 px-2 text-xs transition-all duration-200 {{ $tab==='settings' ? 'text-patungan-green' : 'text-patungan-grey' }}">
            <div class="relative p-2 rounded-2xl transition-all duration-200 {{ $tab==='settings' ? 'bg-patungan-green/10 scale-110' : 'group-hover:bg-patungan-bg-grey group-hover:scale-105' }}">
              {{-- <svg class="w-5 h-5 transition-transform duration-200 group-hover:rotate-90" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <circle cx="12" cy="12" r="3" stroke-width="2"/>
                <path stroke-width="2" d="m12 1 0 6m0 6 0 6m11-7-6 0m-6 0-6 0m15.5-3.5-4.5 4.5m-6-6-4.5 4.5m15.5 3.5-4.5-4.5m-6 6-4.5-4.5"/>
              </svg> --}}
              <svg class="w-5 h-5 transition-transform duration-200 group-hover:rotate-90"  xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="m20.35 8.923l-.366-.204l-.113-.064a2 2 0 0 1-.67-.66c-.018-.027-.034-.056-.066-.112a2 2 0 0 1-.3-1.157l.006-.425c.012-.68.018-1.022-.078-1.328a2 2 0 0 0-.417-.736c-.214-.24-.511-.412-1.106-.754l-.494-.285c-.592-.341-.889-.512-1.204-.577a2 2 0 0 0-.843.007c-.313.07-.606.246-1.191.596l-.003.002l-.354.211c-.056.034-.085.05-.113.066c-.278.155-.588.24-.907.25c-.032.002-.065.002-.13.002l-.13-.001a2 2 0 0 1-.91-.252c-.028-.015-.055-.032-.111-.066l-.357-.214c-.589-.354-.884-.53-1.199-.601a2 2 0 0 0-.846-.006c-.316.066-.612.238-1.205.582l-.003.001l-.488.283l-.005.004c-.588.34-.883.512-1.095.751a2 2 0 0 0-.415.734c-.095.307-.09.649-.078 1.333l.007.424c0 .065.003.097.002.128a2 2 0 0 1-.301 1.027c-.033.056-.048.084-.065.11a2 2 0 0 1-.675.664l-.112.063l-.361.2c-.602.333-.903.5-1.121.738a2 2 0 0 0-.43.73c-.1.307-.1.65-.099 1.338l.002.563c.001.683.003 1.024.104 1.329a2 2 0 0 0 .427.726c.218.236.516.402 1.113.734l.358.199c.061.034.092.05.121.068a2 2 0 0 1 .74.781l.067.12a2 2 0 0 1 .23 1.038l-.007.407c-.012.686-.017 1.03.079 1.337c.085.272.227.523.417.736c.214.24.512.411 1.106.754l.494.285c.593.341.889.512 1.204.577a2 2 0 0 0 .843-.007c.314-.07.607-.246 1.194-.598l.354-.212l.113-.066c.278-.154.588-.24.907-.25l.13-.001h.13c.318.01.63.097.91.252l.092.055l.376.226c.59.354.884.53 1.199.6a2 2 0 0 0 .846.008c.315-.066.613-.239 1.206-.583l.495-.287c.588-.342.883-.513 1.095-.752c.19-.213.33-.463.415-.734c.095-.305.09-.644.078-1.318l-.008-.44v-.127a2 2 0 0 1 .3-1.028l.065-.11a2 2 0 0 1 .675-.664l.11-.061l.002-.001l.361-.2c.602-.334.903-.5 1.122-.738c.194-.21.34-.46.429-.73c.1-.305.1-.647.098-1.327l-.002-.574c-.001-.683-.002-1.025-.103-1.33a2 2 0 0 0-.428-.725c-.217-.236-.515-.402-1.111-.733z"/><path d="M8 12a4 4 0 1 0 8 0a4 4 0 0 0-8 0"/></g></svg>
              @if($tab==='settings')
                <div class="absolute -top-1 -right-1 w-2 h-2 bg-patungan-green rounded-full animate-pulse"></div>
              @endif
            </div>
            <span class="font-medium">Pengaturan</span>
          </a>
        </li>
      </ul>
    </div>
  </nav>
@endsection
=======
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
>>>>>>> b62e75c40ae6653458a3a190c3ec442bcb2d6a2f
