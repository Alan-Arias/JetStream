<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-gray-50 dark:bg-gray-900">

        <nav class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <!-- Logo -->
            <a href="{{ url('/') }}"
                class="flex items-center gap-2 font-bold text-xl text-blue-600 dark:text-blue-400">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 2l9 4-9 4-9-4 9-4zm0 14l9-4-9-4-9 4 9 4zm0 0v6"/>
                </svg>
                {{ config('app.name', 'Aplicación') }}
            </a>

            <!-- Desktop links -->
            <div class="hidden md:flex items-center space-x-6">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="text-gray-700 dark:text-gray-300 hover:text-blue-600 font-semibold">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-gray-700 dark:text-gray-300 hover:text-blue-600 font-semibold">
                            Iniciar Sesión
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="px-4 py-2 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 shadow-md">
                                Registrarse
                            </a>
                        @endif
                    @endauth
                @endif
            </div>

            <!-- Mobile button -->
            <button id="openMenu"
                    class="md:hidden text-gray-700 dark:text-gray-300 focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>
</nav>

<!-- Off-canvas Mobile Menu -->
<div id="mobileMenu"
     class="fixed inset-0 bg-black bg-opacity-50 hidden z-40">

    <div class="w-64 h-full bg-white dark:bg-gray-900 shadow-xl p-6 transform -translate-x-full transition-all duration-300"
         id="menuPanel">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-bold text-gray-800 dark:text-gray-200">Menú</h2>
            <button id="closeMenu" class="text-gray-600 dark:text-gray-300">
                ✕
            </button>
        </div>

        <nav class="space-y-3">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="block text-gray-700 dark:text-gray-300 font-medium hover:text-blue-600">Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                       class="block text-gray-700 dark:text-gray-300 font-medium hover:text-blue-600">
                        Iniciar Sesión
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="block px-4 py-2 mt-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-md">
                            Registrarse
                        </a>
                    @endif
                @endauth
            @endif
        </nav>
    </div>
</div>

<script>
    const openBtn = document.getElementById('openMenu');
    const closeBtn = document.getElementById('closeMenu');
    const menu = document.getElementById('mobileMenu');
    const panel = document.getElementById('menuPanel');

    openBtn.onclick = () => {
        menu.classList.remove('hidden');
        setTimeout(() => panel.classList.remove('-translate-x-full'), 10);
    };

    closeBtn.onclick = () => {
        panel.classList.add('-translate-x-full');
        setTimeout(() => menu.classList.add('hidden'), 300);
    };

    menu.onclick = e => {
        if (e.target === menu) closeBtn.onclick();
    };
</script>
        <header class="py-20 lg:py-32">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold tracking-tight text-gray-900 dark:text-white mb-6">
                    <span class="block">Gestión de Personas</span>
                    <span class="block text-blue-600 dark:text-blue-400 mt-2">Construida con Laravel y Livewire</span>
                </h1>

                <p class="mt-4 max-w-3xl mx-auto text-xl text-gray-600 dark:text-gray-400">
                    La plataforma ideal para administrar registros de personas con una interfaz moderna, rápida y segura.
                </p>

                <div class="mt-10 flex flex-col sm:flex-row justify-center items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-8 py-3 text-lg font-medium text-white bg-green-500 border border-transparent rounded-lg hover:bg-green-600 shadow-xl transition duration-300">
                            Ir al Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="px-8 py-3 text-lg font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 shadow-xl transition duration-300 transform hover:scale-105">
                            Comenzar Ahora →
                        </a>
                        <a href="#team" class="px-8 py-3 text-lg font-medium text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-50 hover:text-blue-700 shadow-md transition duration-300">
                            Conocer al Equipo
                        </a>
                    @endauth
                </div>
            </div>
        </header>
        <section id="team" class="py-16 bg-white dark:bg-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white text-center mb-12">
                    Desarrollado por el Equipo
                </h2>
                <div class="max-w-md mx-auto p-6 bg-gray-100 dark:bg-gray-700 rounded-lg shadow-xl">
                    <ul class="space-y-4">
                        <li class="flex items-center text-gray-900 dark:text-white text-lg">
                            <span class="font-medium mr-3 text-blue-600 dark:text-blue-400">👤</span>
                            **Jorge Alberto Bustamante Galarza**
                        </li>
                        <li class="flex items-center text-gray-900 dark:text-white text-lg">
                            <span class="font-medium mr-3 text-blue-600 dark:text-blue-400">👤</span>
                            **Sheyla Yerlin Perez Terrazas**
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <footer class="py-6 bg-gray-800 dark:bg-gray-900 text-center text-gray-400">
            © {{ date('Y') }} {{ config('app.name', 'Aplicación') }}. Desarrollado con Laravel y Jetstream.
        </footer>
        </body>
</html>
