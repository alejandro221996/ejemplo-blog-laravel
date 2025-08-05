<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Post;
use App\Models\Category;

class BlogDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar tablas
        DB::table('category_post')->truncate();
        DB::table('posts')->truncate();
        DB::table('categories')->truncate();
        DB::table('users')->truncate();

        // Crear categorías demo
        $catTech = Category::firstOrCreate(['name' => 'Tecnología']);
        $catLife = Category::firstOrCreate(['name' => 'Vida']);
        $catDev = Category::firstOrCreate(['name' => 'Desarrollo']);

        // Crear usuarios demo
        $users = User::factory()->count(3)->create();

        foreach ($users as $user) {
            // Crear 3 posts por usuario
            $posts = Post::factory()
                ->count(3)
                ->state([
                    'user_id' => $user->id,
                    'status' => 'published',
                ])
                ->create();
            // Asignar categorías aleatorias
            $categoryIds = [$catTech->id, $catLife->id, $catDev->id];
            foreach ($posts as $post) {
                $num = rand(1, 3);
                $selected = array_rand($categoryIds, $num);
                // array_rand puede devolver int o array
                $attachIds = is_array($selected)
                    ? array_map(fn($i) => $categoryIds[$i], $selected)
                    : [$categoryIds[$selected]];
                $post->categories()->attach($attachIds);
            }
        }
    }
}
