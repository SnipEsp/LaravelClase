@extends('layouts.principal')
@section('titulo')
    Posts
@endsection
@section('cabecera')
    Posts Al-Ándalus
@endsection
@section('contenido')
    {{-- Botón crear: aquí iría la ruta, href="{{ route('posts.create') }}" --}}
    <div class="mb-4">
        <a href="{{ route('posts.create') }}"
            class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg shadow">
            <i class="fa-solid fa-plus"></i> Crear
        </a>
    </div>

    {{-- Grid: 1 columna (pequeñas), 2 (medianas), 3 (grandes) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        {{-- AQUÍ EMPIEZA EL BUCLE (@forelse / @foreach de $posts) --}}
        @foreach ($posts as $item)
            {{-- Card (un ejemplo, es lo que se repite por cada post) --}}
            <div @class([
                'bg-white rounded-xl shadow-md overflow-hidden flex flex-col',
                'md:col-span-2' => $loop->first,
                'hover:scale-[1.02] hover:shadow-xl transition-all duration-300 ease-in-out',
            ])>

                {{-- Imagen del post: src con asset('storage' . $post->imagen) --}}
                <img src="{{ Storage::url($item->imagen) }}" alt="Título del post" class="w-full h-48 object-cover">

                <div class="p-4 flex flex-col grow">
                    <div class="flex items-start justify-between gap-2 mb-2">
                        {{-- Titulo del Post --}}
                        <h3 class="text-lg font-bold text-gray-800">{{ $item->titulo }}</h3>

                        {{-- Estado --}}
                        {{-- Aquí iría un @if / operador ternario para cambiar las clases de color y el texto --}}
                        <form action="{{ route('posts.estado', $item) }}" method="POST" class="shrink-0">
                            @csrf
                            {{-- He convertido el span en unboton para cambiar entre uno y otro directamente --}}
                            @method('PATCH')
                            <button type="submit" @class([
                                'text-xs font-semibold px-2 py-1 rounded-full cursor-pointer',
                                'bg-green-100 text-green-700' => $item->estado == 'Publicado',
                                'bg-red-100 text-red-700' => $item->estado == 'Borrador',
                            ])>
                                {{ $item->estado }}
                            </button>
                        </form>
                    </div>

                    {{-- Contenido del post --}}
                    <p class="text-gray-600 text-sm grow">{{ $item->contenido }}</p>

                    <div class="mt-3 text-xs text-gray-500 space-y-1">
                        {{-- Fecha de creación (created_at) --}}
                        <p><i class="fa-regular fa-calendar-plus"></i> {{ $item->created_at->diffForHumans() }}</p>
                        {{-- Fecha de actualización (updated_at) --}}
                        <p><i class="fa-regular fa-calendar-check"></i> {{ $item->updated_at->diffForHumans() }}</p>
                    </div>

                    <div class="mt-4 flex gap-2">
                        {{-- Botón editar: href con la ruta posts.edit del post --}}
                        <a href="{{ route('posts.edit', $item) }}"
                            class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-3 py-2 rounded-lg">
                            <i class="fa-solid fa-pen-to-square"></i> Editar
                        </a>

                        {{-- Botón borrar: formulario con action a posts.destroy, method POST,
                         y dentro @csrf y @method('DELETE') --}}
                        <form action="{{ route('posts.destroy', $item) }}" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Borrar definitivamente el post?')"
                                class="w-full bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-3 py-2 rounded-lg cursor-pointer">
                                <i class="fa-solid fa-trash"></i> Borrar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
        {{-- AQUÍ TERMINA EL BUCLE (@empty con mensaje si no hay posts, y @endforelse) --}}
    </div>
    <div class="mt-1">{{ $posts->links() }}</div>
    {{-- Paginación: aquí iría {{ $posts->links() }} --}}
@endsection
{{-- Aquí mostramos los mensajes de la sesion de mensajeria con el componente mensaje --}}
@section('alertas')
    <x-mensaje />
@endsection
