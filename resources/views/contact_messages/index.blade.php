@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-10 px-4">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Mensajes de Contacto</h2>
    <div class="overflow-x-auto rounded-lg shadow">
        <table class="min-w-full bg-white divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mensaje</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($mensajes as $msg)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $msg->id }}</td>
                    <td class="px-4 py-3 font-semibold text-gray-800">{{ $msg->nombre }}</td>
                    <td class="px-4 py-3 text-blue-700">{{ $msg->email }}</td>
                    <td class="px-4 py-3 text-gray-600 max-w-xs truncate">{{ $msg->mensaje }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">No hay mensajes aún.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">
        {{ $mensajes->links() }}
    </div>
</div>
@endsection
