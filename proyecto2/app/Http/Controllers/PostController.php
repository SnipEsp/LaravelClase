<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Paso 7 ponemos la ruta del index.blade.php para que nos aparezca
        // Esta pagina cuando accedamos a direccion:8000/posts

        $posts = Post::orderBy('id', 'desc')->paginate(5);
        // Usamos esto para limitar los posts para mostrarlos de 5 en 5
        // Y para ordenar el id en descendente, que hace que nos salgan arriba
        // los más recientes

        // Se puede devolver un array asociativo tanto así
        return view('posts.index', compact('posts'));// <--
        // Como así ['post'=> $posts]
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(self::rules());
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
    }

    public function rules(?int $id=null) : array {
        return [
            'titulo'=>['required', 'string', 'min:3', 'max:100', 'unique:posts,titulo,'.$id],// Importante no dejar espacios
            'contenido'=>['required', 'string', 'min:15', 'max:250'],
            'estado'=>['required', 'in:Publicado,Borrador'],
            'imagen'=>['nullable', 'image', 'max:2048']


        ];
        
    }
}
