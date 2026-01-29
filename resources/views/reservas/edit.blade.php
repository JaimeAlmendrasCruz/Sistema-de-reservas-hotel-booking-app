{{-- {{dd($habitaciones)}} --}}
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Encabezado -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Editar Reserva Nro{{ $reserva->id }}</h1>
            {{-- <span class="px-3 py-1 rounded-full text-sm font-medium 
                @switch($reserva->estado_reserva)
                    @case(1) bg-yellow-100 text-yellow-800 @break
                    @case(2) bg-blue-100 text-blue-800 @break
                    @case(3) bg-green-100 text-green-800 @break
                    @case(4) bg-red-100 text-red-800 @break
                    @default bg-gray-100 text-gray-800
                @endswitch">
                @switch($reserva->estado_reserva)
                    @case(1) Pendiente @break
                    @case(2) Confirmada @break
                    @case(3) Completada @break
                    @case(4) Cancelada @break
                    @default Estado desconocido
                @endswitch
            </span> --}}
        </div>

        <!-- Tarjeta de edición -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <form action="{{ route('reservas.update', $reserva->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="p-6">
                    <!-- Información del cliente (solo lectura) -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Información del Cliente</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Nombre completo</p>
                                <p class="font-medium">{{ $reserva->user->name }} {{ $reserva->user->ap }} {{ $reserva->user->am }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Documento de identidad</p>
                                <p class="font-medium">{{ $reserva->user->ci }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Teléfono</p>
                                <p class="font-medium">{{ $reserva->user->telefono }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Correo electrónico</p>
                                <p class="font-medium">{{ $reserva->user->email }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Selección de habitación -->
                    <div class="mb-6">
                        <label for="habitacionId" class="block text-sm font-medium text-gray-700 mb-2">Habitación</label>
                        <select id="habitacionId" name="habitacionId" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                            @foreach($habitaciones as $habitacion)
                                <option value="{{ $habitacion->id }}" 
                                    {{ $reserva->habitacionId == $habitacion->id ? 'selected' : '' }}
                                    data-precio="{{ $habitacion->precio }}">
                                    Hab. Nro{{ $habitacion->codigo }} - {{ $habitacion->room_type->tipo_habitacion ?? 'Sin tipo' }} (${{ number_format($habitacion->precio, 2) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Fechas -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="fecha_entrada" class="block text-sm font-medium text-gray-700 mb-2">Fecha de entrada</label>
                            <input  type="date" id="fecha_entrada" name="fecha_entrada" 
                                   value="{{ $reserva->fecha_entrada != '0000-00-00' ? \Carbon\Carbon::parse($reserva->fecha_entrada)->format('Y-m-d') : '' }}"
                                   class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                   min="{{ now()->format('Y-m-d') }}">
                        </div>
                        <div>
                            <label for="fecha_salida" class="block text-sm font-medium text-gray-700 mb-2">Fecha de salida</label>
                            <input type="date" id="fecha_salida" name="fecha_salida" 
                                   value="{{ $reserva->fecha_salida != '0000-00-00' ? \Carbon\Carbon::parse($reserva->fecha_salida)->format('Y-m-d') : '' }}"
                                   class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                   min="{{ now()->addDay()->format('Y-m-d') }}">
                        </div>
                    </div>

                    <!-- Estado (solo para administradores) -->
                    @can('updateEstado', $reserva)
                    <div class="mb-6">
                        <label for="estado_reserva" class="block text-sm font-medium text-gray-700 mb-2">Estado de la reserva</label>
                        <select id="estado_reserva" name="estado_reserva" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                            <option value="1" {{ $reserva->estado_reserva == 1 ? 'selected' : '' }}>Pendiente</option>
                            <option value="2" {{ $reserva->estado_reserva == 2 ? 'selected' : '' }}>Confirmada</option>
                            <option value="3" {{ $reserva->estado_reserva == 3 ? 'selected' : '' }}>Completada</option>
                            <option value="4" {{ $reserva->estado_reserva == 4 ? 'selected' : '' }}>Cancelada</option>
                        </select>
                    </div>
                    @endcan

                    <!-- Resumen de pago -->
                    <div class="p-4 bg-blue-50 rounded-lg mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Resumen de Pago</h3>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-600">Precio por noche:</span>
                            <span id="precio-noche" class="font-medium">Bs.{{ number_format($reserva->room->precio, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-600">Noches:</span>
                            <span id="noches">0</span>
                        </div>
                        <div class="border-t border-gray-300 my-2"></div>
                        <div class="flex justify-between items-center">
                            <span class="font-semibold">Total estimado:</span>
                            <span id="total-estimado" class="text-xl font-bold text-blue-600">Bs.{{ number_format($reserva->monto_total, 2) }}</span>
                        </div>
                        <input type="hidden" id="monto_total" name="monto_total" value="{{ $reserva->monto_total }}">
                    </div>

                    <!-- Botones -->
                    <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                        <a href="{{ route('reservas.show', $reserva->id) }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                            Cancelar
                        </a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                            Guardar Cambios
                        </button>
                    </div>
                </div>
            </form>
        </div>
                <a href="{{ route('profile.index') }}" 
                   class="group px-6 py-3 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 hover:border-gray-400 dark:hover:border-gray-500 transition-all duration-300 flex items-center justify-center font-medium shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Volver 
                </a>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Elementos del DOM
    const habitacionSelect = document.getElementById('habitacionId');
    const fechaEntrada = document.getElementById('fecha_entrada');
    const fechaSalida = document.getElementById('fecha_salida');
    const precioNoche = document.getElementById('precio-noche');
    const nochesSpan = document.getElementById('noches');
    const totalEstimado = document.getElementById('total-estimado');
    const montoTotalInput = document.getElementById('monto_total');

    // Función para calcular días y total
    function calcularTotal() {
        if (!fechaEntrada.value || !fechaSalida.value) {
            nochesSpan.textContent = '0';
            totalEstimado.textContent = '$0.00';
            return;
        }

        const entrada = new Date(fechaEntrada.value);
        const salida = new Date(fechaSalida.value);
        
        // Calcular diferencia en días
        const diffTime = Math.abs(salida - entrada);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 
        
        // Obtener precio de la habitación seleccionada
        const selectedOption = habitacionSelect.options[habitacionSelect.selectedIndex];
        const precio = parseFloat(selectedOption.getAttribute('data-precio'));
        
        // Calcular total
        const total = precio * diffDays;
        
        // Actualizar UI
        nochesSpan.textContent = diffDays;
        precioNoche.textContent = '$' + precio.toFixed(2);
        totalEstimado.textContent = '$' + total.toFixed(2);
        montoTotalInput.value = total.toFixed(2);
    }

    // Event listeners
    habitacionSelect.addEventListener('change', calcularTotal);
    fechaEntrada.addEventListener('change', function() {
        if (fechaEntrada.value && !fechaSalida.value) {
            // Establecer fecha de salida por defecto (1 día después)
            const entrada = new Date(fechaEntrada.value);
            entrada.setDate(entrada.getDate() + 1);
            fechaSalida.value = entrada.toISOString().slice(0, 16);
        }
        calcularTotal();
    });
    fechaSalida.addEventListener('change', calcularTotal);

    // Calcular al cargar la página si hay fechas
    if (fechaEntrada.value && fechaSalida.value) {
        calcularTotal();
    }
});
</script>
@endsection