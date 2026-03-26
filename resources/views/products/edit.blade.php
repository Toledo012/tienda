<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar producto</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('inventory.products.update', $product) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    @include('products.partials.form', ['product' => $product])
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">Actualizar</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
