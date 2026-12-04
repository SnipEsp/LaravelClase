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
        // return "Esto es el metodo index";
        $posts = Post::orderBy('id', 'desc')->paginate(5);

        return view('posts.index', ['posts' => $posts]);
        // compact('posts')  Esto hace un array asociativo como arriba
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(self::rules());
        // Si pasamos las validaciones correctamente, guardamos
        Post::create($request->all());

        return redirect()->route('posts.index')->with('mensaje', 'Post Guardado');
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
        return view('posts.editar', compact('post'));
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $request->validate(self::rules($post->id));
        $post->update($request->all());

        return redirect()->route('posts.index')->with('mensaje', 'Post Editado');

        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.index')->with('mensaje', 'Post Borrado');
        //
    }

    private static function rules(?int $id = null): array
    {
        return [
            'titulo' => ['required', 'string', 'min:3', 'max:100', 'unique:posts,titulo,'.$id],
            'contenido' => ['required', 'string', 'min:15', 'max:250'],
        ];

    }
}
