<?php

namespace Database\Factories;

use Alirezasedghi\LaravelImageFaker\ImageFaker;
use Alirezasedghi\LaravelImageFaker\Services\Picsum;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
// El Cuarto paso sería editar el factory
/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
         $miImagen = new ImageFaker(new Picsum);
        return [
            'titulo'=>fake()->unique()->realText(50),
            'contenido'=>fake()->realText(250),
            'estado'=>fake()->randomElement(['Publicado', 'Borrador']), // No equivocarse con randomElement*s*
            // Cuando vayamos a trabajar con imagenes hace falta primero hacer un enlace del public en storage al public normal
            // Este es el comando: php artisan storage:link
            // Lo que hace esto es que se cree una carpeta storage que es una carpeta que enlaza con el public de storage
            'imagen'=>'/imagenes/'.basename($miImagen->image(storage_path('app/public/imagenes')))
            // El Faker de imagenes de Laravel no funciona, por lo que usamos una librería externa, ImageFaker de Alirezasedghiz
            // Esto ultimo guarda la imagen en /imagenes/nombreImagen , lo que hace es coger la direccion completa y 
            // de esta nos devuelve el nombre
            
        ];
    }
}
