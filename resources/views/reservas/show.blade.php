@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 transition-colors duration-300">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-6xl mx-auto">
            <!-- Encabezado mejorado -->
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-8">
                <div class="space-y-2">
                    <div class="flex items-center gap-3">
                        <div class="w-1 h-8 bg-gradient-to-b from-blue-500 to-purple-600 rounded-full"></div>
                        <h1 class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 dark:from-white dark:to-gray-200 bg-clip-text text-transparent">
                            Reserva #{{ $reserva->id }}
                        </h1>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 ml-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Creada el {{ \Carbon\Carbon::parse($reserva->fecha_creacion)->format('d/m/Y H:i') }}
                    </p>
                </div>
                
                <!-- Estado con mejor diseño -->
                <div class="relative">
                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold shadow-lg backdrop-blur-sm border
                        @switch($reserva->estado_reserva)
                            @case(1) bg-amber-50 text-amber-800 border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-800 @break
                            @case(2) bg-blue-50 text-blue-800 border-blue-200 dark:bg-blue-900/30 dark:text-blue-300 dark:border-blue-800 @break
                            @case(3) bg-emerald-50 text-emerald-800 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800 @break
                            @case(4) bg-purple-50 text-purple-800 border-purple-200 dark:bg-purple-900/30 dark:purple-red-300 dark:purple-red-800 @break
                            @case(5) bg-red-50 text-red-800 border-red-200 dark:bg-red-900/30 dark:text-red-300 dark:border-red-800 @break
                            @case(6) bg-red-50 text-red-800 border-red-200 dark:bg-red-900/30 dark:text-red-300 dark:border-red-800 @break
                            @default bg-gray-50 text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700
                        @endswitch">
                        <div class="w-2 h-2 rounded-full mr-2
                            @switch($reserva->estado_reserva)
                                @case(1) bg-amber-400 animate-pulse @break
                                @case(2) bg-blue-400 @break
                                @case(3) bg-emerald-400 @break
                                @case(4) bg-purple-400 @break
                                @case(5) bg-red-400 @break
                                @default bg-gray-400
                            @endswitch">
                        </div>
                        @switch($reserva->estado_reserva)
                            @case(1) Solicitada @break
                            @case(2) Confirmada @break
                            @case(3) En uso @break
                            @case(4) Finalizada @break
                            @case(5) Cancelada @break
                            @case(6) Cancelada por administración @break
                            @default Estado desconocido
                        @endswitch
                    </span>
                </div>
            </div>

            <!-- Tarjeta principal mejorada -->
            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 dark:border-gray-700/50 overflow-hidden mb-8 hover:shadow-2xl transition-all duration-300">
                <div class="lg:flex">
                    <!-- Sección izquierda - Imagen de la habitación -->
                    <div class="lg:w-2/5 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-black/20 to-transparent z-10"></div>
                        <img class="w-full h-80 lg:h-full object-cover hover:scale-105 transition-transform duration-500" 
                             src="{{ asset($reserva->room->fotosURL) }}" 
                             alt="Habitación {{ $reserva->room->codigo }}"
                             onerror="this.src='{{ asset('images/placeholder-room.jpg') }}'">
                        <div class="absolute bottom-4 left-4 z-20">
                            <span class="bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-medium text-gray-800 dark:text-gray-200">
                                {{ $reserva->room->codigo }}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Sección derecha - Información -->
                    <div class="p-8 lg:w-3/5 space-y-8">
                        <!-- Información de la habitación -->
                        <div class="space-y-4">
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                                {{ $reserva->room->codigo }} - {{ $reserva->room->descripcion }}
                            </h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                                    <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/50 rounded-lg flex items-center justify-center mr-3">
                                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Capacidad</p>
                                        <p class="font-semibold text-gray-800 dark:text-white">{{ $reserva->room->capacidad }} persona(s)</p>
                                    </div>
                                </div>
                                <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                                    <div class="w-10 h-10 bg-green-100 dark:bg-green-900/50 rounded-lg flex items-center justify-center mr-3">
                                        <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Precio por noche</p>
                                        <p class="font-semibold text-gray-800 dark:text-white">Bs.{{ number_format($reserva->room->precio, 2) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Fechas y estadía -->
                        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                            <!-- Período de estadía -->
                            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 p-6 rounded-xl border border-blue-100 dark:border-blue-800/30">
                                <h3 class="font-bold text-gray-800 dark:text-white mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Período de estadía
                                </h3>
                                @if($reserva->fecha_entrada != '0000-00-00 00:00:00')
                                    <div class="space-y-3">
                                        <div class="flex items-center p-2 bg-white/50 dark:bg-gray-800/50 rounded-lg">
                                            <div class="w-3 h-3 bg-green-400 rounded-full mr-3"></div>
                                            <div>
                                                <span class="text-sm text-gray-500 dark:text-gray-400">Entrada</span>
                                                <p class="font-semibold text-gray-800 dark:text-white">{{ \Carbon\Carbon::parse($reserva->fecha_entrada)->format('d/m/Y H:i') }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center p-2 bg-white/50 dark:bg-gray-800/50 rounded-lg">
                                            <div class="w-3 h-3 bg-red-400 rounded-full mr-3"></div>
                                            <div>
                                                <span class="text-sm text-gray-500 dark:text-gray-400">Salida</span>
                                                <p class="font-semibold text-gray-800 dark:text-white">{{ \Carbon\Carbon::parse($reserva->fecha_salida)->format('d/m/Y H:i') }}</p>
                                            </div>
                                        </div>
                                        @php
                                            $entrada = \Carbon\Carbon::parse($reserva->fecha_entrada);
                                            $salida = \Carbon\Carbon::parse($reserva->fecha_salida);
                                            $dias = $entrada->diffInDays($salida);
                                        @endphp
                                        <div class="mt-4 p-3 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                                            <div class="flex items-center justify-between">
                                                <span class="text-sm font-medium text-blue-800 dark:text-blue-300">Duración total</span>
                                                <span class="font-bold text-blue-900 dark:text-blue-200">{{ $dias }} noche(s)</span>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <p class="text-gray-500 dark:text-gray-400 italic">Fechas no definidas</p>
                                @endif
                            </div>

                            <!-- Información de pago -->
                            <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 p-6 rounded-xl border border-green-100 dark:border-green-800/30">
                                <h3 class="font-bold text-gray-800 dark:text-white mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    Información de pago
                                </h3>
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center p-2 bg-white/50 dark:bg-gray-800/50 rounded-lg">
                                        <span class="text-gray-600 dark:text-gray-400">Precio por noche</span>
                                        <span class="font-semibold text-gray-800 dark:text-white">Bs.{{ number_format($reserva->room->precio, 2) }}</span>
                                    </div>
                                    <div class="flex justify-between items-center p-2 bg-white/50 dark:bg-gray-800/50 rounded-lg">
                                        <span class="text-gray-600 dark:text-gray-400">Noches</span>
                                        <span class="font-semibold text-gray-800 dark:text-white">{{ $dias ?? 0 }}</span>
                                    </div>
                                    <div class="border-t border-green-200 dark:border-green-700 pt-3">
                                        <div class="flex justify-between items-center p-3 bg-gradient-to-r from-green-100 to-emerald-100 dark:from-green-900/40 dark:to-emerald-900/40 rounded-lg">
                                            <span class="font-bold text-green-800 dark:text-green-300">Total a pagar</span>
                                            <span class="text-2xl font-bold text-green-900 dark:text-green-200">Bs.{{ number_format($reserva->monto_total, 2) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información del cliente -->
            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 dark:border-gray-700/50 p-8 mb-8">
                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
                    <div class="w-8 h-8 bg-purple-100 dark:bg-purple-900/50 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    Información del cliente
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="space-y-1">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Nombre completo</p>
                        <p class="text-lg font-semibold text-gray-800 dark:text-white">{{ $reserva->user->name }} {{ $reserva->user->ap }} {{ $reserva->user->am }}</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Documento de identidad</p>
                        <p class="text-lg font-semibold text-gray-800 dark:text-white">{{ $reserva->user->ci }}</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Teléfono</p>
                        <p class="text-lg font-semibold text-gray-800 dark:text-white">{{ $reserva->user->telefono }}</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Correo electrónico</p>
                        <p class="text-lg font-semibold text-gray-800 dark:text-white break-all">{{ $reserva->user->email }}</p>
                    </div>
                    <div class="md:col-span-2 space-y-1">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Dirección</p>
                        <p class="text-lg font-semibold text-gray-800 dark:text-white">{{ $reserva->user->direccion }}</p>
                    </div>
                </div>
            </div>

            <!-- Botones de acción mejorados -->
            <div class="flex flex-col sm:flex-row justify-end gap-4">
                <a href="{{ route('profile.index') }}" 
                   class="group px-6 py-3 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 hover:border-gray-400 dark:hover:border-gray-500 transition-all duration-300 flex items-center justify-center font-medium shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Volver al listado
                </a>

                {{-- @if($reserva->estado_reserva == 1)
                  <form action="{{ route('reservas.update', $reserva->id) }}" method="POST">
                      @csrf
                      @method('PATCH')
                    <button type="submit" 
                            class="group px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white rounded-xl transition-all duration-300 flex items-center justify-center font-medium shadow-lg hover:shadow-xl hover:scale-105">
                        <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Confirmar Reserva
                    </button>
                  </form>
                @endif --}}

                @if($reserva->estado_reserva != 5 && $reserva->estado_reserva != 6)
                    <a href="{{ route('reservas.edit', $reserva->id) }}" 
                       class="group px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl transition-all duration-300 flex items-center justify-center font-medium shadow-lg hover:shadow-xl hover:scale-105">
                        <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Editar
                    </a>
                @endif

                @if($reserva->estado_reserva != 5 && $reserva->estado_reserva != 6)
                <form action="{{ route('reservas.update', $reserva->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="cancelar" value="5"/>
                    <button type="submit" 
                            class="group px-6 py-3 bg-gradient-to-r from-red-600 to-pink-600 hover:from-red-700 hover:to-pink-700 text-white rounded-xl transition-all duration-300 flex items-center justify-center font-medium shadow-lg hover:shadow-xl hover:scale-105">
                        <svg class="w-5 h-5 mr-2 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Cancelar Reserva
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection