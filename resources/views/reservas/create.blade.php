@extends('layouts.app')

@section('title', 'Crear Reserva')

@section('content')
    {{-- Asegúrate de que tu <body> en layouts.app tiene clases como 'bg-gray-100 dark:bg-gray-900' para que el fondo de la página cambie --}}
    <section class="pt-20 bg-gray-50 dark:bg-gray-900 min-h-screen"> 
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-8">Crear Reserva</h1>

            @if ($errors->any())
                {{-- Se corrigió el color del texto a 'text-white' para el modo claro y oscuro --}}
                <div class="bg-red-500 border border-red-500 text-white px-4 py-3 rounded relative mb-4" role="alert"> 
                    <strong class="font-bold">¡Ups! Algo salió mal.</strong>
                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Añadidas clases para fondo y texto en el bloque principal --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-gray-900 dark:text-gray-200">
                {{-- Ajustado el color del título en el modo oscuro --}}
                <h2 class="text-xl font-semibold mb-4 text-gray-900 dark:text-white">Datos de la Habitación</h2> 
                <p>Tipo: <span class="font-medium">{{ $habitacion->room_type->tipo_habitacion }}</span></p>
                <p>Precio por noche: <span class="font-medium">Bs. {{ number_format($habitacion->precio, 2) }}</span></p>
                <p>Capacidad: <span class="font-medium">{{ $habitacion->capacidad }}</span> personas</p>

                {{-- Ajustado el color del título en el modo oscuro --}}
                <h2 class="text-xl font-semibold mt-6 mb-4 text-gray-900 dark:text-white">Datos del Cliente</h2> 
                <p>Nombre: <span class="font-medium">{{ $usuario->name }}</span></p>
                <p>Email: <span class="font-medium">{{ $usuario->email }}</span></p>

                <form action="{{ route('reservas.store') }}" method="POST" class="mt-8">
                    @csrf
                    <input type="hidden" name="habitacionId" value="{{ $habitacion->id }}">
                    <input type="hidden" name="usuarioId" value="{{ $usuario->id }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="fecha_inicio" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Fecha de entrada
                            </label>
                            <input type="date" id="fecha_inicio" name="fecha_entrada" required min="{{ now()->format('Y-m-d') }}"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        </div>
                        <div>
                            <label for="fecha_fin" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Fecha de salida
                            </label>
                            <input type="date" id="fecha_fin" name="fecha_salida" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        </div>
                    </div>

                    {{-- Añadidas clases para fondo y texto en el resumen de pago --}}
                    <div class="p-4 bg-blue-50 dark:bg-gray-700 rounded-lg mb-6 mt-5 text-gray-900 dark:text-gray-200"> 
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-3">Resumen de Pago</h3>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-600 dark:text-gray-300">Precio por noche:</span>
                            {{-- Asegurado el color del precio en modo oscuro --}}
                            <span id="precio-noche" class="font-medium text-gray-800 dark:text-white">Bs.{{ number_format($habitacion->precio, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-600 dark:text-gray-300">Noches:</span>
                            {{-- Asegurado el color de las noches en modo oscuro --}}
                            <span id="noches" class="font-medium text-gray-800 dark:text-white">0</span>
                        </div>
                        <div class="border-t border-gray-300 dark:border-gray-600 my-2"></div>
                        <div class="flex justify-between items-center">
                            {{-- Asegurado el color del texto "Total estimado" en modo oscuro --}}
                            <span class="font-semibold text-gray-800 dark:text-white">Total estimado:</span>
                            <span id="total-estimado" class="text-xl font-bold text-blue-600 dark:text-blue-400">
                                Bs.0.00
                            </span>
                        </div>
                        <input type="hidden" id="monto_total" name="monto_total" value="0">
                    </div>

                    {{-- Añadidas clases para el botón en modo oscuro --}}
                    <button type="submit"
                        class="mt-6 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition-all dark:bg-blue-500 dark:hover:bg-blue-600"> 
                        Confirmar Reserva
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fechaInicio = document.getElementById('fecha_inicio');
            const fechaFin = document.getElementById('fecha_fin');
            const precioNoche = document.getElementById('precio-noche');
            const nochesSpan = document.getElementById('noches');
            const totalEstimado = document.getElementById('total-estimado');
            const montoTotalInput = document.getElementById('monto_total');

            const precioHabitacion = parseFloat("{{ $habitacion->precio }}");

            function calcularTotal() {
                if (!fechaInicio.value || !fechaFin.value) {
                    nochesSpan.textContent = '0';
                    totalEstimado.textContent = 'Bs.0.00';
                    montoTotalInput.value = '0';
                    return;
                }

                const entrada = new Date(fechaInicio.value);
                const salida = new Date(fechaFin.value);

                if (salida <= entrada) {
                    alert('La fecha de salida debe ser posterior a la fecha de entrada');
                    fechaFin.value = '';
                    nochesSpan.textContent = '0';
                    totalEstimado.textContent = 'Bs.0.00';
                    montoTotalInput.value = '0';
                    return;
                }

                const diffTime = Math.abs(salida - entrada);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                const total = precioHabitacion * diffDays;

                nochesSpan.textContent = diffDays;
                totalEstimado.textContent = 'Bs.' + total.toFixed(2);
                montoTotalInput.value = total.toFixed(2);
            }

            fechaInicio.addEventListener('change', function () {
                if (fechaInicio.value && !fechaFin.value) {
                    const entrada = new Date(fechaInicio.value);
                    entrada.setDate(entrada.getDate() + 1);
                    const nextDay = entrada.toISOString().split('T')[0];
                    fechaFin.value = nextDay;
                    fechaFin.min = nextDay;
                }
                calcularTotal();
            });

            fechaFin.addEventListener('change', calcularTotal);

            if (fechaInicio.value && fechaFin.value) {
                calcularTotal();
            }
        });
    </script>
@endsection