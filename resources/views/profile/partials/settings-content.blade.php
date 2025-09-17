{{-- resources/views/front/partials/settings-content.blade.php --}}
<main class="w-full mx-auto px-4 md:px-16 mt-6">
    <h1 class="text-2xl font-bold text-patungan-violet mb-4">Pengaturan Akun</h1>

    <div class="grid grid-cols-1 gap-6">
        {{-- ====== UPDATE PROFILE INFORMATION ====== --}}
        <section aria-labelledby="profile-info" class="rounded-xl border border-patungan-border bg-white p-6">
            <h2 id="profile-info" class="text-lg font-semibold text-patungan-black mb-4">
                Informasi Profil
            </h2>
            @include('profile.partials.update-profile-information-form')
        </section>

        {{-- ====== UPDATE PASSWORD ====== --}}
        <section aria-labelledby="password" class="rounded-xl border border-patungan-border bg-white p-6">
            <h2 id="password" class="text-lg font-semibold text-patungan-black mb-4">
                Ubah Kata Sandi
            </h2>
            @include('profile.partials.update-password-form')
        </section>

        {{-- ====== DELETE ACCOUNT ====== --}}
        <section aria-labelledby="danger" class="rounded-xl border border-patungan-border bg-white p-6">
            <h2 id="danger" class="text-lg font-semibold text-red-600 mb-4">
                Hapus Akun
            </h2>
            @include('profile.partials.delete-user-form')
        </section>
    </div>
</main>
