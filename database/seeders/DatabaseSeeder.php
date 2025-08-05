<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        \App\Models\LandingInfo::create([
            'titulo' => 'Bienvenido a la Landing',
            'descripcion' => 'Esta es una landing page dinámica creada con Laravel. Puedes modificar este contenido desde la base de datos.',
            'imagen_url' => 'https://placehold.co/600x400/png',
            'boton_texto' => 'Saber más',
            'boton_url' => 'https://laravel.com',
        ]);

        $this->call(BlogDemoSeeder::class);
    }
}
