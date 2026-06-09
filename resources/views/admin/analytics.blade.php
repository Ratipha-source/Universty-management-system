@extends('layouts.university')

@section('title', 'Analytics Dashboard')
@section('page-header', 'System Analytics')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600">Analytics</span>
@endsection

@section('content')
<!-- Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Total Users</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white font-poppins mt-1">{{ $totalUsers }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center">
                <i class="fas fa-users text-white text-lg"></i>
            </div>
        </div>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Total Students</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white font-poppins mt-1">{{ $totalStudents }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                <i class="fas fa-user-graduate text-white text-lg"></i>
            </div>
        </div>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Total Courses</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white font-poppins mt-1">{{ $totalCourses }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center">
                <i class="fas fa-book text-white text-lg"></i>
            </div>
        </div>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Total Registrations</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white font-poppins mt-1">{{ $totalRegistrations }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center">
                <i class="fas fa-clipboard-list text-white text-lg"></i>
            </div>
        </div>
    </div>
</div>

<!-- Secondary Stats -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins mb-4">Registration Status</h3>
        <div class="space-y-3">
            @foreach($registrationsByStatus as $stat)
            <div class="flex items-center justify-between">
                <span class="text-sm capitalize text-gray-600 dark:text-gray-400">{{ $stat->status }}</span>
                <span class="text-sm font-bold text-gray-900 dark:text-white">{{ $stat->total }}</span>
            </div>
            @endforeach
            <div class="pt-2 flex items-center justify-between border-t border-gray-100 dark:border-gray-700">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Pending Approval</span>
                <span class="text-sm font-bold text-amber-500">{{ $pendingRegistrations }}</span>
            </div>
        </div>
    </div>
    <div class="lg:col-span-2 backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins mb-4">Students by Program</h3>
        <div class="space-y-3">
            @forelse($studentsByProgram as $program)
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-700 dark:text-gray-300">{{ $program->program_name }}</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $program->students_count }}</span>
                </div>
                <div class="h-2 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                    @php $max = $studentsByProgram->max('students_count') ?: 1; @endphp
                    <div class="h-full rounded-full bg-gradient-to-r from-indigo-400 to-blue-500 transition-all" style="width: {{ ($program->students_count / $max) * 100 }}%"></div>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-400">No data available</p>
            @endforelse
        </div>
    </div>
</div>

@if($currentYear)
<div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
    <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins mb-2">
        <i class="fas fa-calendar-alt text-indigo-500 mr-2"></i>
        Current Academic Year
    </h3>
    <p class="text-gray-600 dark:text-gray-400">{{ $currentYear->year_name }} ({{ $currentYear->start_date->format('M d, Y') }} - {{ $currentYear->end_date->format('M d, Y') }})</p>
</div>
@endif
@endsection
