<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>{{ $store->name }} - Tienda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary: {{ $store->primary_color ?? '#FF6000' }};
            --bg: {{ $store->background_color ?? '#f9f9f9' }};
            --text: {{ $store->text_color ?? '#333333' }};
        }
        body {
            background-color: var(--bg);
            color: var(--text);
            transition: background 0.2s, color 0.2s;
        }
        .btn-primary {
            background-color: var(--primary);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
        body.dark {
            background-color: #222 !important;
            color: #fff !important;
        }
        body.dark .bg-white, body.dark .bg-gray-200, body.dark .bg-gray-100 {
            background-color: #222 !important;
        }
        body.dark .text-gray-900, body.dark .text-black, body.dark .text-gray-700, body.dark .text-gray-600, body.dark .text-gray-500 {
            color: #fff !important;
        }
        body.dark .rounded-xl, body.dark .shadow-md {
            background-color: #222 !important;
            color: #fff !important;
        }
        body.dark .btn-primary {
            background-color: #FF6000 !important;
            color: #fff !important;
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Banner de portada -->
    <div class="relative h-64 bg-gray-200">
        @if($store->cover_image)
            <img src="{{ asset('storage/' . $store->cover_image) }}" alt="Portada" class="w-full h-full object-cover">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
        @if($store->logo)
            <div class="absolute -bottom-16 left-6 w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-lg">
                <img src="{{ asset('storage/' . $store->logo) }}" alt="Logo" class="w-full h-full object-cover">
            </div>
        @endif
    </div>
    <div class="pt-20 px-6 pb-12 max-w-6xl mx-auto">
        <div class="mb-6 flex items-center gap-4">
            <a href="{{ route('products.index') }}" class="inline-block px-4 py-2 rounded bg-orange-500 text-white font-semibold hover:bg-orange-600 transition">Inicio</a>
        </div>
        <h1 class="text-4xl font-black mt-4" style="color: var(--primary)">
            {{ $store->name }}
        </h1>
        <div class="my-4 flex items-center gap-4">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode(route('public.store.show', ['slug' => $store->slug])) }}" alt="QR Tienda" class="rounded shadow">
            <span class="text-gray-500 text-sm">Escanea para ver el catálogo</span>
        </div>
        @if($store->description)
            <p class="text-lg mt-2 text-gray-700">
                {{ $store->description }}
            </p>
        @endif
        <h2 class="text-2xl font-semibold mt-12 mb-6" style="color: var(--primary)">
            🛍️ Productos Disponibles
        </h2>
        @if($store->user->products->isEmpty())
            <p class="text-center text-gray-500 py-8">Esta tienda aún no tiene productos.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($store->user->products as $product)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden transform hover:scale-105 transition">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                        @endif
                        <div class="p-5">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $product->name }}</h3>
                            <p class="text-gray-600 dark:text-gray-300 mt-1">{{ $product->description }}</p>
                            <p class="text-2xl font-bold mt-3" style="color: var(--primary)">
                                ${{ number_format($product->price, 0, ',', '.') }}
                            </p>
                            <a 
                                href="https://wa.me/{{ $store->user->phone ?? '573000000000' }}?text=Hola,%20quiero%20comprar%20{{ urlencode($product->name) }}"
                                target="_blank"
                                class="btn-primary block text-center mt-4"
                            >
                                📱 Contactar por WhatsApp
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    <script>
        // Detecta el modo guardado por el dashboard y lo aplica automáticamente
        window.addEventListener('DOMContentLoaded', function() {
            if(localStorage.getItem('theme') === 'dark') {
                document.body.classList.add('dark');
            }
        });
    </script>
</body>
</html>