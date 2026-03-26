<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tienda - Inicio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
    <div class="max-w-6xl mx-auto p-6 space-y-10">
        <header class="bg-white p-6 rounded-lg shadow">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold">Tienda E-commerce</h1>
                    <p class="text-gray-600 mt-1">Catálogo público y acceso por roles.</p>
                </div>
                <nav class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">Ir al dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Iniciar sesión</a>
                        <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Registrarse</a>
                    @endauth
                </nav>
            </div>
        </header>

        <section class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-3">Productos</h2>
            @if ($products->isEmpty())
                <p class="text-gray-600">No hay productos activos publicados.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($products as $product)
                        <article class="border rounded-md p-4">
                            <h3 class="font-semibold">{{ $product->name }}</h3>
                            <p class="text-sm text-gray-600 mt-1">{{ $product->description ?: 'Sin descripción' }}</p>
                            <p class="mt-2 font-medium">${{ number_format((float) $product->price, 2) }}</p>
                            <p class="text-sm text-gray-500">Stock: {{ $product->stock }}</p>
                            <div class="mt-3">
                                @auth
                                    @if (auth()->user()->isCliente())
                                        <a href="{{ route('client.products.index') }}" class="text-sm text-blue-600 hover:underline">Ver en tienda</a>
                                    @else
                                        <a href="{{ route('dashboard') }}" class="text-sm text-blue-600 hover:underline">Ir a panel interno</a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:underline">Inicia sesión para comprar</a>
                                @endauth
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="bg-white p-6 rounded-lg shadow space-y-3">
            <h2 class="text-xl font-semibold">Quiénes somos</h2>
            <p class="text-gray-700">Somos una tienda digital enfocada en ventas en línea y atención al cliente.</p>
            <h2 class="text-xl font-semibold pt-2">Contáctanos</h2>
            <p class="text-gray-700">Email: contacto@tienda.local | Teléfono: +52 55 0000 0000</p>
        </section>
    </div>
</body>
</html>
