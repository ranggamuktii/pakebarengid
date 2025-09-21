<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-patungan-green border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-patungan-green active:bg-patungan-green focus:outline-none focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
