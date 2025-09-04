@extends('layouts.app')

@section('title', $store->name)

@section('content')
<div class="bg-background">
  <section class="border-b">
    <div class="relative h-48 md:h-64 w-full">
      @if(!empty($store->cover_image))
        <img src="{{ asset('storage/'.$store->cover_image) }}" alt="Portada de {{ $store->name }}" class="absolute inset-0 w-full h-full object-cover">
      @else
        <div class="w-full h-full bg-muted"></div>
      @endif
      <div class="absolute inset-0 bg-gradient-to-t from-background via-background/80 to-black/20"></div>
    </div>

    <div class="container -mt-16 sm:-mt-20">
      <div class="flex flex-col sm:flex-row items-end gap-4 relative z-10">
        <div class="h-32 w-32 rounded-full bg-card p-1.5 flex-shrink-0 flex items-center justify-center border-4 border-background shadow-md">
          @if(!empty($store->logo))
            <img src="{{ asset('storage/'.$store->logo) }}" alt="Logo de {{ $store->name }}" class="rounded-full object-cover h-32 w-32">
          @else
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 5h4l2 5h5"/><path d="M15 16H9"/><circle cx="5" cy="18" r="3"/><circle cx="19" cy="18" r="3"/></svg>
          @endif
        </div>

        <div class="flex-grow py-4">
          <div class="flex flex-col sm:flex-row justify-between items-start gap-2">
            <div>
              <h1 class="text-3xl md:text-4xl font-bold">{{ $store->name }}</h1>
              <p class="text-muted-foreground flex items-center gap-2 mt-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 1 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                {{ $store->direccion ?? 'Dirección no disponible' }}
              </p>
            </div>
            <!-- Botón de perfil -->
            <button 
              class="bg-primary text-white px-4 py-2 rounded shadow hover:bg-primary/80 transition"
              onclick="document.getElementById('editProfileModal').classList.remove('hidden')"
            >
              Perfil
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <main class="container pt-8 pb-16">
    <!-- Título con nombre de la tienda -->
    <h2 class="text-2xl font-semibold mb-6">{{ $store->name }}</h2>
    <!-- Grid de productos -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      @forelse($store->products as $product)
        <div class="bg-card rounded shadow p-4 flex flex-col">
          <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="h-40 w-full object-cover rounded mb-2">
          <h3 class="font-bold text-lg">{{ $product->name }}</h3>
          <p class="text-muted-foreground mb-2">{{ $product->description }}</p>
          <span class="font-semibold text-primary">${{ number_format($product->price, 2) }}</span>
        </div>
      @empty
        <p class="col-span-full text-center text-muted-foreground">No hay productos disponibles.</p>
      @endforelse
    </div>
  </main>

  <!-- Modal para editar perfil -->
  <div id="editProfileModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg p-6 w-full max-w-md relative">
      <button 
        class="absolute top-2 right-2 text-gray-500 hover:text-gray-700"
        onclick="document.getElementById('editProfileModal').classList.add('hidden')"
      >&times;</button>
      <h2 class="text-xl font-bold mb-4">Editar Perfil de la Tienda</h2>
      <form method="POST" action="{{ route('store.update', $store->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
          <label class="block text-sm font-medium mb-1">Nombre</label>
          <input type="text" name="name" value="{{ $store->name }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-3">
          <label class="block text-sm font-medium mb-1">Dirección</label>
          <input type="text" name="direccion" value="{{ $store->direccion }}" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-3">
          <label class="block text-sm font-medium mb-1">Logo</label>
          <input type="file" name="logo" class="w-full">
        </div>
        <div class="mb-3">
          <label class="block text-sm font-medium mb-1">Portada</label>
          <input type="file" name="cover_image" class="w-full">
        </div>
        <button type="submit" class="bg-primary text-white px-4 py-2 rounded">Guardar cambios</button>
      </form>
    </div>
  </div>
</div>
@endsection
