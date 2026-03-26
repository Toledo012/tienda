<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catálogo de Productos</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="{{ route('client.products.index') }}" class="flex gap-3">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Buscar por nombre o descripción"
                        class="border rounded-md px-3 py-2 w-full"
                    >
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">Buscar</button>
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <ul class="space-y-3">
                    @forelse ($products as $product)
                        <li class="border rounded-md p-4">
                            <h3 class="font-semibold">{{ $product->name }}</h3>
                            <p class="text-sm text-gray-600">{{ $product->description ?: 'Sin descripción' }}</p>
                            <p class="mt-2">${{ number_format((float) $product->price, 2) }} | Stock: {{ $product->stock }}</p>
                        </li>
                    @empty
                        <li class="text-gray-600">No hay productos disponibles para la búsqueda actual.</li>
                    @endforelse
                </ul>
                <div class="mt-4">{{ $products->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
