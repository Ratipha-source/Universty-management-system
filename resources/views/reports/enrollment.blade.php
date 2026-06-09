@extends('layouts.university')

@section('title', 'Enrollment Report')
@section('page-header', 'Enrollment Report')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <a href="{{ route('reports.index') }}">Reports</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600">Enrollment</span>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins mb-4">Enrollments by Course</h3>
        <div class="space-y-3">
            @foreach($totalByCourse as $course)
            <div class="flex justify-between text-sm">
                <span class="text-gray-600 dark:text-gray-400">{{ $course->course_code }} - {{ $course->course_name }}</span>
                <span class="font-medium text-gray-900 dark:text-white">{{ $course->registrations_count }}</span>
            </div>
            @endforeach
        </div>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins mb-4">Students by Program</h3>
        <div class="space-y-3">
            @foreach($totalByProgram as $program)
            <div class="flex justify-between text-sm">
                <span class="text-gray-600 dark:text-gray-400">{{ $program->program_name }}</span>
                <span class="font-medium text-gray-900 dark:text-white">{{ $program->students_count }}</span>
            </div>
            @endforeach
        </div>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins mb-4">Courses by Department</h3>
        <div class="space-y-3">
            @foreach($totalByDepartment as $dept)
            <div class="flex justify-between text-sm">
                <span class="text-gray-600 dark:text-gray-400">{{ $dept->name }}</span>
                <span class="font-medium text-gray-900 dark:text-white">{{ $dept->courses_count }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>
<a href="{{ route('reports.export.enrollment-pdf') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 text-white text-sm font-medium hover:from-indigo-600 hover:to-blue-700 shadow-lg shadow-indigo-500/30 transition-all">
    <i class="fas fa-file-pdf mr-2"></i> Export PDF
</a>
@endsection
