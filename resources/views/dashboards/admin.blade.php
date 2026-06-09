@extends('layouts.university')

@section('title', 'Admin Dashboard')
@section('page-header', 'Admin Dashboard')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> Dashboard
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600 dark:text-indigo-400 font-medium">Admin</span>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <!-- Students -->
    <div class="group relative backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5 hover:shadow-2xl hover:shadow-indigo-500/10 transition-all duration-500 hover:-translate-y-1 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-indigo-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-user-graduate text-white text-xl"></i>
                </div>
                <span class="text-3xl font-bold text-gray-900 dark:text-white font-poppins">{{ $totalStudents }}</span>
            </div>
            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 font-manrope">Total Students</h3>
            <div class="mt-2 h-1.5 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                <div class="h-full w-3/4 rounded-full bg-gradient-to-r from-blue-400 to-blue-600"></div>
            </div>
        </div>
    </div>

    <!-- Courses -->
    <div class="group relative backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5 hover:shadow-2xl hover:shadow-indigo-500/10 transition-all duration-500 hover:-translate-y-1 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 to-pink-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center shadow-lg shadow-purple-500/30 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-book text-white text-xl"></i>
                </div>
                <span class="text-3xl font-bold text-gray-900 dark:text-white font-poppins">{{ $totalCourses }}</span>
            </div>
            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 font-manrope">Total Courses</h3>
            <div class="mt-2 h-1.5 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                <div class="h-full w-3/5 rounded-full bg-gradient-to-r from-purple-400 to-purple-600"></div>
            </div>
        </div>
    </div>

    <!-- Programs -->
    <div class="group relative backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5 hover:shadow-2xl hover:shadow-indigo-500/10 transition-all duration-500 hover:-translate-y-1 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-teal-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/30 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-graduation-cap text-white text-xl"></i>
                </div>
                <span class="text-3xl font-bold text-gray-900 dark:text-white font-poppins">{{ $totalPrograms }}</span>
            </div>
            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 font-manrope">Active Programs</h3>
            <div class="mt-2 h-1.5 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                <div class="h-full w-4/5 rounded-full bg-gradient-to-r from-emerald-400 to-emerald-600"></div>
            </div>
        </div>
    </div>

    <!-- Enrollments -->
    <div class="group relative backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5 hover:shadow-2xl hover:shadow-indigo-500/10 transition-all duration-500 hover:-translate-y-1 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-amber-500/10 to-orange-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center shadow-lg shadow-amber-500/30 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-clipboard-list text-white text-xl"></i>
                </div>
                <span class="text-3xl font-bold text-gray-900 dark:text-white font-poppins">{{ $totalRegistrations }}</span>
            </div>
            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 font-manrope">Total Enrollments</h3>
            <div class="mt-2 flex items-center space-x-2">
                <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300">
                    {{ $pendingRegistrations }} pending
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-8">
    <!-- Recent Registrations -->
    <div class="lg:col-span-2 backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5 overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">
                    <i class="fas fa-clock text-indigo-500 mr-2"></i>
                    Recent Enrollments
                </h3>
                <a href="{{ route('registrar.enrollments') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 font-medium transition-colors">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
            @forelse($recentRegistrations as $reg)
                <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-100 to-blue-100 dark:from-indigo-900/30 dark:to-blue-900/30 flex items-center justify-center">
                                <i class="fas fa-user text-indigo-500"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $reg->student->full_name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $reg->course->course_code }} - {{ $reg->course->course_name }}</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 text-xs font-medium rounded-full 
                            @if($reg->status === 'approved') bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300
                            @elseif($reg->status === 'pending') bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300
                            @elseif($reg->status === 'rejected') bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300
                            @else bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400
                            @endif">
                            {{ ucfirst($reg->status) }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-gray-400">
                    <i class="fas fa-inbox text-3xl mb-2"></i>
                    <p>No recent enrollments</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Side Stats -->
    <div class="space-y-5">
        <!-- Quick Info Cards -->
        <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins mb-4">
                <i class="fas fa-info-circle text-indigo-500 mr-2"></i>
                System Overview
            </h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Departments</span>
                    <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $totalDepartments }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Lecturers</span>
                    <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $totalLecturers }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Pending Approvals</span>
                    <span class="text-lg font-bold text-amber-500">{{ $pendingRegistrations }}</span>
                </div>
            </div>
        </div>

        <!-- Program Distribution -->
        <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins mb-4">
                <i class="fas fa-pie-chart text-indigo-500 mr-2"></i>
                Programs
            </h3>
            <div class="space-y-3">
                @forelse($programDistribution as $program)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-700 dark:text-gray-300 truncate">{{ $program->program_name }}</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $program->students_count }}</span>
                        </div>
                        <div class="h-1.5 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                            @php
                                $max = $programDistribution->max('students_count') ?: 1;
                                $pct = ($program->students_count / $max) * 100;
                            @endphp
                            <div class="h-full rounded-full bg-gradient-to-r from-indigo-400 to-blue-500 transition-all duration-500" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">No data</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Notifications Panel -->
@if($notifications->isNotEmpty())
<div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5 overflow-hidden mb-8">
    <div class="p-6 border-b border-gray-100 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">
            <i class="fas fa-bell text-indigo-500 mr-2"></i>
            Recent Notifications
        </h3>
    </div>
    <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
        @foreach($notifications as $notif)
            <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors @if(!$notif->is_read) bg-indigo-50/50 dark:bg-indigo-900/10 @endif">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br 
                        @if($notif->type === 'success') from-green-400 to-emerald-500
                        @elseif($notif->type === 'error') from-red-400 to-rose-500
                        @elseif($notif->type === 'warning') from-amber-400 to-orange-500
                        @else from-indigo-400 to-blue-500
                        @endif flex items-center justify-center flex-shrink-0">
                        <i class="fas 
                            @if($notif->type === 'success') fa-check-circle
                            @elseif($notif->type === 'error') fa-times-circle
                            @elseif($notif->type === 'warning') fa-exclamation-triangle
                            @else fa-info-circle
                            @endif text-white text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $notif->title }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $notif->message }}</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- Quick Actions -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <a href="{{ route('admin.users') }}" class="group relative backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 hover:shadow-lg hover:shadow-indigo-500/10 transition-all duration-300">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fas fa-users text-white"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Manage Users</span>
        </div>
    </a>
    <a href="{{ route('admin.departments') }}" class="group relative backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 hover:shadow-lg hover:shadow-indigo-500/10 transition-all duration-300">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fas fa-building text-white"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Departments</span>
        </div>
    </a>
    <a href="{{ route('admin.programs') }}" class="group relative backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 hover:shadow-lg hover:shadow-indigo-500/10 transition-all duration-300">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fas fa-graduation-cap text-white"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Programs</span>
        </div>
    </a>
    <a href="{{ route('admin.courses') }}" class="group relative backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 hover:shadow-lg hover:shadow-indigo-500/10 transition-all duration-300">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fas fa-book text-white"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Courses</span>
        </div>
    </a>
</div>
@endsection
