{{-- @extends('layouts.app')

@section('title', env("APP_NAME"))

@section('content')

  <div class="text-center mb-16 mt-4">
    <a href="{{ route('servicios_extras.create') }}"
    class=" bg-blue-400 p-3 text-white rounded-lg font-semibold hover:to-blue-800">Crear Nuevo Post</a>
    @isset($error)
    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
    Oops! <span class="text-blue-600">{{$error}}</span>
    </h2>

    @endisset
  </div>


  @if($extra_services->isNotEmpty())
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    @foreach($extra_services as $servicios_extra)
    <div class="room-card bg-white w-full rounded-2xl shadow-lg overflow-hidden">
    <div class="relative">
    </div>
    <div class="p-6">
      <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $servicios_extra->nombre_servicio }}</h3>
      <p class="text-gray-600 mb-4">{{ $servicios_extra->descripcion }}</p>
      <div class="flex items-center justify-between">
      <div class="flex items-center text-gray-500">
      <i class="fas fa-users mr-2"></i>
      </div>
      <div class="text-right">
      <span class="text-3xl font-bold text-blue-600">Bs.{{ $servicios_extra->precio }}</span>
      </div>
      </div>
      <a href="{{ route('servicios_extras.edit', $servicios_extra) }}"
      class="w-full mt-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all text-center block">
      Editar</a>

      <form action="{{ route('servicios_extras.destroy', $servicios_extra) }}" method="POST" style="display: inline;">
      @csrf
      @method('DELETE')
      <button type="submit" class="w-full mt-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all"
      onclick="return confirm('¿Estás seguro?')">Eliminar</button>
      </form>
    </div>
    </div>
    @endforeach
    </div>

    <div class="my-14 mx-auto px-6">
    </div>
  @else
    @isset($error)
    <x-info-box message="Estamos trabajando para resolver el inconveniente"
    description="¡Mil disculpas por el inconveniente, volveremos lo mas pronto posible!" icon="exclamation-triangle"
    color="yellow" />
    @else
    <x-info-box message="No se encontraron habitaciones disponibles" description="Por favor intente nuevamente más tarde"
    icon="circle-info" color="blue" />
    @endisset
  @endif

@endsection --}}

@extends('layouts.app')

@section('title', env("APP_NAME"))

@section('content')

<div class="text-center mb-16 mt-4">
    <a href="{{ route('servicios_extras.create') }}"
    class=" bg-blue-400 p-3 text-white rounded-lg font-semibold hover:to-blue-800">Crear Nuevo Post</a>
    @isset($error)
    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
    Oops! <span class="text-blue-600">{{$error}}</span>
    </h2>

    @endisset
</div>


@if($extra_services->isNotEmpty())
    {{-- Asegúrate que este contenedor no tenga una altura fija o máxima que lo restrinja --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 p-4"> 
    @foreach($extra_services as $servicios_extra)
    {{-- Removemos h-full de la tarjeta, ya no es necesario si queremos que crezca con el contenido --}}
    {{-- Mantenemos flex flex-col para organizar el contenido interno --}}
    <div class="room-card bg-white w-full rounded-2xl shadow-lg overflow-hidden flex flex-col"> 
        <div class="relative">
            {{-- Si tuvieras una imagen, iría aquí --}}
        </div>
        <div class="p-6 flex flex-col justify-between flex-grow"> 
            <div> 
                <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $servicios_extra->nombre_servicio }}</h3>
                {{-- *** CAMBIO CLAVE AQUÍ: Remover clases de altura fija y truncado *** --}}
                <p class="text-gray-600 mb-4">{{ $servicios_extra->descripcion }}</p> 
            </div>
            <div> 
                <div class="flex items-center justify-between mt-auto"> 
                    <div class="flex items-center text-gray-500">
                        <i class="fas fa-users mr-2"></i>
                    </div>
                    <div class="text-right">
                        <span class="text-3xl font-bold text-blue-600">Bs.{{ $servicios_extra->precio }}</span>
                    </div>
                </div>
                <a href="{{ route('servicios_extras.edit', $servicios_extra) }}"
                class="w-full mt-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all text-center block">
                Editar</a>

                <form action="{{ route('servicios_extras.destroy', $servicios_extra) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full mt-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all"
                onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
    </div>

    <div class="my-14 mx-auto px-6">
    {{-- {{ $servicios_extra->links() }} --}}
    </div>
@else
    @isset($error)
    <x-info-box message="Estamos trabajando para resolver el inconveniente"
    description="¡Mil disculpas por el inconveniente, volveremos lo mas pronto posible!" icon="exclamation-triangle"
    color="yellow" />
    @else
    <x-info-box message="No se encontraron habitaciones disponibles" description="Por favor intente nuevamente más tarde"
    icon="circle-info" color="blue" />
    @endisset
@endif

@endsection