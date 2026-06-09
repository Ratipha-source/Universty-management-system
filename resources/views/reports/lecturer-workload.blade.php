@extends('layouts.university')

@section('title', 'Lecturer Workload Report')
@section('page-header', 'Lecturer Workload Report')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <a href="{{ route('reports.index') }}">Reports</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600">Workload</span>
@endsection

@section('content')
<div class="grid gap-6">
    @forelse($lecturers as $lecturer)
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-400 to-purple-600 flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">{{ $lecturer->full_name }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $lecturer->department->name }} · {{ $lecturer->specialization ?? 'General' }}</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-center">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $lecturer->course_count }}</p>
                    <p class="text-xs text-gray-500">Courses</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $lecturer->student_count }}</p>
                    <p class="text-xs text-gray-500">Students</p>
                </div>
            </div>
        </div>
        @if($lecturer->courses->isNotEmpty())
        <div class="flex flex-wrap gap-2">
            @foreach($lecturer->courses as $course)
            <span class="px-3 py-1 rounded-lg text-xs font-medium bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400">
                {{ $course->course_code }}
            </span>
            @endforeach
        </div>
        @endif
    </div>
    @empty
    <div class="text-center py-12 text-gray-400">
        <i class="fas fa-chalkboard-teacher text-3xl mb-2"></i>
        <p>No lecturers found</p>
    </div>
    @endforelse
</div>
@endsection
