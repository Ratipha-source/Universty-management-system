<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches) }" x-init="$watch('darkMode', val => { localStorage.setItem('theme', val ? 'dark' : 'light'); if(val) document.documentElement.classList.add('dark'); else document.documentElement.classList.remove('dark'); }); if(darkMode) document.documentElement.classList.add('dark');" :class="{'dark': darkMode}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800|poppins:400,500,600,700,800|manrope:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50/30 to-blue-50 dark:from-gray-950 dark:via-indigo-950/20 dark:to-gray-900">
        <!-- Background Decorative Elements -->
        <div class="fixed inset-0 pointer-events-none overflow-hidden -z-10">
            <div class="bg-orb-1"></div>
            <div class="bg-orb-2"></div>
            <!-- Grid Pattern Overlay -->
            <div class="absolute inset-0 bg-grid-pattern dark:bg-grid-pattern-dark opacity-50"></div>
        </div>

        <!-- Dark Mode Toggle (auth pages) -->
        <div class="fixed top-4 right-4 z-50">
            <button @click="darkMode = !darkMode" class="glass w-10 h-10 rounded-xl flex items-center justify-center hover:bg-white/90 dark:hover:bg-gray-800/90 transition-all duration-300 group">
                <i :class="darkMode ? 'fa-sun text-amber-400' : 'fa-moon text-indigo-500'" class="fas text-lg transition-all duration-300"></i>
            </button>
        </div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <!-- Logo Area -->
            <div class="mb-8 text-center fade-in">
                <a href="/" class="inline-flex items-center space-x-3 group">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-600 to-blue-500 flex items-center justify-center shadow-2xl shadow-indigo-500/30 group-hover:shadow-indigo-500/40 transition-all duration-300 group-hover:scale-105">
                        <i class="fas fa-university text-white text-2xl"></i>
                    </div>
                    <div class="text-left">
                        <h1 class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-blue-600 dark:from-indigo-400 dark:to-blue-300 bg-clip-text text-transparent font-poppins">
                            Huye University
                        </h1>
                        <p class="text-xs text-gray-500 dark:text-gray-400 font-manrope">Huye District, Rwanda</p>
                    </div>
                </a>
            </div>

            <!-- Auth Card -->
            <div class="w-full sm:max-w-md glass-strong rounded-2xl p-8 shadow-2xl shadow-indigo-500/10 fade-in" style="animation-delay: 0.1s">
                {{ $slot }}
            </div>

            <!-- Footer -->
            <p class="mt-8 text-center text-xs text-gray-400 dark:text-gray-500">
                &copy; {{ date('Y') }} Huye University. All rights reserved.
            </p>
        </div>
    </body>
</html>
