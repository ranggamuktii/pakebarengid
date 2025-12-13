<x-filament::page>
    <div class="flex justify-center items-center min-h-[70vh] px-4">
        <div class="w-full max-w-lg mt-12">
            <div
                class="relative bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-800 overflow-hidden">
                {{-- Content --}}
                <div class="px-10 py-10">
                    <form wire:submit.prevent="save" class="space-y-8">
                        {{ $this->form }}

                        <x-filament::button
                            type="submit"
                            color="primary"
                            size="lg"
                            class="w-full mt-4">
                            Simpan
                        </x-filament::button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-filament::page>