@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100   ">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-md text-center">
        <div class="flex flex-col items-center">
            @if($user->avatar_url)
                <img src="{{ $user->avatar_url }}" alt="Avatar" class="w-28 h-28 rounded-full shadow mb-4 object-cover border-4 border-blue-200">
            @else
                <div class="w-28 h-28 rounded-full bg-blue-100 flex items-center justify-center text-4xl font-bold text-blue-500 mb-4 shadow border-4 border-blue-200">
                    {{ strtoupper(substr($user->name,0,1)) }}
                </div>
            @endif
            <h2 class="text-2xl font-extrabold text-gray-800 mt-2">{{ $user->name }}</h2>
            <div class="text-gray-500 text-sm mb-2">{{ $user->email }}</div>
            @if($user->bio)
                <div class="text-gray-700 italic mb-4">"{{ $user->bio }}"</div>
            @endif
            <a href="{{ route('profile.edit') }}" class="inline-block mt-4 px-6 py-2 bg-gradient-to-r from-blue-600 to-blue-400 text-black font-semibold rounded-full shadow hover:from-blue-700 hover:to-blue-500 transition">Editar perfil</a>
        </div>
    </div>
</div>
@endsection
