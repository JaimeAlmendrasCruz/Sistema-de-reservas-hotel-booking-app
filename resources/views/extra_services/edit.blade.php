@extends('layouts.app')

@section('title', env("APP_NAME"))

@section('content')
  @if ($errors->any())
    <div class="bg-red-500 border border-red-500 text-white-800 px-4 py-3 rounded relative mb-4" role="alert">
    <strong class="font-bold">¡Ups! Algo salió mal.</strong>
    <ul class="mt-2 list-disc list-inside text-sm">
    @foreach ($errors->all() as $error)
    <li>{{ $error }}</li>
    @endforeach
    </ul>
    </div>
  @endif

  <div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Editar Registro</h1>
    <form action="{{ route('servicios_extras.update', $servicios_extra) }}" method="POST"
    class="bg-white shadow-md rounded-lg p-6">
    @csrf
    @method('PUT')

    <div class="mb-4">
      <label for="nombre_servicio" class="block text-gray-700 text-sm font-bold mb-2">Nombre del Servicio</label>
      <input type="text" name="nombre_servicio" id="nombre_servicio"
      class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
      value="{{ $servicios_extra->nombre_servicio }}" required>
    </div>

    <div class="mb-4">
      <label for="precio" class="block text-gray-700 text-sm font-bold mb-2">Precio</label>
      <input type="number" step="0.01" name="precio" id="precio"
      class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
      value="{{ $servicios_extra->precio }}" required />
    </div>

    <div class="mb-6">
      <label for="descripcion" class="block text-gray-700 text-sm font-bold mb-2">Descripción</label>
      <textarea name="descripcion" id="descripcion"
      class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline h-32 resize-none"
      rows="3" required>{{ $servicios_extra->descripcion }}</textarea>
    </div>

    <div class="flex items-center justify-between">
      <button type="submit"
      class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
      Actualizar
      </button>
      <a href="{{ route('servicios_extras.index') }}"
      class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
      Cancelar
      </a>
    </div>
    </form>
  </div>
@endsection