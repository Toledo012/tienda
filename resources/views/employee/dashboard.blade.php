<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Empleado</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-700">Opciones operativas para inventario y solicitudes de compra.</p>
                <div class="mt-4 flex flex-wrap gap-4">
                    <a class="text-blue-600 hover:underline" href="{{ route('inventory.products.index') }}">Gestionar inventario</a>
                    <a class="text-blue-600 hover:underline" href="{{ route('employee.purchase-requests.index') }}">Revisar solicitudes</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Productos totales</p>
                    <p class="text-2xl font-bold">{{ $totalProducts }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Productos activos</p>
                    <p class="text-2xl font-bold">{{ $activeProducts }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Stock bajo (&lt;10)</p>
                    <p class="text-2xl font-bold">{{ $lowStockProducts }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
