<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Hotel Reservas') }} - Bienvenido</title>

    {{--
    <script src="https://cdn.tailwindcss.com"></script> --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .hero-bg {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.4)),
                url({{ asset('images/room.jpg') }});
            /* background: linear-gradient(135deg, rgba(0,0,0,0.6), rgba(0,0,0,0.4)), 
                        url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .room-card {
            transition: all 0.3s ease;
        }

        .room-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 bg-black/90 backdrop-blur-md shadow-lg" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <i class="fas fa-hotel text-2xl text-blue-600 mr-2"></i>
                    {{-- <span class="text-xl font-bold text-gray-800">{{ config('app.name', 'Hotel Reservas') }}</span>
                    --}}
                    <span
                        class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-pink-600 to-yellow-400">{{ config('app.name', 'Hotel Reservas') }}</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('welcome') }}" id="nav-links"
                        class="text-orange-600 hover:text-pink-600 transition-colors">Inicio</a>
                    <a href="{{ route('rooms.index') }}" id="nav-links"
                        class="text-orange-600 hover:text-pink-600 transition-colors">Habitaciones</a>
                    <a href="#servicios" id="nav-links"
                        class="text-orange-600 hover:text-pink-600 transition-colors">Servicios</a>
                    <a href="#contacto" id="nav-links"
                        class="text-orange-600 hover:text-pink-600 transition-colors">Contacto</a>
                </div>
                @guest
                    <div class="hidden md:flex space-x-4">
                        <a href="{{route('login')}}" class="text-blue-600 hover:text-blue-800 px-4 py-2 font-medium">Iniciar
                            Sesión</a>
                        <a href="{{route('register')}}"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">Registrarse</a>
                    </div>
                @endguest
                @auth
                    <div class="flex space-x-4">
                        @if(auth()->user()->isAdmin())
                            <div class="hidden sm:flex sm:items-center sm:ml-6">

                                <a href="{{ url('/admin') }}"
                                    class="hidden sm:flex sm:items-center sm:ml-6 items-center bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors">Panel
                                    Admin</a>
                                {{-- <a href="{{route('filament.admin.pages.dashboard')}}"
                                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">Registrarse</a>
                                --}}
                            </div>

                        @endif
                        <div class="hidden sm:flex sm:items-center sm:ml-6">
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button
                                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                                        <div>{{ Auth::user()->name }}</div>

                                        <div class="ml-1">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    @if(!auth()->user()->isAdmin())
                                        <x-dropdown-link :href="route('profile.index')">
                                            {{ __('Perfil') }}
                                        </x-dropdown-link>
                                    @endif

                                    <!-- Authentication -->
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf

                                        <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                            {{ __('Cerrar sesión') }}
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    </div>
                @endauth

                <!-- Hamburger -->
                <div class="-mr-2 flex items-center sm:hidden">
                    <button @click="open = ! open" id="hamburguer"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

            </div>
        </div>

        <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="route('welcome')" :active="request()->routeIs('welcome')">
                    {{ __('inicio') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('rooms.index')" :active="request()->routeIs('rooms.index')">
                    {{ __('habitaciones') }}
                </x-responsive-nav-link>
            </div>

            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
                @guest
                    <div class="flex flex-col gap-2 px-4 py-2">
                        <a href="{{ route('login') }}"
                            class="w-full text-center text-white hover:text-gray-400 px-4 py-2 font-medium block">Iniciar
                            Sesión</a>
                        <a href="{{ route('register') }}"
                            class="w-full text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors block">Registrarse</a>
                    </div>
                @endguest
                @auth
                    <div class="px-4">
                        @if(auth()->user()->isAdmin())
                            <div class="flex flex-col gap-2 px-4 py-2">
                                <a href="#"
                                    class="w-full bg-purple-600 text-white px-4 py-2 my-2 rounded-lg hover:bg-purple-700 transition-colors text-center">Panel
                                    Admin</a>
                                {{-- <a href="{{route('filament.admin.pages.dashboard')}}"
                                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">Registrarse</a>
                                --}}
                            </div>
                        @endif

                        <div class="px-4">
                            <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}
                            </div>
                            <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                        </div>

                        <div class="mt-3 space-y-1">
                            @if(!auth()->user()->isAdmin())
                                <x-dropdown-link :href="route('profile.index')">
                                    {{ __('Perfil') }}
                                </x-dropdown-link>
                            @endif

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-responsive-nav-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                                                                                        this.closest('form').submit();">
                                    {{ __('Cerrar sesión') }}
                                </x-responsive-nav-link>
                            </form>
                        </div>
                        {{-- @endif --}}
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="inicio" class="hero-bg min-h-screen flex items-center justify-center relative  pt-16">
        <div class="text-center text-white px-4 max-w-4xl mx-auto">
            <div class="animate-float mt-10 pt-4">
                <h1 class=" mt-8 text-5xl md:text-7xl font-bold mb-6 leading-tight">
                    Bienvenido a tu
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-600">
                        Hotel de Ensueño
                    </span>
                </h1>
            </div>
            <p class="text-xl md:text-xl mb-8 text-gray-300 leading-relaxed">
                Experimenta el lujo y la comodidad en cada momento de tu estadía.
                Reserva ahora y crea recuerdos inolvidables.
            </p>

            <!-- Formulario de Búsqueda Rápida -->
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
            <div class="glass-effect rounded-2xl p-8 max-w-4xl mx-auto mb-8">
                <form method="POST" action="{{route('room.show')}}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @csrf
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-white">Check-in</label>
                        <input type="date" name="checkin" value="{{ now()->format('Y-m-d') }}"
                            min="{{ now()->format('Y-m-d') }}"
                            class="w-full p-3 rounded-lg bg-white text-gray-800 focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-white">Check-out</label>
                        <input type="date" name="checkout" value="{{ now()->addDay()->format('Y-m-d') }}"
                            min="{{ now()->addDay()->format('Y-m-d') }}"
                            class="w-full p-3 rounded-lg bg-white text-gray-800 focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-white">Habitación</label>
                        <select name="room_type"
                            class="w-full p-3 rounded-lg bg-white text-gray-800 focus:ring-2 focus:ring-blue-500">
                            <option value="individual" {{ old('room_type') == 'Individual' ? 'selected' : '' }}>Individual
                            </option>
                            <option value="doble" {{ old('room_type') == 'Doble' ? 'selected' : '' }}>Doble</option>
                            <option value="matrimonial" {{ old('room_type') == 'Matrimonial' ? 'selected' : '' }}>
                                Matrimonial</option>
                            <option value="suite" {{ old('room_type') == 'Suite' ? 'selected' : '' }}>Suite</option>
                        </select>
                    </div>
                    {{-- <div class="space-y-2">
                        <label class="text-sm font-medium text-white">Huéspedes</label>
                        <select name="guests"
                            class="w-full p-3 rounded-lg bg-white text-gray-800 focus:ring-2 focus:ring-blue-500">
                            <option value="Individual">1 Huésped</option>
                            <option value="Doble">2 Huéspedes</option>
                            <option value="suite">3 Huéspedes</option>
                            <option value="matrimonial">4 Huéspedes</option>
                        </select>
                    </div> --}}
                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white p-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all transform hover:scale-105">
                            <i class="fas fa-search mr-2"></i>
                            Buscar
                        </button>
                    </div>
                </form>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-6">
                <a href="{{ route('rooms.index') }}"
                    class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-full font-semibold text-lg hover:from-blue-700 hover:to-purple-700 transition-all transform hover:scale-105 inline-flex items-center">
                    <i class="fas fa-bed mr-2"></i>
                    Ver Habitaciones
                </a>
                <a href="#servicios"
                    class="glass-effect text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-white/20 transition-all inline-flex items-center">
                    <i class="fas fa-concierge-bell mr-2"></i>
                    Nuestros Servicios
                </a>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <i class="fas fa-chevron-down text-white text-2xl"></i>
        </div>
    </section>

    <!-- Habitaciones Destacadas -->
    <section id="habitaciones" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    Habitaciones <span class="text-blue-600">Destacadas</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Descubre nuestras elegantes habitaciones diseñadas para brindarte el máximo confort y relajación
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Suite Presidencial -->
                <div class="room-card bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                            alt="Suite Presidencial" class="w-full h-64 object-cover">
                        <div
                            class="absolute top-4 right-4 bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            <i class="fas fa-crown mr-1"></i>Premium
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Suite</h3>
                        <p class="text-gray-600 mb-4">Lujo absoluto con vista panorámica, jacuzzi privado y servicio
                            personalizado las 24 horas.</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-gray-500">
                                <i class="fas fa-users mr-2"></i>
                                <span>2-4 huéspedes</span>
                            </div>
                            <div class="text-right">
                                <span class="text-3xl font-bold text-blue-600">Bs.220</span>
                                <span class="text-gray-500">/noche</span>
                            </div>
                        </div>
                        <form method="POST" action="{{route('room.show')}}">
                            @csrf
                            <input type="hidden" name="room_type" value="suite">
                            <button
                                class="w-full mt-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all">
                                Ver habitaciones similares
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Habitación Deluxe -->
                <div class="room-card bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1578683010236-d716f9a3f461?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                            alt="Habitación Deluxe" class="w-full h-64 object-cover">
                        <div
                            class="absolute top-4 right-4 bg-gradient-to-r from-green-400 to-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            <i class="fas fa-star mr-1"></i>Popular
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Individual</h3>
                        <p class="text-gray-600 mb-4">Comoda habitación con bañp privado, aire acondicionado todas las
                            comodidades modernas.</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-gray-500">
                                <i class="fas fa-users mr-2"></i>
                                <span>2 huéspedes</span>
                            </div>
                            <div class="text-right">
                                <span class="text-3xl font-bold text-blue-600">Bs.100</span>
                                <span class="text-gray-500">/noche</span>
                            </div>
                        </div>
                        <form method="POST" action="{{route('room.show')}}">
                            @csrf
                            <input type="hidden" name="room_type" value="individual">
                            <button
                                class="w-full mt-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all">
                                Ver habitaciones similares
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Habitación Estándar -->
                <div class="room-card bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                            alt="Habitación Estándar" class="w-full h-64 object-cover">
                        <div
                            class="absolute top-4 right-4 bg-gradient-to-r from-purple-400 to-pink-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            <i class="fas fa-heart mr-1"></i>Familiar
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Habitación Familiar</h3>
                        <p class="text-gray-600 mb-4">Cómoda y acogedora, perfecta para una estadía relajante con todas
                            las amenidades básicas.</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-gray-500">
                                <i class="fas fa-users mr-2"></i>
                                <span>1-2 huéspedes</span>
                            </div>
                            <div class="text-right">
                                <span class="text-3xl font-bold text-blue-600">Bs.120</span>
                                <span class="text-gray-500">/noche</span>
                            </div>
                        </div>
                        <form method="POST" action="{{route('room.show')}}">
                            @csrf
                            <input type="hidden" name="room_type" value="matrimonial">
                            <button
                                class="w-full mt-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all">
                                Ver habitaciones similares
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Servicios -->
    <section id="servicios" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    Servicios <span class="text-blue-600">Extras</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Disfruta de una experiencia completa con nuestros servicios premium
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
                    <div
                        class="w-16 h-16 bg-gradient-to-r from-green-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-utensils text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Desayuno</h3>
                    <p class="text-gray-600">Gastronomía gourmet con chefs profesionales</p>
                </div>

                <div class="text-center bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
                    <div
                        class="w-16 h-16 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-car text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Estacionamiento</h3>
                    <p class="text-gray-600">Servicio de estacionamiento en el hotel</p>
                </div>

                <div class="text-center bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
                    <div
                        class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-dumbbell text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Gimnasio</h3>
                    <p class="font-bold text-gray-500">¡Disponible muy pronto!</p>
                </div>

                <div class="text-center bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
                    <div
                        class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-swimming-pool text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Piscina</h3>
                    <p class="font-bold text-gray-500">¡Disponible muy pronto!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12" id="contacto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-hotel text-2xl text-blue-600 mr-2"></i>
                        <span class="text-xl font-bold">{{ config('app.name', 'Hotel Reservas') }}</span>
                    </div>
                    <p class="text-gray-400">Tu destino de lujo y confort. Creando experiencias memorables desde 1985.
                    </p>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Enlaces Rápidos</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Reservas</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Habitaciones</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Servicios</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Ofertas</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Contacto</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-phone mr-2"></i>+591 73660431 - +591 63457391</li>
                        <li><i class="fas fa-envelope mr-2"></i>info@hotel.com</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i>Valllegrande - Santa Cruz - Bolivia</li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Síguenos</h4>
                    <div class="flex space-x-4">
                        <a href="#"
                            class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-700 transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center hover:bg-blue-500 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-pink-600 rounded-full flex items-center justify-center hover:bg-pink-700 transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 {{ config('app.name', 'Hotel Reservas') }}. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Smooth scrolling para los enlaces de navegación
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Navbar transparente al hacer scroll
        window.addEventListener('scroll', function () {
            const nav = document.querySelector('nav'),
                navLinks = document.getElementById("nav-links");
            if (window.scrollY > 100) {
                nav.classList.add('bg-white');
                nav.classList.remove('bg-black/60');
            } else {
                nav.classList.remove('bg-white');
                nav.classList.add('bg-black/60');
            }
        });
    </script>
</body>

</html>
