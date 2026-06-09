<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{'dark': darkMode}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Huye University - Course Registration System</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800|poppins:400,500,600,700,800|manrope:400,500,600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 dark:from-gray-900 dark:via-gray-900 dark:to-indigo-950 min-h-screen">
    
    <!-- Navigation -->
    <nav class="fixed w-full z-50 backdrop-blur-xl bg-white/70 dark:bg-gray-900/70 border-b border-white/20 dark:border-gray-700/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-blue-500 flex items-center justify-center shadow-lg shadow-indigo-500/30">
                        <i class="fas fa-university text-white text-lg"></i>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-indigo-600 to-blue-600 dark:from-indigo-400 dark:to-blue-300 bg-clip-text text-transparent font-poppins">Huye University</span>
                </div>
                <div class="flex items-center space-x-3">
                    <button @click="darkMode = !darkMode" class="w-10 h-10 rounded-xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center hover:bg-gray-200 dark:hover:bg-gray-700 transition-all">
                        <i :class="darkMode ? 'fa-sun text-amber-400' : 'fa-moon text-indigo-500'" class="fas text-lg"></i>
                    </button>
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 text-white text-sm font-medium hover:from-indigo-600 hover:to-blue-700 shadow-lg shadow-indigo-500/30 hover:shadow-xl transition-all duration-300">
                            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Login</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 text-white text-sm font-medium hover:from-indigo-600 hover:to-blue-700 shadow-lg shadow-indigo-500/30 hover:shadow-xl transition-all duration-300">
                            <i class="fas fa-user-plus mr-2"></i> Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center overflow-hidden pt-16">
        <!-- Background Decorative Elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-gradient-to-br from-indigo-400/20 to-blue-400/20 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-gradient-to-br from-purple-400/20 to-pink-400/20 rounded-full blur-3xl"></div>
            <div class="absolute top-1/3 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-gradient-to-br from-indigo-500/10 to-blue-500/10 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="text-center lg:text-left">
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 text-sm font-medium mb-6 backdrop-blur-sm">
                        <i class="fas fa-graduation-cap mr-2"></i>
                        Huye District, Rwanda
                    </div>
                    
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 dark:text-white font-poppins leading-tight">
                        Huye University
                        <span class="block bg-gradient-to-r from-indigo-600 via-blue-600 to-indigo-600 dark:from-indigo-400 dark:via-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                            Course Registration
                        </span>
                    </h1>
                    
                    <p class="mt-6 text-lg text-gray-600 dark:text-gray-300 max-w-xl leading-relaxed">
                        A modern, digital platform for managing student registrations, course enrollment, 
                        academic records, and university administration — built for the future of education.
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start">
                        @auth
                            <a href="{{ route('dashboard') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 text-white font-semibold text-sm hover:from-indigo-600 hover:to-blue-700 shadow-2xl shadow-indigo-500/30 hover:shadow-indigo-500/40 transition-all duration-300 hover:-translate-y-0.5">
                                <i class="fas fa-tachometer-alt mr-2"></i>
                                Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 text-white font-semibold text-sm hover:from-indigo-600 hover:to-blue-700 shadow-2xl shadow-indigo-500/30 hover:shadow-indigo-500/40 transition-all duration-300 hover:-translate-y-0.5">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                Get Started
                            </a>
                            <a href="#features" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold text-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition-all duration-300">
                                Learn More <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        @endauth
                    </div>

                    <!-- Stats -->
                    <div class="mt-12 grid grid-cols-3 gap-8 max-w-md mx-auto lg:mx-0">
                        <div>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white font-poppins">8+</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Programs</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white font-poppins">50+</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Courses</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white font-poppins">500+</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Students</p>
                        </div>
                    </div>
                </div>

                <!-- Right - Illustration / Feature Cards -->
                <div class="hidden lg:grid grid-cols-2 gap-4">
                    <!-- Feature Cards with Glass Effect -->
                    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center mb-4">
                            <i class="fas fa-user-graduate text-white text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">Student Portal</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Enroll in courses, view results, and track your academic progress.</p>
                    </div>

                    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 -mt-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center mb-4">
                            <i class="fas fa-chalkboard-teacher text-white text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">Lecturer Portal</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Manage courses, record marks, and track student attendance.</p>
                    </div>

                    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center mb-4">
                            <i class="fas fa-clipboard-list text-white text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">Admin Dashboard</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Manage users, departments, programs, and view analytics.</p>
                    </div>

                    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 -mt-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center mb-4">
                            <i class="fas fa-file-alt text-white text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">Reports & Analytics</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Generate transcripts, enrollment reports, and performance analytics.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white font-poppins">
                    Everything You Need in One Platform
                </h2>
                <p class="mt-4 text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    A complete university management system designed for modern education institutions.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                    $features = [
                        ['icon' => 'fa-user-plus', 'color' => 'from-blue-400 to-blue-600', 'title' => 'Student Registration', 'desc' => 'Digital student registration with unique student numbers and program assignment.'],
                        ['icon' => 'fa-book', 'color' => 'from-emerald-400 to-emerald-600', 'title' => 'Course Management', 'desc' => 'Create and manage courses with credit hours, prerequisites, and lecturer assignments.'],
                        ['icon' => 'fa-clipboard-check', 'color' => 'from-purple-400 to-purple-600', 'title' => 'Enrollment System', 'desc' => 'Streamlined course enrollment with approval workflows and prerequisite checking.'],
                        ['icon' => 'fa-chart-line', 'color' => 'from-amber-400 to-amber-600', 'title' => 'Academic Records', 'desc' => 'Track marks, calculate GPA/CGPA, and generate official transcripts.'],
                        ['icon' => 'fa-file-pdf', 'color' => 'from-red-400 to-red-600', 'title' => 'PDF Reports', 'desc' => 'Generate registration slips, transcripts, and academic reports in PDF format.'],
                        ['icon' => 'fa-bell', 'color' => 'from-pink-400 to-pink-600', 'title' => 'Notifications', 'desc' => 'Real-time notifications for enrollments, approvals, marks, and system updates.'],
                    ];
                @endphp

                @foreach($features as $feature)
                <div class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-1">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $feature['color'] }} flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas {{ $feature['icon'] }} text-white text-lg"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">{{ $feature['title'] }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2 leading-relaxed">{{ $feature['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-gray-200 dark:border-gray-800 bg-white/50 dark:bg-gray-900/50 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col sm:flex-row justify-between items-center space-y-2 sm:space-y-0">
                <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                    <i class="fas fa-university text-indigo-500"></i>
                    <span>© {{ date('Y') }} Huye University. All rights reserved.</span>
                </div>
                <div class="flex items-center space-x-4 text-sm text-gray-400 dark:text-gray-500">
                    <span>Huye District, Rwanda</span>
                    <span>v1.0.0</span>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
