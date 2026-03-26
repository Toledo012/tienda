<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Cliente</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-700">Bienvenido. Desde aquí puedes gestionar tu perfil, carrito y búsqueda de productos.</p>
                <div class="mt-4 flex flex-wrap gap-4">
                    <a class="text-blue-600 hover:underline" href="{{ route('profile.edit') }}">Ver perfil</a>
                    <a class="text-blue-600 hover:underline" href="{{ route('client.cart') }}">Ir al carrito</a>
                    <a class="text-blue-600 hover:underline" href="{{ route('client.products.index') }}">Buscar productos</a>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">Productos destacados</h3>
                <ul class="space-y-2">
                    @forelse ($featuredProducts as $product)
                        <li class="border rounded-md p-3">
                            <span class="font-medium">{{ $product->name }}</span>
                            <span class="text-gray-600"> - ${{ number_format((float) $product->price, 2) }}</span>
                        </li>
                    @empty
                        <li class="text-gray-600">No hay productos destacados por ahora.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
