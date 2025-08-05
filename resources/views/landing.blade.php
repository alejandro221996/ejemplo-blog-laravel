@extends('layouts.app')

@section('content')
    <!-- Hero principal mejorado con animaciones -->
    <section class="relative overflow-hidden bg-gradient-to-br from-gray-900 via-blue-900 to-purple-900 text-white min-h-[80vh] flex items-center">
        <!-- Animated background -->
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-purple-600/20"></div>
            <div class="absolute top-0 left-0 w-full h-full">
                <div class="absolute top-20 left-20 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl animate-pulse"></div>
                <div class="absolute top-40 right-20 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-pulse delay-1000"></div>
                <div class="absolute bottom-20 left-1/2 w-80 h-80 bg-pink-500/10 rounded-full blur-3xl animate-pulse delay-2000"></div>
            </div>
        </div>
        
        <div class="relative z-10 max-w-7xl mx-auto py-16 px-4 flex flex-col md:flex-row items-center justify-between w-full">
            <div class="text-center md:text-left md:w-1/2 space-y-8">
                @auth
                    <div class="animate-fade-in-up">
                        <span class="inline-flex items-center bg-green-600/90 backdrop-blur-sm text-white text-lg font-semibold px-6 py-2 rounded-full mb-4 shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Bienvenido, {{ auth()->user()->name }}!
                        </span>
                    </div>
                @endauth
                <div class="animate-fade-in-up delay-200">
                    <h1 class="text-5xl md:text-7xl font-extrabold mb-6 drop-shadow-2xl bg-gradient-to-r from-white to-blue-200 bg-clip-text text-transparent">
                        {{ $info->titulo ?? 'BlogApp' }}
                    </h1>
                </div>
                <div class="animate-fade-in-up delay-400">
                    <p class="text-xl md:text-2xl mb-8 text-white/90 leading-relaxed">
                        {{ $info->descripcion ?? 'Una plataforma moderna para compartir ideas y conectar con el mundo.' }}
                    </p>
                </div>
                <div class="animate-fade-in-up delay-600">
                    @if($info && $info->boton_texto && $info->boton_url)
                        <a href="{{ $info->boton_url }}" class="group inline-flex items-center bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-4 px-8 rounded-full shadow-2xl transition-all duration-300 transform hover:scale-105 hover:shadow-blue-500/25">
                            <span class="mr-2">{{ $info->boton_texto }}</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
            @if($info && $info->imagen_url)
            <div class="md:w-1/2 flex justify-center mt-12 md:mt-0 animate-fade-in-up delay-800">
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-purple-500 rounded-3xl blur-xl opacity-30 animate-pulse"></div>
                    <img src="{{ $info->imagen_url }}" alt="Imagen" class="relative rounded-3xl shadow-2xl border-4 border-white/20 backdrop-blur-sm max-w-xs md:max-w-md transform hover:scale-105 transition-transform duration-300">
                </div>
            </div>
            @endif
        </div>
    </section>

    <!-- Sección de características con hover effects -->
    <section class="w-full bg-gradient-to-b from-gray-50 to-white py-20 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-6 text-gray-900">Características</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Descubre todo lo que nuestra plataforma tiene para ofrecerte</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="group bg-white border border-gray-200 rounded-2xl shadow-lg p-8 flex flex-col items-center text-center transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 hover:border-blue-300">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Rápido y Moderno</h3>
                    <p class="text-gray-600 leading-relaxed">Construido con Laravel y Tailwind para máxima velocidad y diseño responsivo.</p>
                </div>
                
                <div class="group bg-white border border-gray-200 rounded-2xl shadow-lg p-8 flex flex-col items-center text-center transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 hover:border-green-300">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">API Dinámica</h3>
                    <p class="text-gray-600 leading-relaxed">Toda la información se sirve desde una API y se puede editar fácilmente.</p>
                </div>
                
                <div class="group bg-white border border-gray-200 rounded-2xl shadow-lg p-8 flex flex-col items-center text-center transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 hover:border-purple-300">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Fácil de Administrar</h3>
                    <p class="text-gray-600 leading-relaxed">Incluye un panel CRUD para modificar la configuración sin tocar código.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonios con diseño moderno -->
    <section class="bg-gradient-to-br from-gray-900 via-blue-900 to-purple-900 py-20 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-6 text-white">Testimonios</h2>
                <p class="text-xl text-white/80">Lo que dicen nuestros usuarios</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="group bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 hover:bg-white/20 transition-all duration-300 hover:scale-105">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-4">
                            <span class="text-white font-bold text-lg">U</span>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold">Usuario de Prueba</h4>
                            <p class="text-white/60 text-sm">Desarrollador Web</p>
                        </div>
                    </div>
                    <blockquote class="text-white/90 italic text-lg leading-relaxed">"Me encantó lo fácil que es editar la landing y ver los cambios al instante. La interfaz es intuitiva y moderna."</blockquote>
                </div>
                
                <div class="group bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 hover:bg-white/20 transition-all duration-300 hover:scale-105">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-blue-600 rounded-full flex items-center justify-center mr-4">
                            <span class="text-white font-bold text-lg">D</span>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold">Desarrollador Laravel</h4>
                            <p class="text-white/60 text-sm">Full Stack Developer</p>
                        </div>
                    </div>
                    <blockquote class="text-white/90 italic text-lg leading-relaxed">"La integración con API es perfecta para proyectos modernos. El código está bien estructurado y es fácil de mantener."</blockquote>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de contacto moderna -->
    <section class="max-w-4xl mx-auto py-20 px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl md:text-5xl font-bold mb-6 text-gray-900">Contacto</h2>
            <p class="text-xl text-gray-600">¿Tienes alguna pregunta? ¡Nos encantaría escucharte!</p>
        </div>
        
        @if(session('success'))
            <div class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-4 rounded-2xl mb-8 text-center shadow-lg animate-fade-in">
                <div class="flex items-center justify-center">
                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif
        
        <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12">
            <form class="space-y-6" method="POST" action="{{ route('contacto.store') }}">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Nombre</label>
                        <input type="text" name="nombre" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all duration-200" placeholder="Tu nombre" required>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all duration-200" placeholder="tu@email.com" required>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700">Mensaje</label>
                    <textarea name="mensaje" rows="5" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all duration-200 resize-none" placeholder="Cuéntanos qué tienes en mente..." required></textarea>
                </div>
                <div class="text-center">
                    <button type="submit" class="group inline-flex items-center bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-4 px-8 rounded-full shadow-lg transition-all duration-300 transform hover:scale-105 hover:shadow-blue-500/25">
                        <svg class="w-5 h-5 mr-2 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Enviar mensaje
                    </button>
                </div>
            </form>
        </div>
    </section>

    <style>
        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in-up {
            animation: fade-in-up 0.6s ease-out forwards;
        }
        
        .delay-200 {
            animation-delay: 0.2s;
        }
        
        .delay-400 {
            animation-delay: 0.4s;
        }
        
        .delay-600 {
            animation-delay: 0.6s;
        }
        
        .delay-800 {
            animation-delay: 0.8s;
        }
    </style>
@endsection
