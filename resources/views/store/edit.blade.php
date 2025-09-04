@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-white text-center">
                    <h2 class="mb-1 fw-bold">Editar Tu Tienda</h2>
                    <small class="text-muted">Modifica los datos de tu tienda</small>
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

                    <form action="{{ route('store.update', $store->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Nombre de la tienda</label>
                            <input type="text" name="name" class="form-control form-control-lg" 
                                   value="{{ old('name', $store->name) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Dirección</label>
                            <input type="text" name="direccion" class="form-control form-control-lg" 
                                   value="{{ old('direccion', $store->direccion) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Descripción</label>
                            <textarea name="description" class="form-control form-control-lg" rows="4">{{ old('description', $store->description) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Logo</label>
                            <input type="file" name="logo" class="form-control" accept="image/*" onchange="previewImage(event, 'logoPreview')">
                            <div class="mt-2 text-center">
                                @if($store->logo)
                                    <img id="logoPreview" src="{{ asset('storage/'.$store->logo) }}" class="img-fluid rounded-circle border" style="max-height: 150px; object-fit: cover;">
                                @else
                                    <img id="logoPreview" src="#" class="img-fluid rounded-circle border d-none" style="max-height: 150px; object-fit: cover;">
                                @endif
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Imagen de portada</label>
                            <input type="file" name="cover_image" class="form-control" accept="image/*" onchange="previewImage(event, 'coverPreview')">
                            <div class="mt-2" style="width: 100%; height: 250px; background-color: #f0f0f0; display:flex; justify-content:center; align-items:center; overflow:hidden;">
                                @if($store->cover_image)
                                    <img id="coverPreview" src="{{ asset('storage/'.$store->cover_image) }}" class="img-fluid" style="width: 100%; object-fit: cover;">
                                @else
                                    <img id="coverPreview" src="#" class="img-fluid d-none" style="width: 100%; object-fit: cover;">
                                @endif
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-warning btn-lg fw-bold text-white" style="background-color:#FF7F00; border:none;">
                                💾 Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event, previewId){
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    const preview = document.getElementById(previewId);
    reader.onload = function(){ preview.src = reader.result; preview.classList.remove('d-none'); }
    reader.readAsDataURL(file);
}
</script>
@endsection
