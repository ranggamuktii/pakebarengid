<x-app-layout>
    <div class="container mx-auto max-w-md py-10">
        <h1 class="text-2xl font-semibold mb-4">Verifikasi Admin 2FA</h1>

        @if (session('status'))
        <div class="mb-4 text-sm text-green-600">
            {{ session('status') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="mb-4 text-sm text-red-600">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.2fa.verify') }}" class="space-y-4">
            @csrf

            <p class="text-sm text-gray-700">
                Masukkan kode 6 digit yang kami kirim ke email admin kamu.
            </p>

            <div>
                <label for="code" class="block text-sm font-medium text-gray-700">Kode Verifikasi</label>
                <input id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="6"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required autofocus>
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    Verifikasi
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.2fa.send') }}" class="mt-4">
            @csrf
            <button type="submit" class="text-sm text-gray-600 hover:underline">
                Kirim ulang kode
            </button>
        </form>
    </div>
</x-app-layout>