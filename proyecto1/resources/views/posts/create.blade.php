@extends('plantillas.base')
@section('titulo')
    Crear post
@endsection
@section('cabecera')
    Crear post
@endsection
@section('contenido')
    <form method="POST" action="{{ route('posts.store') }}" class="mx-auto mt-4 max-w-xl rounded bg-white p-6 shadow">
        @csrf
        <div class="mb-4">
            <label for="titulo" class="mb-1 block font-semibold text-gray-700">Título</label>
            <input type="text" id="titulo" name="titulo" placeholder="Título del post" value="{{ @old('titulo') }}"
                class="w-full rounded border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none">
            <!-- ponemos @ old('titulo') para que se acuerde de lo que teniamos escrito y que si fallamos la validacion no se pierda-->
            <x-error nomError="titulo" />
        </div>
        <div class="mb-6">
            <label for="contenido" class="mb-1 block font-semibold text-gray-700">Contenido</label>
            <textarea id="contenido" name="contenido" rows="5" placeholder="Escribe el contenido..."
                class="w-full rounded border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none">{{ @old('contenido') }}</textarea>
            <x-error nomError="contenido" />
        </div>



        <div class="flex justify-between">
            <a href="{{ route('posts.index') }}"
                class="inline-flex items-center gap-2 rounded bg-gray-500 px-4 py-2 font-semibold text-white hover:bg-gray-600">
                <i class="fa-solid fa-arrow-left"></i> Volver
            </a>
            <button type="submit"
                class="inline-flex items-center gap-2 rounded bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">
                <i class="fa-solid fa-floppy-disk"></i> Guardar
            </button>
        </div>
    </form>
@endsection
