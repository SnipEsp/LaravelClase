<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
// 6º Rutas
Route::get('/', function () {
    return view('welcome');
    // El metodo resource llama a los metodos estandar
    // si los tenemos renombrados no los coge

});
    Route::resource('posts', PostController::class);
    // Aquí he añadido la ruta del metodo cambiarEstado y le he puesto de nombre de ruta posts.estado
    Route::patch('posts1/{post}', [PostController::class, 'cambiarEstado'])->name('posts.estado');

    // Y para el 7º nos vamos a hacer las plantillas e index.blade.php

