@extends('layouts.principal')
@section('titulo')
    Editar Post
@endsection
@section('cabecera')
    Editar Post
@endsection
@section('contenido')
    <div class="max-w-xl mx-auto bg-white rounded-xl shadow-md p-6">

        {{-- Formulario: action a posts.store, method POST, y dentro @csrf --}}
        <form action="{{ route('posts.update', $post) }}" method="POST" class="space-y-5" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Título --}}
            <div>
                <label for="titulo" class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fa-solid fa-heading"></i> Título
                </label>
                {{-- value="{{ old('titulo') }}" para recuperar lo escrito si falla la validación --}}
                <input type="text" id="titulo" name="titulo" value="{{ @old('titulo', $post->titulo) }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                {{-- Mensaje de error de validación: @error('titulo') ... @enderror --}}
                <x-error error="titulo" />
            </div>

            {{-- Contenido --}}
            <div>
                <label for="contenido" class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fa-solid fa-align-left"></i> Contenido
                </label>
                {{-- El old('contenido') va entre las etiquetas del textarea --}}
                <textarea id="contenido" name="contenido" rows="5"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ @old('contenido', $post->contenido) }}</textarea>
                {{-- Mensaje de error de validación: @error('contenido') ... @enderror --}}
                <x-error error="contenido" />
            </div>

            {{-- Estado (radio buttons) --}}
            <div>
                <span class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fa-solid fa-toggle-on"></i> Estado
                </span>
                <div class="flex gap-6">
                    <label class="inline-flex items-center gap-2 text-gray-700">
                        {{-- Aquí iría el checked según old('estado') --}}
                        <input type="radio" name="estado" value="Publicado" class="accent-green-600"
                            @checked(@old('estado', $post->estado) == 'Publicado')>
                        Publicado
                    </label>
                    <label class="inline-flex items-center gap-2 text-gray-700">
                        {{-- Borrador es el valor por defecto de la BD, podría ir checked --}}
                        <input type="radio" name="estado" value="Borrador" class="accent-yellow-500"
                            @checked(@old('estado', $post->estado) == 'Borrador')>
                        Borrador
                    </label>
                </div>
                <x-error error="estado" />
                {{-- Mensaje de error de validación: @error('estado') ... @enderror --}}
            </div>
            <label for="imagen" class="block text-sm font-semibold text-gray-700 mb-1">
                <i class="fa-solid fa-image text-blue-600"></i> Imagen
            </label>
            <div class="w-full h-96 rounded-lg relative">
                <input type="file" name="imagen" id="idimagen" accept="image/" class="hidden" />
                <label for="idimagen"
                    class="text-white bg-black rounded-lg p-2 font-semibold absolute bottom-2 right-2 fa-upload">SUBIR</label>
                <img src="{{ Storage::url($post->imagen) }}" class="w-full h-full object-cover" id="preview"
                    alt="Imagen Post" />
            </div>
            <x-error error="imagen" />


            {{-- Botones --}}
            <div class="flex gap-2 pt-2">
                {{-- Cancelar: href con la ruta posts.index --}}
                <a href="{{ route('posts.index') }}"
                    class="flex-1 text-center bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded-lg">
                    <i class="fa-solid fa-xmark"></i> Cancelar
                </a>
                {{-- Enviar --}}
                <button type="submit"
                    class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg cursor-pointer">
                    <i class="fa-solid fa-paper-plane"></i> Enviar
                </button>
            </div>
        </form>
        <script>
            document.getElementById("idimagen").onchange = function() {
                const [file] = this.files;
                if (file) {
                    // Método moderno y eficiente
                    document.getElementById("preview").src = URL.createObjectURL(file);
                }
            };
        </script>
    </div>
@endsection
