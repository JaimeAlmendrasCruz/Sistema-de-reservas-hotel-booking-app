@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <h1 class="text-3xl font-bold text-gray-800">Mis Reservas</h1>
        <a href="{{ route('reservas.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Nueva Reserva
        </a>
    </div>

    <!-- Reservations Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Habitación</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fechas</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Monto</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($reservas as $reserva)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <!-- ID -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#{{ $reserva->id }}</td>
                        
                        <!-- Habitación -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <img class="h-10 w-10 rounded-md object-cover" src="{{ asset($reserva->room->fotosURL) }}" alt="Habitación {{ $reserva->room->codigo }}">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">Hab. Nro.{{ $reserva->room->codigo }}</div>
                                    <div class="text-sm text-gray-500">{{ $reserva->room->capacidad }} persona(s)</div>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Fechas -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($reserva->fecha_entrada != '0000-00-00 00:00:00')
                                <div class="text-sm text-gray-900">
                                    <span class="font-semibold">Entrada:</span> {{ \Carbon\Carbon::parse($reserva->fecha_entrada)->format('d/m/Y') }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    <span class="font-semibold">Salida:</span> {{ \Carbon\Carbon::parse($reserva->fecha_salida)->format('d/m/Y') }}
                                </div>
                            @else
                                <span class="text-sm text-gray-400">Fechas no definidas</span>
                            @endif
                        </td>
                        
                        <!-- Monto -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            Bs.{{ number_format($reserva->monto_total, 2) }}
                        </td>
                        
                        <!-- Estado -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            @switch($reserva->estado_reserva)
                                @case(1)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                                    @break
                                @case(2)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Confirmada</span>
                                    @break
                                @case(3)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completada</span>
                                    @break
                                @case(4)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Cancelada</span>
                                    @break
                                @default
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Desconocido</span>
                            @endswitch
                        </td>
                        
                        <!-- Acciones -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('reservas.show', $reserva->id) }}" class="text-blue-600 hover:text-blue-900" title="Ver detalles">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                                
                                @if($reserva->estado_reserva != 4)
                                <a href="{{ route('reservas.edit', $reserva->id) }}" class="text-indigo-600 hover:text-indigo-900" title="Editar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                    </svg>
                                </a>
                                @endif
                                
                                {{-- @if($reserva->estado_reserva == 1)
                                <form action="{{ route('reservas.confirmar', $reserva->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH') --}}
                                    <button type="submit" class="text-green-600 hover:text-green-900" title="Confirmar">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                {{-- </form>
                                @endif --}}
                                
                                {{-- @if($reserva->estado_reserva != 4)
                                <form action="{{ route('reservas.cancelar', $reserva->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH') --}}
                                    <button type="submit" class="text-red-600 hover:text-red-900" title="Cancelar">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                {{-- </form>
                                @endif --}}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                            No tienes reservas registradas
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Paginación -->
    @if($reservas->hasPages())
    <div class="mt-6">
        {{ $reservas->links() }}
    </div>
    @endif 
</div>
@endsection