@extends('layouts.app')

@section('content')
<h1>Agregar Producto</h1>

@if(session('status'))
    <div style="color:green;">{{ session('status') }}</div>
@endif

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Nombre:</label>
    <input type="text" name="name" value="{{ old('name') }}">
    <br>

    <label>Precio:</label>
    <input type="number" name="price" value="{{ old('price') }}" step="0.01">
    <br>

    <label>Descripción:</label>
    <textarea name="description">{{ old('description') }}</textarea>
    <br>

    <label>Categoría:</label>
    <select name="category_id" required>
        <option value="">-- Seleccione --</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>
    <br>

    <label>Imagen:</label>
    <input type="file" name="image" id="image">
    <img id="preview" src="{{ asset('images/placeholder-product.png') }}" width="100">
    <br>

    <label>Stock (máx 50):</label>
    <input type="number" name="stock" value="{{ old('stock', 1) }}" min="1" max="50">
    <br>

    <div class="flex gap-2 mt-2">
        <button type="button" id="btnClear" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded">Eliminar</button>
        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded">Guardar</button>
    </div>
</form>

<script>
const input = document.getElementById('image');
const preview = document.getElementById('preview');
const btnClear = document.getElementById('btnClear');

input?.addEventListener('change', e => {
    const file = e.target.files?.[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = ev => preview.src = ev.target.result;
    reader.readAsDataURL(file);
});

btnClear?.addEventListener('click', () => {
    input.value = '';
    preview.src = "{{ asset('images/placeholder-product.png') }}";
});
</script>
@endsection
