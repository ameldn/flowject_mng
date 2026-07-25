<x-filament::page>
    @if (!$isAdmin)
        <div class="p-4 mb-6 bg-green-100 border border-green-300 rounded-md text-green-800">
            Selamat mengerjakan! Semoga harimu produktif 💼✨
        </div>
    @else
        <div class="text-gray-700 text-lg">
            Selamat datang Admin! Silakan kelola data melalui panel di sebelah kiri.
        </div>
    @endif
</x-filament::page>
