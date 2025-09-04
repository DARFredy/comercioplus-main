@extends('layouts.app')

@section('title', 'Mis Productos')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <div class="flex items-center gap-4 mb-6">
        @if(auth()->user()->store && auth()->user()->store->logo)
            <img src="{{ asset('storage/' . auth()->user()->store->logo) }}" alt="Logo" class="h-16 w-16 rounded-full object-cover border">
        @endif
        @if(auth()->user()->store)
            <h1 class="text-2xl font-bold">{{ auth()->user()->store->name }}</h1>
        @endif
        <!-- Botón naranja Editar Tienda -->
        @if(auth()->user()->store)
            <a href="{{ route('store.edit', auth()->user()->store->id) }}" class="ml-4 px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 font-semibold">Editar Tienda</a>
        @endif

        <!-- Botón de Configuraciones (tuerca moderno naranja con texto blanco) -->
        <button 
            type="button" 
            id="openSettings" 
            class="ml-2 p-2 rounded-full bg-orange-500 hover:bg-orange-600 shadow-lg relative group transition text-white"
            aria-label="Configuraciones"
            style="outline:none;border:none;"
        >
            <!-- Tooltip -->
            <span class="absolute -top-8 left-1/2 -translate-x-1/2 px-2 py-1 rounded bg-black text-white text-xs opacity-0 group-hover:opacity-100 transition pointer-events-none z-10">
                Configuraciones
            </span>
            <!-- Ícono de tuerca -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white transition group-hover:animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <circle cx="12" cy="12" r="3.2" stroke="currentColor" stroke-width="2" fill="none"/>
                <path stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h0a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h0a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v0a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
            </svg>
        </button>

        <!-- Botón de Notificaciones (moderno naranja con campana blanca) -->
        <button 
            type="button" 
            onclick="alert('No hay notificaciones nuevas')" 
            class="ml-2 p-2 rounded-full bg-orange-500 hover:bg-orange-600 shadow-lg relative group transition text-white"
        >
            <!-- Tooltip -->
            <span class="absolute -top-8 left-1/2 -translate-x-1/2 px-2 py-1 rounded bg-black text-white text-xs opacity-0 group-hover:opacity-100 transition pointer-events-none z-10">
                Notificaciones
            </span>
            <!-- Ícono campana -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
        </button>
    </div>

    <h1 class="text-2xl font-bold mb-6">Mis Productos</h1>
    <a href="{{ route('products.create') }}" class="px-4 py-2 bg-orange-500 text-white rounded-lg mb-4 inline-block hover:bg-orange-600 font-bold">+ Nuevo Producto</a>

    @if(session('success'))
        <div class="mb-4 p-2 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    <table class="w-full border border-[var(--cp-bg-200)] rounded-lg overflow-hidden">
        <thead class="bg-[var(--cp-bg-100)]">
            <tr>
                <th class="p-3 text-left">Imagen</th>
                <th class="p-3 text-left">Nombre</th>
                <th class="p-3 text-left">Precio</th>
                <th class="p-3 text-left">Stock</th>
                <th class="p-3 text-left">Descripción</th>
                <th class="p-3 text-left">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr class="border-t border-[var(--cp-bg-200)]">
                    <td class="p-3">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-16 w-16 object-cover rounded">
                        @else
                            <span class="text-gray-400">Sin imagen</span>
                        @endif
                    </td>
                    <td class="p-3">{{ $product->name }}</td>
                    <td class="p-3">${{ $product->price }}</td>
                    <td class="p-3">{{ $product->stock }}</td>
                    <td class="p-3">{{ $product->description ?? '-' }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('products.edit', $product) }}" class="px-2 py-1 bg-orange-500 hover:bg-orange-600 text-white font-bold rounded">Editar</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('¿Eliminar producto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-2 py-1 bg-orange-500 hover:bg-orange-600 text-white font-bold rounded">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-3 text-center text-gray-500">No tienes productos aún.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Configuraciones -->
<div id="settingsModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-gray-900 rounded-lg p-6 w-full max-w-xs relative shadow-xl">
        <button 
            class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 dark:text-gray-300"
            onclick="document.getElementById('settingsModal').classList.add('hidden')"
        >&times;</button>
        <h2 class="text-xl font-bold mb-4 text-center dark:text-white">Configuraciones</h2>
        <div class="mb-4">
            <label class="block font-semibold mb-2 dark:text-white">Idioma actual</label>
            <select id="langSelect" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:text-white">
                <option value="es">Español</option>
                <option value="en">English</option>
            </select>
            <div class="mt-2 text-sm dark:text-white">
                <span id="currentLang" class="font-bold px-2 py-1 rounded bg-orange-500 text-white">Español</span>
            </div>
        </div>
        <div class="mb-4">
            <label class="block font-semibold mb-2 dark:text-white">Modo</label>
            <div class="flex gap-2">
                <button type="button" id="lightModeBtn" class="px-3 py-2 rounded bg-orange-500 text-white font-bold hover:bg-orange-600">Claro</button>
                <button type="button" id="darkModeBtn" class="px-3 py-2 rounded bg-gray-800 text-white hover:bg-gray-900">Oscuro</button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('openSettings')?.addEventListener('click', function() {
    document.getElementById('settingsModal').classList.remove('hidden');
});

function applyDarkMode(isDark) {
    if(isDark){
        document.body.classList.add('dark');
        document.body.style.backgroundColor = '#222';
        document.body.style.color = '#fff';
    }else{
        document.body.classList.remove('dark');
        document.body.style.backgroundColor = '';
        document.body.style.color = '';
    }
}

function updateLangUI() {
    const lang = localStorage.getItem('lang') || 'es';
    const currentLang = document.getElementById('currentLang');
    const langSelect = document.getElementById('langSelect');
    if (langSelect) langSelect.value = lang;
    if (currentLang) currentLang.textContent = lang === 'en' ? 'English' : 'Español';
}

document.getElementById('lightModeBtn')?.addEventListener('click', function() {
    applyDarkMode(false);
    localStorage.setItem('theme', 'light');
});
document.getElementById('darkModeBtn')?.addEventListener('click', function() {
    applyDarkMode(true);
    localStorage.setItem('theme', 'dark');
});
document.getElementById('langSelect')?.addEventListener('change', function(e){
    localStorage.setItem('lang', e.target.value);
    updateLangUI();
    alert('Idioma cambiado a: ' + (e.target.value === 'en' ? 'English' : 'Español'));
});
window.addEventListener('DOMContentLoaded', function() {
    if(localStorage.getItem('theme') === 'dark') {
        applyDarkMode(true);
    }
    updateLangUI();
});
</script>
@endsection
