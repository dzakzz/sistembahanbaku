<x-filament-widgets::widget>
    <x-filament::section>
        <div class="py-2">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-gray-950 dark:text-white sm:text-2xl">
                    Selamat datang, {{ filament()->auth()->user()->name }}!
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Sistem Informasi Manajemen Bahan Baku - <strong>CV. Bengawan Jaya Abadi</strong>
                </p>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
