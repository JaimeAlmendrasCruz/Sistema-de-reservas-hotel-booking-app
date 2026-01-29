<x-app-layout>
    <x-slot name="header">
        <x-nav-link :href="route('profile.index')">
            {{ __('Mis reservas') }}
        </x-nav-link>
        <x-nav-link :href="route('profile.edit')">
            {{ __('Perfil') }}
        </x-nav-link>
    </x-slot>

    @section('content')
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 transition-colors duration-300">
        <div class="container mx-auto px-4 py-8">
            <!-- Header mejorado -->
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8 gap-6">
                <div class="space-y-2">
                    <div class="flex items-center gap-3">
                        <div class="w-1 h-10 bg-gradient-to-b from-blue-500 to-purple-600 rounded-full"></div>
                        <h1 class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 dark:from-white dark:to-gray-200 bg-clip-text text-transparent">
                            Mis Reservas
                        </h1>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 ml-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        Gestiona todas tus reservas desde aquí
                    </p>
                </div>
                
                <a href="{{ route('rooms.index') }}" 
                   class="group px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl font-medium shadow-lg hover:shadow-xl transition-all duration-300 flex items-center gap-3 hover:scale-105">
                    <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Nueva Reserva
                </a>
            </div>

            <!-- Contenedor principal -->
            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 dark:border-gray-700/50 overflow-hidden">
                
                @forelse($reservas as $reserva)
                    <!-- Tarjeta de reserva moderna -->
                    <div class="group hover:bg-gray-50/50 dark:hover:bg-gray-700/30 transition-all duration-300 border-b border-gray-200 dark:border-gray-700 last:border-b-0 p-6">
                        <div class="flex flex-col lg:flex-row lg:items-center gap-6">
                            
                            <!-- Imagen y detalles de habitación -->
                            <div class="flex items-center gap-4 lg:flex-1">
                                <div class="relative">
                                    <img class="w-16 h-16 lg:w-20 lg:h-20 rounded-xl object-cover shadow-md group-hover:shadow-lg transition-shadow duration-300" 
                                         src="{{ asset($reserva->room->fotosURL) }}" 
                                         alt="Habitación {{ $reserva->room->codigo }}"
                                         onerror="this.src='{{ asset('images/placeholder-room.jpg') }}'">
                                    <div class="absolute -top-2 -right-2 w-6 h-6 bg-blue-500 dark:bg-blue-400 text-white text-xs rounded-full flex items-center justify-center font-bold">
                                        {{ $reserva->room->codigo }}
                                    </div>
                                </div>
                                <div class="space-y-1">
                                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">
                                        Habitación Nro.{{ $reserva->room->codigo }}
                                    </h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        {{ $reserva->room->descripcion ?? 'Habitación estándar' }}
                                    </p>
                                    <div class="flex items-center gap-1 text-sm text-gray-500 dark:text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        {{ $reserva->room->capacidad }} persona(s)
                                    </div>
                                </div>
                            </div>

                            <!-- Fechas -->
                            <div class="lg:flex-1 bg-gray-50 dark:bg-gray-700/30 p-4 rounded-xl">
                                <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-blue-500 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Período de estadía
                                </h4>
                                @if($reserva->fecha_entrada != '0000-00-00 00:00:00')
                                    <div class="space-y-2">
                                        <div class="flex items-center gap-2">
                                            <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                                            <span class="text-sm text-gray-600 dark:text-gray-400">Entrada:</span>
                                            <span class="text-sm font-semibold text-gray-800 dark:text-white">{{ \Carbon\Carbon::parse($reserva->fecha_entrada)->format('d/m/Y') }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <div class="w-2 h-2 bg-red-400 rounded-full"></div>
                                            <span class="text-sm text-gray-600 dark:text-gray-400">Salida:</span>
                                            <span class="text-sm font-semibold text-gray-800 dark:text-white">{{ \Carbon\Carbon::parse($reserva->fecha_salida)->format('d/m/Y') }}</span>
                                        </div>
                                        @php
                                            $entrada = \Carbon\Carbon::parse($reserva->fecha_entrada);
                                            $salida = \Carbon\Carbon::parse($reserva->fecha_salida);
                                            $dias = $entrada->diffInDays($salida);
                                        @endphp
                                        <div class="mt-2 px-2 py-1 bg-blue-100 dark:bg-blue-900/30 rounded-md">
                                            <span class="text-xs font-medium text-blue-800 dark:text-blue-300">{{ $dias }} noche(s)</span>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-sm text-gray-400 dark:text-gray-500 italic">Fechas no definidas</span>
                                @endif
                            </div>

                            <!-- Monto y Estado -->
                            <div class="lg:flex-1 space-y-4">
                                <!-- Monto -->
                                @if($reserva->estado_reserva != 5 && $reserva->estado_reserva != 6)
                                <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-xl border border-green-200 dark:border-green-800/30">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="text-sm font-medium text-green-700 dark:text-green-300">Total</span>
                                        </div>
                                        <span class="text-xl font-bold text-green-800 dark:text-green-200">Bs.{{ number_format($reserva->monto_total, 2) }}</span>
                                    </div>
                                </div>
                                @endif

                                <!-- Estado -->
                                <div class="flex justify-center">
                                    @switch($reserva->estado_reserva)
                                        @case(1)
                                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-amber-100 text-amber-800 border border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-800">
                                                <div class="w-2 h-2 bg-amber-400 rounded-full mr-2 animate-pulse"></div>
                                                Pendiente
                                            </span>
                                            @break
                                        @case(2)
                                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-blue-100 text-blue-800 border border-blue-200 dark:bg-blue-900/30 dark:text-blue-300 dark:border-blue-800">
                                                <div class="w-2 h-2 bg-blue-400 rounded-full mr-2"></div>
                                                Confirmada
                                            </span>
                                            @break
                                        @case(3)
                                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800">
                                                <div class="w-2 h-2 bg-emerald-400 rounded-full mr-2"></div>
                                                En uso
                                            </span>
                                            @break
                                        @case(4)
                                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-red-100 text-red-800 border border-red-200 dark:bg-red-900/30 dark:text-red-300 dark:border-red-800">
                                                <div class="w-2 h-2 bg-purple-400 rounded-full mr-2"></div>
                                                Finalizada
                                            </span>
                                            @break
                                        @case(5)
                                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-red-100 text-red-800 border border-red-200 dark:bg-red-900/30 dark:text-red-300 dark:border-red-800">
                                                <div class="w-2 h-2 bg-red-400 rounded-full mr-2"></div>
                                                Cancelada
                                            </span>
                                            @break
                                        @case(6)
                                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-red-100 text-red-800 border border-red-200 dark:bg-red-900/30 dark:text-red-300 dark:border-red-800">
                                                <div class="w-2 h-2 bg-red-400 rounded-full mr-2"></div>
                                                Cancelada por administración
                                            </span>
                                            @break
                                        @default
                                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-gray-100 text-gray-800 border border-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700">
                                                <div class="w-2 h-2 bg-gray-400 rounded-full mr-2"></div>
                                                Desconocido
                                            </span>
                                    @endswitch
                                </div>
                            </div>

                            <!-- Acciones -->
                            <div class="lg:flex-shrink-0">
                                <div class="flex flex-wrap justify-center lg:flex-col gap-2">
                                    <!-- Ver detalles -->
                                    <a href="{{ route('reservas.show', $reserva->id) }}" 
                                       class="group/btn p-3 bg-blue-100 hover:bg-blue-200 dark:bg-blue-900/30 dark:hover:bg-blue-900/50 text-blue-600 dark:text-blue-400 rounded-xl transition-all duration-300 hover:scale-110" 
                                       title="Ver detalles">
                                        <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    
                                    @if($reserva->estado_reserva != 5 && $reserva->estado_reserva != 6)
                                        <!-- Editar -->
                                        <a href="{{ route('reservas.edit', $reserva->id) }}" 
                                           class="group/btn p-3 bg-indigo-100 hover:bg-indigo-200 dark:bg-indigo-900/30 dark:hover:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 rounded-xl transition-all duration-300 hover:scale-110" 
                                           title="Editar">
                                            <svg class="w-5 h-5 group-hover/btn:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </a>
                                    @endif
                                    
                                    {{-- @if($reserva->estado_reserva == 1)
                                        <!-- Confirmar -->
                                      <form action="{{ route('reservas.update', $reserva->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                        <button type="submit" 
                                                class="group/btn p-3 bg-green-100 hover:bg-green-200 dark:bg-green-900/30 dark:hover:bg-green-900/50 text-green-600 dark:text-green-400 rounded-xl transition-all duration-300 hover:scale-110" 
                                                title="Confirmar">
                                            <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>
                                      </form>
                                    @endif --}}
                                    
                                    @if($reserva->estado_reserva != 5 && $reserva->estado_reserva != 6)
                                        <!-- Cancelar -->
                                    <form action="{{ route('reservas.update', $reserva->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="cancelar" value="5"/>
                                        <button type="submit" 
                                                class="group/btn p-3 bg-red-100 hover:bg-red-200 dark:bg-red-900/30 dark:hover:bg-red-900/50 text-red-600 dark:text-red-400 rounded-xl transition-all duration-300 hover:scale-110" 
                                                title="Cancelar">
                                            <svg class="w-5 h-5 group-hover/btn:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                      </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Estado vacío mejorado -->
                    <div class="flex flex-col items-center justify-center py-16 px-6">
                        <div class="w-24 h-24 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-12 h-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-2">No tienes reservas</h3>
                        <p class="text-gray-600 dark:text-gray-400 text-center mb-6 max-w-md">
                            Aún no has realizado ninguna reserva. ¡Explora nuestras habitaciones disponibles y haz tu primera reserva!
                        </p>
                        <a href="{{ route('rooms.index') }}" 
                           class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl font-medium shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                            Crear mi primera reserva
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Paginación mejorada -->
            @if($reservas->hasPages())
                <div class="mt-8">
                    <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-200/50 dark:border-gray-700/50 p-4">
                        {{ $reservas->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
    @endsection
</x-app-layout>