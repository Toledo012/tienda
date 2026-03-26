<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inventario de Productos</h2>
            <a href="{{ route('inventory.products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md">Nuevo producto</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if (session('status'))
                    <p class="mb-4 text-green-700">{{ session('status') }}</p>
                @endif
                <div class="overflow-x-auto">
                    <table class="w-full border">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="p-3 border text-left">Nombre</th>
                                <th class="p-3 border text-left">Precio</th>
                                <th class="p-3 border text-left">Stock</th>
                                <th class="p-3 border text-left">Estado</th>
                                <th class="p-3 border text-left">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td class="p-3 border">{{ $product->name }}</td>
                                    <td class="p-3 border">${{ number_format((float) $product->price, 2) }}</td>
                                    <td class="p-3 border">{{ $product->stock }}</td>
                                    <td class="p-3 border">{{ $product->is_active ? 'Activo' : 'Inactivo' }}</td>
                                    <td class="p-3 border">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('inventory.products.show', $product) }}" class="text-blue-600 hover:underline">Ver</a>
                                            <a href="{{ route('inventory.products.edit', $product) }}" class="text-blue-600 hover:underline">Editar</a>
                                            <form method="POST" action="{{ route('inventory.products.destroy', $product) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $products->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
