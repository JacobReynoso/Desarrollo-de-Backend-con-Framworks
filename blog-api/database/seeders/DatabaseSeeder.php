<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Usuario principal de prueba: 3 publicaciones publicadas y 2 borradores
        $test = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Post::factory()->count(3)->published()->for($test)->create();
        Post::factory()->count(2)->draft()->for($test)->create();

        // Segundo usuario, para comprobar que un usuario no accede a posts ajenos
        $other = User::factory()->create([
            'name' => 'Other User',
            'email' => 'other@example.com',
        ]);

        Post::factory()->count(2)->published()->for($other)->create();
    }
}
