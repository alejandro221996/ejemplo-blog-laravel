@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-4">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <h2 class="text-2xl font-bold text-gray-800">Configuraciones de Landing</h2>
        <a href="{{ route('landing.config.create') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg shadow transition">Crear nueva configuración</a>
    </div>
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
    @endif
    <div class="overflow-x-auto rounded-lg shadow">
        <table class="min-w-full bg-white divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Título</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Imagen</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Botón</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($infos as $info)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $info->id }}</td>
                    <td class="px-4 py-3 font-semibold text-gray-800">{{ $info->titulo }}</td>
                    <td class="px-4 py-3 text-gray-600 max-w-xs truncate">{{ $info->descripcion }}</td>
                    <td class="px-4 py-3">
                        @if($info->imagen_url)
                        <img src="{{ $info->imagen_url }}" alt="img" class="h-16 w-24 object-cover rounded border">
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($info->boton_url && $info->boton_texto)
                        <a href="{{ $info->boton_url }}" target="_blank" class="text-blue-600 hover:underline">{{ $info->boton_texto }}</a>
                        @endif
                    </td>
                    <td class="px-4 py-3 flex gap-2">
                        <a href="{{ route('landing.config.edit', $info->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded shadow text-xs font-semibold">Editar</a>
                        <form action="{{ route('landing.config.destroy', $info->id) }}" method="POST" onsubmit="return confirm('¿Eliminar?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded shadow text-xs font-semibold">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
