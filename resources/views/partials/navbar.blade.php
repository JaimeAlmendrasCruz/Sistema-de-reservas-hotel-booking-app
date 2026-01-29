<nav class="fixed w-full z-50 bg-black/90 backdrop-blur-md shadow-lg top-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center">
                <i class="fas fa-hotel text-2xl text-blue-600 mr-2"></i>
                {{-- <span class="text-xl font-bold text-gray-800">{{ config('app.name', 'Hotel Reservas') }}</span>
                --}}
                <a href="{{ route('welcome') }}">
                    <span
                        class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-pink-600 to-yellow-400">{{ config('app.name', 'Hotel Reservas') }}</span>
                </a>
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
            <div class="flex space-x-4">
                <a href="{{route('login')}}" class="text-blue-600 hover:text-blue-800 font-medium">Iniciar Sesión</a>
                <a href="{{route('logout')}}"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">Registrarse</a>
            </div>
        </div>
    </div>
</nav>