@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10">
    <div class="bg-white shadow rounded-lg p-8 mb-8 text-center">
        @if($user->avatar_url)
            <img src="{{ $user->avatar_url }}" alt="Avatar" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover border-4 border-blue-200">
        @endif
        <h1 class="text-2xl font-bold text-gray-800 mb-1">{{ $user->name }}</h1>
        <div class="text-gray-500 mb-2">{{ $user->email }}</div>
        @if($user->bio)
            <div class="text-gray-700 italic mb-2">"{{ $user->bio }}"</div>
        @endif
        <div class="text-xs text-gray-400">Miembro desde: {{ $user->created_at->format('d M Y') }}</div>
    </div>
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Posts de {{ $user->name }}</h2>
        @if($posts->count())
            <ul class="space-y-4">
                @foreach($posts as $post)
                    <li>
                        <a href="{{ route('blog.show', $post) }}" class="text-lg text-blue-700 font-semibold hover:underline">{{ $post->title }}</a>
                        <span class="text-xs text-gray-500 ml-2">{{ $post->created_at->format('d M Y') }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-6">{{ $posts->links() }}</div>
        @else
            <div class="text-gray-500">Este autor no tiene posts publicados aún.</div>
        @endif
    </div>
</div>
@endsection
