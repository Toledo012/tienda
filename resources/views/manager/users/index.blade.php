<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Usuarios</h2>
            <a href="{{ route('manager.users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md">Crear empleado</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if (session('status'))
                    <p class="mb-4 text-green-700">{{ session('status') }}</p>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full border">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left p-3 border">Nombre</th>
                                <th class="text-left p-3 border">Email</th>
                                <th class="text-left p-3 border">Rol</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td class="p-3 border">{{ $user->name }}</td>
                                    <td class="p-3 border">{{ $user->email }}</td>
                                    <td class="p-3 border capitalize">{{ $user->role }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
