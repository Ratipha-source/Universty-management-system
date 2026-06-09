<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches) }" x-init="$watch('darkMode', val => { localStorage.setItem('theme', val ? 'dark' : 'light'); if(val) document.documentElement.classList.add('dark'); else document.documentElement.classList.remove('dark'); }); if(darkMode) document.documentElement.classList.add('dark');" :class="{'dark': darkMode}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Huye University')) - University Portal</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800|poppins:400,500,600,700,800|manrope:400,500,600,700" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 dark:from-gray-900 dark:via-gray-900 dark:to-indigo-950 min-h-screen transition-colors duration-200">
    
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 backdrop-blur-xl bg-white/70 dark:bg-gray-900/70 border-b border-white/20 dark:border-gray-700/30 shadow-lg shadow-indigo-500/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-blue-500 flex items-center justify-center shadow-lg shadow-indigo-500/30 group-hover:shadow-xl group-hover:shadow-indigo-500/40 transition-all duration-300 group-hover:scale-105">
                            <i class="fas fa-university text-white text-lg"></i>
                        </div>
                        <div class="hidden sm:block">
                            <span class="text-xl font-bold bg-gradient-to-r from-indigo-600 to-blue-600 dark:from-indigo-400 dark:to-blue-300 bg-clip-text text-transparent font-poppins">
                                Huye University
                            </span>
                            <span class="text-xs text-gray-500 dark:text-gray-400 block leading-tight font-manrope">Huye District</span>
                        </div>
                    </a>
                </div>

                <!-- Nav Links -->
                <div class="hidden md:flex items-center space-x-1">
                    @auth
                        @if(auth()->user()->isSuperAdmin())
                            <x-nav-link href="{{ route('admin.users') }}" :active="request()->routeIs('admin.users*')">
                                <i class="fas fa-users mr-1.5"></i> Users
                            </x-nav-link>
                            <x-nav-link href="{{ route('admin.departments') }}" :active="request()->routeIs('admin.departments*')">
                                <i class="fas fa-building mr-1.5"></i> Departments
                            </x-nav-link>
                            <x-nav-link href="{{ route('admin.programs') }}" :active="request()->routeIs('admin.programs*')">
                                <i class="fas fa-graduation-cap mr-1.5"></i> Programs
                            </x-nav-link>
                            <x-nav-link href="{{ route('admin.courses') }}" :active="request()->routeIs('admin.courses*')">
                                <i class="fas fa-book mr-1.5"></i> Courses
                            </x-nav-link>
                        @endif

                        @if(auth()->user()->isRegistrar() || auth()->user()->isSuperAdmin())
                            <x-nav-link href="{{ route('registrar.students') }}" :active="request()->routeIs('registrar.students*')">
                                <i class="fas fa-user-graduate mr-1.5"></i> Students
                            </x-nav-link>
                            <x-nav-link href="{{ route('registrar.enrollments') }}" :active="request()->routeIs('registrar.enrollments*')">
                                <i class="fas fa-clipboard-list mr-1.5"></i> Enrollments
                            </x-nav-link>
                        @endif

                        @if(auth()->user()->isLecturer())
                            <x-nav-link href="{{ route('lecturer.courses') }}" :active="request()->routeIs('lecturer.courses*')">
                                <i class="fas fa-chalkboard-teacher mr-1.5"></i> My Courses
                            </x-nav-link>
                            <x-nav-link href="{{ route('lecturer.marks') }}" :active="request()->routeIs('lecturer.marks*')">
                                <i class="fas fa-chart-line mr-1.5"></i> Marks
                            </x-nav-link>
                        @endif

                        @if(auth()->user()->isStudent())
                            <x-nav-link href="{{ route('student.available-courses') }}" :active="request()->routeIs('student.available-courses')">
                                <i class="fas fa-plus-circle mr-1.5"></i> Enroll
                            </x-nav-link>
                            <x-nav-link href="{{ route('student.my-courses') }}" :active="request()->routeIs('student.my-courses')">
                                <i class="fas fa-book-open mr-1.5"></i> My Courses
                            </x-nav-link>
                            <x-nav-link href="{{ route('student.results') }}" :active="request()->routeIs('student.results')">
                                <i class="fas fa-chart-bar mr-1.5"></i> Results
                            </x-nav-link>
                        @endif

                        <!-- Reports -->
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isRegistrar())
                            <x-nav-link href="{{ route('reports.index') }}" :active="request()->routeIs('reports.*')">
                                <i class="fas fa-file-alt mr-1.5"></i> Reports
                            </x-nav-link>
                        @endif
                    @endauth
                </div>

                <!-- Right Side -->
                <div class="flex items-center space-x-3">
                    <!-- Dark Mode Toggle -->
                    <button @click="darkMode = !darkMode" class="relative w-10 h-10 rounded-xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center hover:bg-gray-200 dark:hover:bg-gray-700 transition-all duration-300 group">
                        <i :class="darkMode ? 'fa-sun text-amber-400' : 'fa-moon text-indigo-500'" class="fas text-lg transition-all duration-300"></i>
                    </button>

                    <!-- Notifications -->
                    @auth
                    <a href="{{ route('notifications.index') }}" class="relative w-10 h-10 rounded-xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center hover:bg-gray-200 dark:hover:bg-gray-700 transition-all duration-300 group">
                        <i class="fas fa-bell text-gray-600 dark:text-gray-300 group-hover:text-indigo-500 transition-colors"></i>
                        @php
                            $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
                        @endphp
                        @if($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 bg-gradient-to-br from-red-500 to-pink-500 rounded-full text-white text-xs flex items-center justify-center font-bold shadow-lg shadow-red-500/30 animate-pulse">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </a>
                    @endauth

                    <!-- User Menu -->
                    @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2 px-3 py-2 rounded-xl bg-gradient-to-r from-indigo-50 to-blue-50 dark:from-gray-800 dark:to-gray-800 hover:from-indigo-100 hover:to-blue-100 dark:hover:from-gray-700 dark:hover:to-gray-700 transition-all duration-300 border border-indigo-100 dark:border-gray-700 group">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center text-white text-sm font-bold shadow-md">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <span class="hidden sm:block text-sm font-medium text-gray-700 dark:text-gray-200">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs text-gray-400 transition-transform duration-200" :class="{'rotate-180': open}"></i>
                        </button>
                        
                        <div x-show="open" @click.outside="open = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="absolute right-0 mt-2 w-64 backdrop-blur-xl bg-white/90 dark:bg-gray-800/90 rounded-2xl shadow-2xl border border-white/20 dark:border-gray-700/30 overflow-hidden" style="display: none;">
                            <div class="p-4 border-b border-gray-100 dark:border-gray-700">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ auth()->user()->email }}</p>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-1.5 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 capitalize">
                                    <i class="fas fa-circle text-[8px] mr-1.5 text-indigo-500"></i>
                                    {{ str_replace('_', ' ', auth()->user()->role) }}
                                </span>
                            </div>
                            <div class="p-2">
                                <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700/50 transition-colors text-sm text-gray-700 dark:text-gray-300">
                                    <i class="fas fa-user-cog w-5 text-indigo-500"></i>
                                    <span>Profile Settings</span>
                                </a>
                                @if(auth()->user()->isSuperAdmin())
                                <a href="{{ route('admin.analytics') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700/50 transition-colors text-sm text-gray-700 dark:text-gray-300">
                                    <i class="fas fa-chart-pie w-5 text-indigo-500"></i>
                                    <span>Analytics</span>
                                </a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors text-sm text-red-600 dark:text-red-400">
                                        <i class="fas fa-sign-out-alt w-5"></i>
                                        <span>Sign Out</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page Header -->
            @hasSection('page-header')
            <div class="mb-6">
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white font-poppins">
                    @yield('page-header')
                </h1>
                @hasSection('breadcrumbs')
                <div class="mt-1 flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                    @yield('breadcrumbs')
                </div>
                @endif
            </div>
            @endif

            <!-- Alerts -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border border-green-200 dark:border-green-800 backdrop-blur-sm" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check-circle text-white"></i>
                        </div>
                        <p class="text-sm font-medium text-green-800 dark:text-green-200 flex-1">{{ session('success') }}</p>
                        <button @click="show = false" class="text-green-500 hover:text-green-700 dark:hover:text-green-300">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="mb-6 p-4 rounded-xl bg-gradient-to-r from-red-50 to-rose-50 dark:from-red-900/20 dark:to-rose-900/20 border border-red-200 dark:border-red-800 backdrop-blur-sm" x-data="{ show: true }" x-show="show">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-red-400 to-rose-500 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-white"></i>
                        </div>
                        <div class="flex-1">
                            @if(session('error'))
                                <p class="text-sm font-medium text-red-800 dark:text-red-200">{{ session('error') }}</p>
                            @endif
                            @if($errors->any())
                                @foreach($errors->all() as $error)
                                    <p class="text-sm text-red-600 dark:text-red-300">{{ $error }}</p>
                                @endforeach
                            @endif
                        </div>
                        <button @click="show = false" class="text-red-500 hover:text-red-700 dark:hover:text-red-300">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-gray-200 dark:border-gray-800 bg-white/50 dark:bg-gray-900/50 backdrop-blur-sm mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col sm:flex-row justify-between items-center space-y-2 sm:space-y-0">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    © {{ date('Y') }} Huye University. All rights reserved.
                </p>
                <div class="flex items-center space-x-4 text-sm text-gray-400 dark:text-gray-500">
                    <span>Huye District, Rwanda</span>
                    <span class="w-1 h-1 rounded-full bg-gray-300 dark:bg-gray-600"></span>
                    <span>v1.0.0</span>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
