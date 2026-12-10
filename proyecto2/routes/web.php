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

    // Y para el 7º nos vamos a hacer las plantillas e index.blade.php

