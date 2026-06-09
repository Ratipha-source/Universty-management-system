@extends('layouts.university')

@section('title', 'Attendance Management')
@section('page-header', 'Attendance Management')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600">Attendance</span>
@endsection

@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($courses as $course)
    <a href="{{ route('lecturer.attendance.take', $course) }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center space-x-4 mb-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fas fa-clipboard-check text-white text-lg"></i>
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ $course->course_name }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $course->course_code }}</p>
            </div>
        </div>
        <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
            <span><i class="fas fa-users mr-1"></i> Enrolled students</span>
            <span class="text-amber-500 group-hover:translate-x-1 transition-transform">
                Take Attendance <i class="fas fa-arrow-right ml-1"></i>
            </span>
        </div>
    </a>
    @empty
    <div class="col-span-full text-center py-12 text-gray-400">
        <i class="fas fa-clipboard-check text-3xl mb-2"></i>
        <p>No courses assigned</p>
    </div>
    @endforelse
</div>
@endsection
