<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// Para el 5º Paso lo que hacemos es hacer Fillable los atributos que queramos
// permitir introducir por formulario
#[Fillable(['titulo', 'contenido', 'estado', 'imagen'])]
class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;
// Forma de hacerlo anterior, ya no se recomienda, se recomienda el uso de atributos
// protected $fillable=['titulo', 'contenido']

// muttators
// Sirven para modificar datos antes de introducirlos en la BD
// Por ejemplo para guardar el email en minuscula aunque el usuario
// lo escriba en mayusculas
public function titulo() : Attribute {
    return Attribute::make(
        set:fn($valor)=>ucfirst($valor), 
        // si llamamos set: estamos usando el nombre del atributo
        // usamos una funcion anonima para pasar el valor a la 
        // primera letra en mayuscula
        
        // get:fn($valor)=>"******"
        // Esto cambia el valor a la hora de mostrarlo, no en la BD
        
    );
    
}

public function contenido() : Attribute {
    return Attribute::make(
        set:fn($valor)=>ucfirst($valor), 
        
    );
    
}
}
