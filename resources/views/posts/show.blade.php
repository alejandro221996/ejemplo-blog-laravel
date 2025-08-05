@extends('layouts.app')

@section('content')
<div x-data="{ showToast: false, toastMessage: '', showModal: false, deleteForm: null }" x-init="if ($refs.toast && $refs.toast.textContent.trim() !== '') { showToast = true; toastMessage = $refs.toast.textContent; setTimeout(() => showToast = false, 3000); }" class="max-w-2xl mx-auto py-10">
    <div class="bg-white shadow rounded-lg p-8 mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $post->title }}</h1>
        <div class="text-xs text-gray-500 mb-4">
            Publicado el {{ $post->created_at->format('d M Y') }} por <span class="font-semibold">{{ $post->user->name }}</span>
        </div>
        <div class="prose max-w-none text-gray-900 mb-6">{!! nl2br(e($post->content)) !!}</div>
        <a href="{{ url()->previous() }}" class="inline-block px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Volver</a>
    </div>
    <!-- Toast de éxito/error -->
    <template x-if="showToast">
        <div class="fixed top-6 right-6 z-50 bg-green-500 text-white px-4 py-2 rounded shadow-lg transition-all" x-show="showToast" x-transition>
            <span x-text="toastMessage"></span>
        </div>
    </template>
    <div x-ref="toast" class="hidden">
        {{ session('success') ?? session('error') ?? '' }}
    </div>
    <!-- Comentarios -->
    <div class="bg-white shadow rounded-lg p-6 mb-8">
        <h2 class="text-lg font-bold mb-4">Comentarios ({{ $post->comments->count() }})</h2>
        @if($post->comments->count())
            <ul class="divide-y">
                @foreach($post->comments as $comment)
                    <li class="py-3 flex justify-between items-start">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-semibold text-gray-700">{{ $comment->author_name ?? ($comment->user->name ?? 'Invitado') }}</span>
                                <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="text-gray-800">{{ $comment->content }}</div>
                        </div>
                        @auth
                            @if(Auth::id() === $comment->user_id || Auth::user()->role === 'admin')
                                <form action="#" method="POST" @submit.prevent="showModal = true; deleteForm = $event.target;" class="ml-4">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline text-xs">Eliminar</button>
                                </form>
                            @endif
                        @endauth
                    </li>
                @endforeach
            </ul>
        @else
            <div class="text-gray-500">Aún no hay comentarios.</div>
        @endif
    </div>
    <!-- Modal de confirmación para eliminar comentario -->
    <div x-show="showModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
        <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-sm">
            <h2 class="text-lg font-bold mb-4">¿Eliminar comentario?</h2>
            <p class="mb-6 text-gray-700">Esta acción no se puede deshacer.</p>
            <div class="flex justify-end gap-2">
                <button @click="showModal = false" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Cancelar</button>
                <button @click="deleteForm.submit(); showModal = false;" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Eliminar</button>
            </div>
        </div>
    </div>
    <!-- Formulario de nuevo comentario -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-md font-semibold mb-2">Deja un comentario</h3>
        <form method="POST" action="{{ route('comments.store', $post) }}">
            @csrf
            @guest
                <div class="mb-2">
                    <label for="author_name" class="block text-sm text-gray-700">Nombre</label>
                    <input id="author_name" name="author_name" type="text" class="mt-1 block w-full border-gray-300 rounded-md" value="{{ old('author_name') }}" required>
                    @error('author_name')<div class="text-red-500 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
            @endguest
            <div class="mb-2">
                <label for="content" class="block text-sm text-gray-700">Comentario</label>
                <textarea id="content" name="content" rows="3" class="mt-1 block w-full border-gray-300 rounded-md" required>{{ old('content') }}</textarea>
                @error('content')<div class="text-red-500 text-xs mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Enviar</button>
            </div>
        </form>
    </div>
</div>
@endsection
