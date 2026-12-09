<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

//Para el quinto paso, vamos a editar el seeder
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        // Aquí por si acaso eliminamos la carpeta para no ir llenando de imagenes el almacenamiento local
        Storage::deleteDirectory('imagenes');
        Storage::makeDirectory('imagenes');
        Post::factory(50)->create();
    }
    // Una vez terminado el seeder creamos las tablas y corremos las migraciones con  php artisan migrate:fresh --seed
}
