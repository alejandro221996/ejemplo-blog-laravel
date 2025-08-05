@extends('layouts.app')

@section('content')
<div x-data="{ 
    showCommentForm: false, 
    isSubmitting: false,
    replyTo: null,
    commentText: '',
    authorName: '',
    authorEmail: ''
}" class="min-h-screen bg-gradient-to-br from-gray-50 to-white">
    
    <!-- Header del post -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 py-16 px-4">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center mb-6">
                <a href="{{ route('blog.index') }}" class="inline-flex items-center text-white/80 hover:text-white transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Volver al blog
                </a>
            </div>
            
            <div class="text-center">
                <h1 class="text-3xl md:text-5xl font-bold text-white mb-6 leading-tight">{{ $post->title }}</h1>
                
                <!-- Información del autor -->
                <div class="flex items-center justify-center space-x-4 mb-6">
                    <div class="flex items-center space-x-3">
                        <img src="{{ $author->avatar_url }}" alt="{{ $author->name }}" class="w-12 h-12 rounded-full object-cover border-2 border-white/20">
                        <div class="text-left">
                            <p class="text-white font-semibold">{{ $author->name }}</p>
                            <p class="text-white/80 text-sm">{{ $post->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Categorías -->
                <div class="flex flex-wrap justify-center gap-2">
                    @foreach($post->categories as $cat)
                        <span class="inline-flex items-center px-3 py-1 bg-white/20 backdrop-blur-sm text-white text-sm font-medium rounded-full">
                            {{ $cat->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto py-8 px-4">
        <!-- Contenido del post -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <div class="prose prose-lg max-w-none">
                <div class="text-gray-800 leading-relaxed text-lg">
                    {!! nl2br(e($post->body)) !!}
                </div>
            </div>
            
            <!-- Estadísticas del post -->
            <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-200">
                <div class="flex items-center space-x-6 text-sm text-gray-500">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        {{ $post->comments->where('is_public', true)->where('is_approved', true)->count() }} comentarios
                    </span>
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ $post->categories->count() }} categorías
                    </span>
                </div>
                
                <!-- Botones de acción -->
                <div class="flex items-center space-x-3">
                    <button @click="showCommentForm = !showCommentForm" 
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        Comentar
                    </button>
                </div>
            </div>
        </div>

        <!-- Sección de comentarios -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Comentarios</h2>
                <span class="text-gray-500">{{ $post->comments->where('is_public', true)->where('is_approved', true)->count() }} comentarios</span>
            </div>

            @php
                $comments = $post->comments()->where('is_public', true)->where('is_approved', true)->latest()->get();
            @endphp

            @if($comments->count())
                <div class="space-y-6">
                    @foreach($comments as $comment)
                        <div class="group border border-gray-200 rounded-xl p-6 hover:border-blue-300 transition-colors duration-200">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                        <span class="text-white font-semibold text-sm">
                                            {{ strtoupper(substr($comment->author_name, 0, 1)) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-2">
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">{{ $comment->author_name }}</p>
                                            <p class="text-xs text-gray-500">{{ $comment->created_at->format('d M Y, H:i') }}</p>
                                        </div>
                                        <button @click="replyTo = '{{ $comment->id }}'; showCommentForm = true; commentText = '@{{ $comment->author_name }} '" 
                                                class="text-blue-600 hover:text-blue-700 text-sm font-medium opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                            Responder
                                        </button>
                                    </div>
                                    <div class="text-gray-700 leading-relaxed">
                                        {{ $comment->content }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">No hay comentarios aún</h3>
                    <p class="text-gray-600 mb-6">Sé el primero en comentar y comparte tu opinión</p>
                </div>
            @endif

            <!-- Formulario de comentario -->
            <div x-show="showCommentForm" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95"
                 class="mt-8 p-6 bg-gray-50 rounded-xl border border-gray-200">
                
                @if(session('status'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-200 text-green-800 rounded-lg">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            {{ session('status') }}
                        </div>
                    </div>
                @endif

                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">
                        <span x-show="!replyTo">Deja un comentario</span>
                        <span x-show="replyTo">Responder comentario</span>
                    </h3>
                    <button @click="showCommentForm = false; replyTo = null; commentText = ''" 
                            class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('blog.comment', $post) }}" @submit="isSubmitting = true">
                    @csrf
                    
                    @guest
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                            <input type="text" 
                                   name="author_name" 
                                   x-model="authorName"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" 
                                   placeholder="Tu nombre" 
                                   required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" 
                                   name="author_email" 
                                   x-model="authorEmail"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" 
                                   placeholder="tu@email.com" 
                                   required>
                        </div>
                    </div>
                    @endguest

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Comentario</label>
                        <textarea name="body" 
                                  x-model="commentText"
                                  rows="4" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 resize-none" 
                                  placeholder="Escribe tu comentario aquí..." 
                                  required></textarea>
                    </div>

                    <div class="flex items-center justify-between mt-4">
                        <p class="text-xs text-gray-500">
                            Tu comentario será revisado antes de ser publicado
                        </p>
                        <button type="submit" 
                                :disabled="isSubmitting"
                                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg x-show="!isSubmitting" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9 18-9-18 9-2z"/>
                            </svg>
                            <svg x-show="isSubmitting" class="w-5 h-5 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            <span x-text="isSubmitting ? 'Enviando...' : 'Enviar comentario'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
