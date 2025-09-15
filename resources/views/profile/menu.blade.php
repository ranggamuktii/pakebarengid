@php
$rawTab = $tab ?? request('tab');
$tab = in_array($rawTab, ['dashboard','subscriptions','settings']) ? $rawTab : 'dashboard';

$isActive = function (string $name) use ($tab) {
return $tab === $name ? 'bg-patungan-orange/10 text-patungan-green' : 'text-patungan-grey';
};
@endphp

<div class="container mx-auto px-16 mt-6">
    <div class="flex gap-6">
        {{-- === NAV KIRI === --}}
        <aside class="w-64">
            <div class="bg-white border border-patungan-border rounded-xl p-4">

                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl {{ $isActive('dashboard') }}"
                    aria-current="{{ $tab==='dashboard' ? 'page' : 'false' }}">
                    {{-- icon dashboard --}}
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M3 3h8v8H3V3zm10 0h8v5h-8V3zM3 13h5v8H3v-8zm7 0h11v8H10v-8z" stroke="currentColor" stroke-width="1.5" fill="none" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                {{-- Subscriptions --}}
                <a href="{{ route('subscriptions.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl mt-2 {{ $isActive('subscriptions') }}"
                    aria-current="{{ $tab==='subscriptions' ? 'page' : 'false' }}">
                    {{-- icon subscriptions --}}
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                    <span>Subscriptions</span>
                </a>

                <div class="border border-patungan-border my-4"></div>

                {{-- Settings / Profile (route sudah ada: profile.edit) --}}
                <a href="{{ route('profile.menu', ['tab'=>'settings']) }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl mt-2 {{ $isActive('settings') }}"
                    aria-current="{{ $tab==='settings' ? 'page' : 'false' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 8a4 4 0 100-8 4 4 0 000 8zM3 21a9 9 0 1118 0" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                    <span>Settings / Profile</span>
                </a>

                <div class="border border-patungan-border my-4"></div>

                {{-- Kembali ke Beranda (index) --}}
                <a href="{{ route('front.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl mt-2 text-patungan-grey">
                    {{-- icon home --}}
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>

                <div class="border border-patungan-border my-4"></div>

                {{-- Logout (POST) --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left flex items-center gap-3 px-4 py-3 rounded-xl text-patungan-grey">
                        {{-- icon logout --}}
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M15 17l5-5-5-5M20 12H9M4 4h5v16H4z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>

            </div>
        </aside>

        {{-- === KONTEN KANAN === --}}
        <section class="flex-1">
            <div class="bg-white border border-patungan-border rounded-xl">

                <hr class="border border-patungan-border" />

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

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btns = {
            dashboard: document.getElementById('tab-dashboard'),
            subscriptions: document.getElementById('tab-subscriptions')
        };
        const secs = {
            dashboard: document.getElementById('section-dashboard'),
            subscriptions: document.getElementById('section-subscriptions')
        };
        const setActive = (name) => {
            secs.dashboard.hidden = name !== 'dashboard';
            secs.subscriptions.hidden = name !== 'subscriptions';

            btns.dashboard.classList.toggle('bg-patungan-orange/10', name === 'dashboard');
            btns.dashboard.classList.toggle('text-patungan-green', name === 'dashboard');
            btns.dashboard.classList.toggle('text-patungan-grey', name !== 'dashboard');

            btns.subscriptions.classList.toggle('bg-patungan-orange/10', name === 'subscriptions');
            btns.subscriptions.classList.toggle('text-patungan-green', name === 'subscriptions');
            btns.subscriptions.classList.toggle('text-patungan-grey', name !== 'subscriptions');

            const url = new URL(window.location.href);
            url.searchParams.set('tab', name);
            history.replaceState(null, '', url.toString());
        };

        Object.entries(btns).forEach(([name, el]) => {
            if (!el) return;
            el.addEventListener('click', (e) => {
                // biarkan Ctrl/Meta+Click untuk open new tab
                if (e.metaKey || e.ctrlKey) return;
                e.preventDefault();
                setActive(name);
            });
        });
    });
</script>