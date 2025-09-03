@extends('layouts.app')

@section('title', 'Mis Productos')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Mis Productos</h1>

    <a href="{{ route('products.create') }}" class="px-4 py-2 bg-orange-500 text-white rounded-lg mb-4 inline-block hover:bg-orange-600">+ Nuevo Producto</a>

    @if(session('success'))
        <div class="mb-4 p-2 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    <table class="w-full border border-[var(--cp-bg-200)] rounded-lg overflow-hidden">
        <thead class="bg-[var(--cp-bg-100)]">
            <tr>
                <th class="p-3 text-left">Imagen</th>
                <th class="p-3 text-left">Nombre</th>
                <th class="p-3 text-left">Precio</th>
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
                    <td class="p-3">{{ $product->description ?? '-' }}</td>
                    <td class="p-3 flex gap-2">
                        <!-- Botón Editar Naranja -->
                        <a href="{{ route('products.edit', $product) }}" class="px-2 py-1 bg-orange-500 hover:bg-orange-600 text-white rounded">Editar</a>
                        <!-- Botón Eliminar Naranja -->
                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('¿Eliminar producto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-2 py-1 bg-orange-500 hover:bg-orange-600 text-white rounded">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-3 text-center text-gray-500">No tienes productos aún.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
