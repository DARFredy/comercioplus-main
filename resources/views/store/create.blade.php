@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-white text-center">
                    <h2 class="mb-1 fw-bold">Crear Tu Tienda</h2>
                    <small class="text-muted">Rellena los datos de tu tienda para comenzar a vender</small>
                </div>
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('store.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Nombre -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Nombre de la tienda</label>
                            <input type="text" name="name" class="form-control form-control-lg" value="{{ old('name') }}" required>
                        </div>

                        <!-- Dirección -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Dirección</label>
                            <input type="text" name="direccion" class="form-control form-control-lg" value="{{ old('direccion') }}">
                        </div>

                        <!-- Descripción -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Descripción</label>
                            <textarea name="description" class="form-control form-control-lg" rows="4" style="vertical-align: top;">{{ old('description') }}</textarea>
                        </div>

                        <!-- Logo -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Logo</label>
                            <input type="file" name="logo" class="form-control" onchange="previewImage(event, 'logoPreview')">
                            <div class="mt-2 text-center">
                                <img id="logoPreview" src="#" class="img-fluid rounded-circle border d-none" style="max-height: 150px; object-fit: cover;">
                            </div>
                        </div>

                        <!-- Portada -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Imagen de portada</label>
                            <input type="file" name="cover_image" class="form-control" onchange="previewImage(event, 'coverPreview')">
                            <div class="mt-2" style="width: 100%; height: 250px; background-color: #f0f0f0; display:flex; justify-content:center; align-items:center; overflow:hidden;">
                                <img id="coverPreview" src="#" class="img-fluid d-none" style="width: 100%; object-fit: cover;">
                            </div>
                        </div>

                        <!-- Botón Crear Tienda -->
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-warning btn-lg fw-bold text-white" style="background-color:#FF7F00; border:none;">Crear Tienda</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event, previewId){
    const reader = new FileReader();
    const preview = document.getElementById(previewId);
    reader.onload = function(){
        preview.src = reader.result;
        preview.classList.remove('d-none');
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endsection
