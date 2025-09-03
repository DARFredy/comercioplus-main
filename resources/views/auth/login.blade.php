@extends('layouts.app')

@section('title','Iniciar sesión')

@section('content')
<div class="max-w-md mx-auto mt-20 p-6 bg-white rounded-xl shadow-md">
    <h1 class="text-2xl font-bold mb-4">Iniciar sesión</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label class="block mb-2">
            Email
            <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-2 py-1">
        </label>
        <label class="block mb-2">
            Contraseña
            <input type="password" name="password" class="w-full border rounded px-2 py-1">
        </label>
        <button type="submit" class="w-full bg-orange-500 text-white py-2 rounded mt-4">Entrar</button>
    </form>
</div>
@endsection
