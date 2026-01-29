{{-- @extends('layouts.app')

@section('title', env("APP_NAME"))

@section('content')
    <section id="habitaciones" class="pt-20 bg-">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(!$rooms)
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    Habitaciones <span class="text-blue-600">que tenemos disponibles para ti</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Descubre nuestras elegantes habitaciones diseñadas para brindarte el máximo confort y relajación
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($rooms as $room)
                    <div class="room-card bg-white w-full rounded-2xl shadow-lg overflow-hidden">
                        <div class="relative">
                            <img src="{{asset($room->fotosURL)}}"
                                alt="Suite Presidencial" class="w-full h-64 object-cover">
                            <div @class([
                                'absolute top-4 right-4 bg-gradient-to-r',
                                'from-green-500 from-60% to-green-400 to-90%' => $room->room_state->estado === "Libre",
                                'from-orange-500 from-60% to-orange-400 to-90%' => $room->room_state->estado === "Ocupada",
                                'from-red-500 from-60% to-red-400 to-90%' => $room->room_state->estado === "Fuera de servicio",
                                'from-blue-500 from-60% to-blue-400 to-90%' => $room->room_state->estado === "En Mantenimiento",
                                'text-white px-3 py-1 rounded-full text-sm font-semibold',
                            ])>
                                <i class="fas fa-crown mr-1"></i>{{$room->room_state->estado === 'Libre' ? 'Disponible' : $room->room_state->estado}}
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">{{$room->room_type->tipo_habitacion}}</h3>
                            <p class="text-gray-600 mb-4">{{ $room->descripcion }}</p>
                            <p @class([
                                'text-green-500' => $room->room_state->estado === "Libre",
                                'text-orange-500' => $room->room_state->estado === "Ocupada",
                                'text-red-500' => $room->room_state->estado === "Fuera de servicio",
                                'text-blue-500' => $room->room_state->estado === "En Mantenimiento",
                            ])>
                                {{ $room->room_state->estado === 'Libre' ? 'Disponible' : $room->room_state->estado}}
                            </p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center text-gray-500">
                                    <i class="fas fa-users mr-2"></i>
                                    <span>{{ $room->capacidad }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-3xl font-bold text-blue-600">Bs.{{ $room->precio }}</span>
                                    <span class="text-gray-500">/noche</span>
                                </div>
                            </div>
                            <button
                                class="w-full mt-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all">
                                Reservar Ahora
                            </button>
                        </div>
                    </div>
                @endforeach
                @else
                    <div class="text-center mb-16">
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                            {{$rooms}} <span class="text-blue-600"></span>
                        </h2>
                        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                            Estamos teniendo algunos invenientes. estamos haciendo lo posible por corregirlo por favor intente más tarde.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>
    @if(!$rooms)
        <div class="my-14 mx-auto px-6"> 
            {{ $rooms->links() }}
        </div>
    @endif
@endsection --}}


@extends('layouts.app')

@section('title', env("APP_NAME"))

@section('content')
    <section id="habitaciones" class="pt-20 bg-">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                @isset($error)
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 dark:text-white mb-4">
                        Oops! <span class="text-blue-600 dark:text-blue-400">{{$error}}</span>
                    </h2>
                @else
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 dark:text-gray-200 mb-4">
                        Habitaciones <span class="text-blue-600 dark:text-blue-500">que tenemos disponibles para ti</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl dark:text-gray-500 mx-auto">
                            Descubre nuestras elegantes habitaciones diseñadas para brindarte el máximo confort y relajación
                    </p>
                @endisset
            </div>

            @if($rooms->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($rooms as $room)
                        <div class="room-card bg-white w-full  dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                            <div class="relative">
                                <img src="{{ asset($room->fotosURL) }}"
                                    alt="Suite Presidencial" class="w-full h-64 object-cover">
                                <div @class([
                                    'absolute top-4 right-4 bg-gradient-to-r',
                                    'from-green-500 from-60% to-green-400 to-90%' => $room->room_state->estado === "Libre",
                                    'from-orange-500 from-60% to-orange-400 to-90%' => $room->room_state->estado === "Ocupada",
                                    'from-red-500 from-60% to-red-400 to-90%' => $room->room_state->estado === "Fuera de servicio",
                                    'from-blue-500 from-60% to-blue-400 to-90%' => $room->room_state->estado === "En Mantenimiento",
                                    'text-white px-3 py-1 rounded-full text-sm font-semibold',
                                ])>
                                    <i class="fas fa-crown mr-1"></i>{{ $room->room_state->estado === 'Libre' ? 'Disponible' : $room->room_state->estado }}
                                </div>
                            </div>
                            <div class="p-6">
                                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-300 mb-2">{{ $room->room_type->tipo_habitacion }}</h3>
                                <p class="text-gray-600 dark:text-gray-400 mb-4">R-{{$room->codigo.' '. $room->descripcion }}</p>
                                <p @class([
                                    'text-green-500' => $room->room_state->estado === "Libre",
                                    'text-orange-500' => $room->room_state->estado === "Ocupada",
                                    'text-red-500' => $room->room_state->estado === "Fuera de servicio",
                                    'text-blue-500' => $room->room_state->estado === "En Mantenimiento",
                                ])>
                                    {{ $room->room_state->estado === 'Libre' ? 'Disponible' : $room->room_state->estado }}
                                </p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center text-gray-500 dark:text-gray-200">
                                        <i class="fas fa-users mr-2"></i>
                                        <span>{{ $room->capacidad }}</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-3xl font-bold text-blue-600 dark:text-blue-500">Bs.{{ $room->precio }}</span>
                                        <span class="text-gray-500 dark:text-gray-300">/noche</span>
                                    </div>
                                </div>
                                @auth
                                <form action="{{route('reservas.create')}}" method="get">
                                    @csrf
                                    <input type="hidden" name="room_id" value="{{ $room->id }}">
                                    <button type="submit"
                                        class="w-full mt-4 bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-500 dark:to-purple-700 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 dark:hover:from-blue-600 dark:hover:to-purple-800 transition-all">
                                        Reservar Ahora
                                    </button>
                                </form>
                                @else
                                    <a href="{{ route('login') }}" 
                                    class="inline-flex justify-center items-center w-full mt-4 bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-500 dark:to-purple-700 text-white py-3 px-6 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 dark:hover:from-blue-600 dark:hover:to-purple-800 transition-all">
                                    Login para reservar
                                    </a>
                                @endauth
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="my-14 mx-auto px-6"> 
                    {{ $rooms->links() }}
                </div>
            @else
                @isset($error)
                <x-info-box 
                    message="Estamos trabajando para resolver el inconveniente"
                    description="¡Mil disculpas por el inconveniente, volveremos lo mas pronto posible!"
                    icon="exclamation-triangle"
                    color="yellow"
                     />
                @else
                <x-info-box 
                    message="No se encontraron habitaciones disponibles"
                    description="Por favor intente nuevamente más tarde"
                    icon="circle-info"
                    color="blue"
                    />
                @endisset
            @endif
        </div>
    </section>
@endsection