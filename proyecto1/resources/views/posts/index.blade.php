@extends('plantillas.base')
@section('titulo')
    posts
@endsection
@section('cabecera')
    Mis posts
@endsection
@section('contenido')
    <div class="mb-4 flex justify-start">
        <a href="{{ route('posts.create') }}"
            class="inline-flex items-center gap-2 rounded bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">
            <i class="fa-solid fa-plus"></i> Crear post
        </a>
    </div>
    <table class="w-full overflow-hidden rounded bg-white text-left text-sm shadow">
        <thead class="bg-gray-700 text-white">
            <tr>
                <th class="px-4 py-2">Id</th>
                <th class="px-4 py-2">Título</th>
                <th class="px-4 py-2">Contenido</th>
                <th class="px-4 py-2">Creado</th>
                <th class="px-4 py-2">Actualizado</th>
                <th class="px-4 py-2 text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $item)
                <tr class="border-b hover:bg-gray-100">
                    <td class="px-4 py-2">{{ $item->id }}</td>
                    <td class="px-4 py-2">{{ $item->titulo }}</td>
                    <td class="px-4 py-, compact('posts')2">{{ $item->contenido }}</td>
                    <td class="px-4 py-2">{{ $item->created_at->format('d/m/Y h:i:s') }}</td>
                    <td class="px-4 py-2">{{ $item->updated_at->format('d/m/Y h:i:s') }}</td>
                    <td class="px-4 py-2 text-center">
                        <form action="{{ route('posts.destroy', $item) }}" method="POST">
                            @csrf <!-- Esto se pone para evitar este tipo de ataque, por seguridad -->
                            @method('DELETE')
                            <!-- Esto es porque destroy() espera un metodo delete, se puede ver con php artisan r:l -->
                            <a href="{{ route('posts.edit', $item) }}" class="text-yellow-500 hover:text-yellow-600"><i
                                    class="fa-solid fa-pen-to-square"></i></a>
                            <button type="submit" class="ml-3 text-red-500 hover:text-red-600"><i
                                    class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-2">
        {{ $posts->links() }}
    </div>
@endsection
@section('alertas')
@endsection
