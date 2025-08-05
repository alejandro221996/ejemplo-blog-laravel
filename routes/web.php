<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingInfoController;
use App\Http\Controllers\ContactMessageController;
use Illuminate\Support\Facades\Route;

// Ruta principal de la landing page
Route::get('/', [LandingInfoController::class, 'show'])->name('landing');

// Ruta para guardar mensajes de contacto (pública)
Route::post('/contacto', [ContactMessageController::class, 'store'])->name('contacto.store');

// Rutas protegidas solo para admin
Route::middleware(['auth'])->group(function () {
    // Ruta para ver mensajes de contacto
    Route::get('/contacto/mensajes', [ContactMessageController::class, 'index'])->name('contacto.index');

    // CRUD de configuración de landing
    Route::get('/landing/config', [LandingInfoController::class, 'index'])->name('landing.config.index');
    Route::get('/landing/config/create', [LandingInfoController::class, 'create'])->name('landing.config.create');
    Route::post('/landing/config', [LandingInfoController::class, 'store'])->name('landing.config.store');
    Route::get('/landing/config/{id}/edit', [LandingInfoController::class, 'edit'])->name('landing.config.edit');
    Route::put('/landing/config/{id}', [LandingInfoController::class, 'update'])->name('landing.config.update');
    Route::delete('/landing/config/{id}', [LandingInfoController::class, 'destroy'])->name('landing.config.destroy');

    // CRUD de posts del usuario autenticado
    Route::resource('posts', App\Http\Controllers\PostController::class)->except(['show']);
});

// Ruta pública para ver un post publicado
Route::get('/posts/{post}', [App\Http\Controllers\PostController::class, 'show'])->name('posts.show');

// Ruta para guardar comentarios en un post publicado
Route::post('/posts/{post}/comments', [App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');

// Guardar comentario público en post
Route::post('/blog/{post}/comentario', [App\Http\Controllers\CommentController::class, 'storePublic'])->name('blog.comment');

// Listado público de posts
Route::get('/blog', [App\Http\Controllers\PostController::class, 'publicIndex'])->name('blog.index');
// Vista pública de post individual
Route::get('/blog/{post}', [App\Http\Controllers\PostController::class, 'publicShow'])->name('blog.show');

// Página pública de perfil de usuario
Route::get('/autor/{user}', [App\Http\Controllers\ProfileController::class, 'publicShow'])->name('author.profile');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
