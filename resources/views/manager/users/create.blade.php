<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Crear cuenta de empleado</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('manager.users.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium mb-1" for="name">Nombre</label>
                        <input class="border rounded-md px-3 py-2 w-full" id="name" name="name" type="text" value="{{ old('name') }}" required>
                        @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1" for="email">Email</label>
                        <input class="border rounded-md px-3 py-2 w-full" id="email" name="email" type="email" value="{{ old('email') }}" required>
                        @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1" for="password">Contraseña</label>
                        <input class="border rounded-md px-3 py-2 w-full" id="password" name="password" type="password" required>
                        @error('password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1" for="password_confirmation">Confirmar contraseña</label>
                        <input class="border rounded-md px-3 py-2 w-full" id="password_confirmation" name="password_confirmation" type="password" required>
                    </div>
                    <div>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">Crear empleado</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
