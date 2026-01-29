<footer class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center mb-4">
                    <i class="fas fa-hotel text-2xl text-blue-500 dark:text-blue-400 mr-2"></i>
                    <span class="text-xl font-bold text-gray-900 dark:text-white">{{ config('app.name', 'Hotel Reservas') }}</span>
                </div>
                <p class="text-gray-600 dark:text-gray-300">Tu destino de lujo y confort. Creando experiencias memorables desde 1985.</p>
            </div>
            
            <div>
                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Enlaces Rápidos</h4>
                <ul class="space-y-2 text-gray-600 dark:text-gray-300">
                    <li><a href="#" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Reservas</a></li>
                    <li><a href="#" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Habitaciones</a></li>
                    <li><a href="#" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Servicios</a></li>
                    <li><a href="#" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Ofertas</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Contacto</h4>
                <ul class="space-y-2 text-gray-600 dark:text-gray-300">
                    <li class="flex items-start">
                        <i class="fas fa-phone mt-1 mr-2 text-blue-500 dark:text-blue-400 flex-shrink-0"></i>
                        <span>+591 73660431 - +591 63457391</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-envelope mt-1 mr-2 text-blue-500 dark:text-blue-400 flex-shrink-0"></i>
                        <span>info@hotel.com</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-map-marker-alt mt-1 mr-2 text-blue-500 dark:text-blue-400 flex-shrink-0"></i>
                        <span>Valllegrande - Santa Cruz - Bolivia</span>
                    </li>
                </ul>
            </div>
            
            <div>
                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Síguenos</h4>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 bg-blue-500 hover:bg-blue-600 dark:bg-blue-700 dark:hover:bg-blue-800 text-white rounded-full flex items-center justify-center transition-colors">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-sky-400 hover:bg-sky-500 dark:bg-sky-500 dark:hover:bg-sky-600 text-white rounded-full flex items-center justify-center transition-colors">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-pink-500 hover:bg-pink-600 dark:bg-pink-600 dark:hover:bg-pink-700 text-white rounded-full flex items-center justify-center transition-colors">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="border-t border-gray-200 dark:border-gray-700 mt-8 pt-8 text-center text-gray-600 dark:text-gray-300">
            <p>&copy; 2025 {{ config('app.name', 'Hotel Reservas') }}. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>