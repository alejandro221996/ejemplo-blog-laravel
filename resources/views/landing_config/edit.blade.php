@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-10 px-4">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Editar configuración de Landing</h2>
    <form action="{{ route('landing.config.update', $info->id) }}" method="POST" class="space-y-6 bg-white p-8 rounded-xl shadow">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Título</label>
            <input type="text" name="titulo" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 p-3" value="{{ $info->titulo }}" required>
        </div>
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Descripción</label>
            <textarea name="descripcion" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 p-3" required>{{ $info->descripcion }}</textarea>
        </div>
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Imagen URL</label>
            <input type="text" name="imagen_url" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 p-3" value="{{ $info->imagen_url }}">
        </div>
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Botón texto</label>
            <input type="text" name="boton_texto" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 p-3" value="{{ $info->boton_texto }}">
        </div>
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Botón URL</label>
            <input type="text" name="boton_url" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 p-3" value="{{ $info->boton_url }}">
        </div>
        <div class="flex gap-4 justify-end">
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-6 py-2 rounded-lg shadow transition">Actualizar</button>
            <a href="{{ route('landing.config.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold px-6 py-2 rounded-lg shadow transition">Volver</a>
        </div>
    </form>
</div>
@endsection
