@extends('layouts.app')

@section('content')
<div x-data="{ 
    showPreview: false, 
    wordCount: 0, 
    charCount: 0,
    selectedCategories: [],
    isSubmitting: false
}" 
x-init="
    $watch('$refs.content.value', value => {
        wordCount = value.trim().split(/\s+/).filter(word => word.length > 0).length;
        charCount = value.length;
    });
    $refs.content.addEventListener('input', () => {
        wordCount = $refs.content.value.trim().split(/\s+/).filter(word => word.length > 0).length;
        charCount = $refs.content.value.length;
    });
" 
class="min-h-screen bg-gradient-to-br from-gray-50 to-white">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 py-12 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-3xl md:text-4xl font-bold text-white mb-4">Editar Post</h1>
            <p class="text-white/90 text-lg">Actualiza tu contenido y compártelo con el mundo</p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto py-8 px-4">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Tabs de navegación -->
            <div class="border-b border-gray-200">
                <div class="flex">
                    <button @click="showPreview = false" 
                            :class="!showPreview ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                            class="flex-1 py-4 px-6 text-sm font-medium border-b-2 transition-colors duration-200">
                        <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Editor
                    </button>
                    <button @click="showPreview = true" 
                            :class="showPreview ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                            class="flex-1 py-4 px-6 text-sm font-medium border-b-2 transition-colors duration-200">
                        <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Vista Previa
                    </button>
                </div>
            </div>

            <!-- Contenido del formulario -->
            <div class="p-8">
                <!-- Editor -->
                <div x-show="!showPreview" class="space-y-6">
                    <form method="POST" action="{{ route('posts.update', $post) }}" @submit="isSubmitting = true">
                        @csrf
                        @method('PUT')
                        
                        <!-- Título -->
                        <div class="space-y-2">
                            <label for="title" class="block text-sm font-semibold text-gray-700">
                                Título del Post
                                <span class="text-red-500">*</span>
                            </label>
                            <input id="title" 
                                   name="title" 
                                   type="text" 
                                   x-ref="title"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-lg" 
                                   value="{{ old('title', $post->title) }}" 
                                   placeholder="Escribe un título atractivo para tu post..."
                                   required>
                            @error('title')
                                <div class="flex items-center text-red-500 text-sm mt-1">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Contenido -->
                        <div class="space-y-2">
                            <label for="content" class="block text-sm font-semibold text-gray-700">
                                Contenido
                                <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <textarea id="content" 
                                          name="content" 
                                          x-ref="content"
                                          rows="12" 
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 resize-none" 
                                          placeholder="Escribe tu contenido aquí... Usa Markdown para formatear tu texto."
                                          required>{{ old('content', $post->content) }}</textarea>
                                
                                <!-- Contador de palabras y caracteres -->
                                <div class="absolute bottom-3 right-3 flex space-x-4 text-xs text-gray-500">
                                    <span x-text="`${wordCount} palabras`"></span>
                                    <span x-text="`${charCount} caracteres`"></span>
                                </div>
                            </div>
                            @error('content')
                                <div class="flex items-center text-red-500 text-sm mt-1">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Configuración del post -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Estado -->
                            <div class="space-y-2">
                                <label for="status" class="block text-sm font-semibold text-gray-700">Estado</label>
                                <select id="status" 
                                        name="status" 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                                    <option value="draft" @if(old('status', $post->status)=='draft') selected @endif>
                                        📝 Borrador
                                    </option>
                                    <option value="published" @if(old('status', $post->status)=='published') selected @endif>
                                        🌐 Publicado
                                    </option>
                                </select>
                                @error('status')
                                    <div class="flex items-center text-red-500 text-sm mt-1">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                        </svg>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Categorías -->
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Categorías</label>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach($categories as $cat)
                                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors duration-200">
                                            <input type="checkbox" 
                                                   name="categories[]" 
                                                   value="{{ $cat->id }}"
                                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                                   @if($post->categories->contains($cat->id) || in_array($cat->id, old('categories', []))) checked @endif>
                                            <span class="ml-2 text-sm font-medium text-gray-700">{{ $cat->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <p class="text-xs text-gray-500">Selecciona las categorías que mejor describan tu post</p>
                            </div>
                        </div>

                        <!-- Información del post -->
                        <div class="bg-gray-50 rounded-xl p-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3">Información del Post</h4>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                <div>
                                    <span class="text-gray-500">Creado:</span>
                                    <p class="font-medium">{{ $post->created_at->format('d M Y, H:i') }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500">Actualizado:</span>
                                    <p class="font-medium">{{ $post->updated_at->format('d M Y, H:i') }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500">Comentarios:</span>
                                    <p class="font-medium">{{ $post->comments->count() }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500">Categorías:</span>
                                    <p class="font-medium">{{ $post->categories->count() }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de acción -->
                        <div class="flex flex-col sm:flex-row justify-between items-center pt-6 border-t border-gray-200">
                            <div class="flex items-center space-x-4 mb-4 sm:mb-0">
                                <button type="button" 
                                        @click="showPreview = true"
                                        class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Vista Previa
                                </button>
                                <a href="{{ route('posts.index') }}" 
                                   class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Cancelar
                                </a>
                            </div>
                            
                            <button type="submit" 
                                    :disabled="isSubmitting"
                                    class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed">
                                <svg x-show="!isSubmitting" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <svg x-show="isSubmitting" class="w-5 h-5 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                <span x-text="isSubmitting ? 'Actualizando...' : 'Actualizar Post'"></span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Vista previa -->
                <div x-show="showPreview" class="space-y-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Vista Previa</h3>
                        <button @click="showPreview = false" 
                                class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Volver al Editor
                        </button>
                    </div>
                    
                    <div class="bg-gray-50 rounded-xl p-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4" x-text="$refs.title ? $refs.title.value : '{{ $post->title }}'"></h2>
                        <div class="prose max-w-none">
                            <div class="text-gray-700 leading-relaxed whitespace-pre-wrap" x-text="$refs.content ? $refs.content.value : '{{ $post->content }}'"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
