<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Gerente</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-700">Panel administrativo con visibilidad global de la tienda.</p>
                <div class="mt-4 flex flex-wrap gap-4">
                    <a class="text-blue-600 hover:underline" href="{{ route('manager.users.index') }}">Ver usuarios</a>
                    <a class="text-blue-600 hover:underline" href="{{ route('manager.users.create') }}">Crear empleado</a>
                    <a class="text-blue-600 hover:underline" href="{{ route('inventory.products.index') }}">Gestionar catálogo</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Usuarios totales</p>
                    <p class="text-2xl font-bold">{{ $totalUsers }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Clientes</p>
                    <p class="text-2xl font-bold">{{ $totalClients }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Empleados</p>
                    <p class="text-2xl font-bold">{{ $totalEmployees }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Productos</p>
                    <p class="text-2xl font-bold">{{ $totalProducts }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
