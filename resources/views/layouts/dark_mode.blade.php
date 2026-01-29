                <div class="flex items-center justify-end p-4     sm:flex sm:items-center sm:ml-6" x-data="{
                        darkMode: localStorage.getItem('theme') === 'dark' || 
                                (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
                        init() {
                            // Set initial theme
                            this.setTheme(this.darkMode);
                            
                            // Watch for changes
                            this.$watch('darkMode', value => this.setTheme(value));
                            
                            // Listen for system theme changes
                            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
                                if (!localStorage.getItem('theme')) {
                                    this.darkMode = e.matches;
                                    this.setTheme(e.matches);
                                }
                            });
                        },
                        setTheme(isDark) {
                            if (isDark) {
                                document.documentElement.classList.add('dark');
                                localStorage.setItem('theme', 'dark');
                            } else {
                                document.documentElement.classList.remove('dark');
                                localStorage.setItem('theme', 'light');
                            }
                        }
                    }">
                    <button @click="darkMode = !darkMode" aria-label="Toggle dark mode"
                        class="p-2 rounded-full focus:outline-none transition"
                        :class="{'bg-gray-200 text-gray-800': !darkMode, 'bg-gray-700 text-gray-200': darkMode}"
                        title="Cambiar modo claro/oscuro">
                        <svg x-show="darkMode" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3v1m0 16v1m8.66-13.66l-.71.71M4.05 19.07l-.71.71M21 12h-1M4 12H3m16.66 5.66l-.71-.71M4.05 4.93l-.71-.71M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <svg x-show="!darkMode" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                        </svg>
                    </button>
                </div>


                        <!-- Dark Mode Toggle compatible con Breeze -->
        {{-- <div x-data="{ darkMode: localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches) }"
             x-init="
                $watch('darkMode', value => {
                    localStorage.theme = value ? 'dark' : 'light';
                    if (value) {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                });
                if (darkMode) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
             "
             class="flex items-center justify-end p-4    hidden sm:flex sm:items-center sm:ml-6"
        >
            <button @click="darkMode = !darkMode" type="button" class="p-2 rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 dark:focus:ring-gray-400">
                <svg x-show="!darkMode" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
                <svg x-show="darkMode" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </button>
        </div>  --}}