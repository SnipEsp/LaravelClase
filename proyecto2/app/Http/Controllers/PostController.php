<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        return view('posts.index', compact('posts')); // <--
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
        $datos = $request->validate(self::rules());
        // ahora vamos a configurar el tema de la imagen, para añadir una por defecto
        $datos['imagen'] = $request->imagen?->store('imagenes') ?? '/imagenes/noimage.webp';
        // Esto hace que con ? compruebe si no es nulo, y si no es nulo, guarda el archivo en la carpeta con su ruta, y, si sí es nulo, guarda la predeterminada.
        Post::create($datos);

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
        return view('posts.edit', compact('post')); // Recordar que se le pasa un array asociativo, con compact es más directo
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        // Ahora vamos a hacer el metodo para actualizar posts
        $imagenVieja = $post->imagen;
        $datos = $request->validate(self::rules($post->id));
        if ($request->imagen) {
            // Si ocurre esto es porque se ha subido una nueva imagen
            // 1.- Guardamos la imagen nueva y atualizamos el campo imagen con la ruta
            $datos['imagen'] = $request->imagen->store('imagenes');
            // 2.- Eliminamos la vieja Si no es noimage.webp
            if (basename($imagenVieja) != 'noimage.webp') {
                Storage::delete($imagenVieja);
            }
        }
        $post->update($datos);
        return redirect()->route('posts.index')->with('mensaje', 'Post Editado Correctamente');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        // Ahora vamos a hacer el metodo para borrar el post y su imagen si no es la predeterminada 'noimage.webp'
        $imagenVieja = $post->imagen;
        $post->delete();
        if (basename($imagenVieja) != 'noimage.webp') {
            Storage::delete($imagenVieja);
        }

        return redirect()->route('posts.index')->with('mensaje', 'Post Borrado');
        // Para esto podríamos usar Observers
    }

    public function rules(?int $id = null): array
    {
        return [
            'titulo' => ['required', 'string', 'min:3', 'max:100', 'unique:posts,titulo,'.$id], // Importante no dejar espacios
            'contenido' => ['required', 'string', 'min:15', 'max:250'],
            'estado' => ['required', 'in:Publicado,Borrador'],
            'imagen' => ['nullable', 'image', 'max:2048'],

        ];

    }

    // Ahora vamos a crear un metodo para editar el estado sin tener que meternos al formulario de editar
    // Sin mensajería porque no es necesario
    public function cambiarEstado(Post $post) {
        $estado=$post->estado=='Publicado' ? 'Borrador' : 'Publicado';
        $post->update(compact('estado')); // tambien se podria hacer con un array asociativo ['estado'=>$estado]
        return redirect()->route('posts.index');

    }
}
