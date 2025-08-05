@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 py-8">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-md">
        <h2 class="text-2xl font-extrabold text-gray-800 mb-6 text-center">Editar perfil</h2>
        @if(session('status'))
            <div class="mb-4 p-2 bg-green-100 text-green-800 rounded text-center">{{ session('status') }}</div>
        @endif
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PATCH')
            <div class="flex flex-col items-center mb-4">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="Avatar" class="w-24 h-24 rounded-full shadow object-cover border-4 border-blue-200 mb-2">
                @else
                    <div class="w-24 h-24 rounded-full bg-blue-100 flex items-center justify-center text-3xl font-bold text-blue-500 mb-2 shadow border-4 border-blue-200">
                        {{ strtoupper(substr($user->name,0,1)) }}
                    </div>
                @endif
                <label for="avatar" class="block text-sm font-medium text-gray-700 mt-2">Cambiar avatar</label>
                <input type="file" name="avatar" id="avatar" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
            </div>
            <div>
                <label for="name" class="block font-medium text-gray-700">Nombre</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full border rounded-lg p-2 mt-1 focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label for="email" class="block font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full border rounded-lg p-2 mt-1 focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label for="bio" class="block font-medium text-gray-700">Biografía</label>
                <textarea name="bio" id="bio" class="w-full border rounded-lg p-2 mt-1 focus:ring-2 focus:ring-blue-400" rows="3">{{ old('bio', $user->bio) }}</textarea>
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-400 text-white font-semibold py-2 rounded-full shadow hover:from-blue-700 hover:to-blue-500 transition">Guardar cambios</button>
            <div class="text-center mt-4">
                <a href="{{ route('profile.show') }}" class="text-blue-500 hover:underline">Volver a mi perfil</a>
            </div>
        </form>
    </div>
</div>
@endsection
