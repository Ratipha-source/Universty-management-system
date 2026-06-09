@extends('layouts.university')

@section('title', 'Available Courses')
@section('page-header', 'Course Enrollment')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600 dark:text-indigo-400 font-medium">Enroll</span>
@endsection

@section('content')
@if($currentYear)
<div class="backdrop-blur-xl bg-gradient-to-r from-indigo-500/10 to-blue-500/10 dark:from-indigo-900/20 dark:to-blue-900/20 rounded-2xl p-4 mb-6 border border-indigo-200/50 dark:border-indigo-700/30 shadow-lg">
    <div class="flex items-center space-x-3">
        <i class="fas fa-calendar-alt text-indigo-500 text-lg"></i>
        <p class="text-sm text-gray-700 dark:text-gray-300">
            <span class="font-medium">Current Academic Year:</span> {{ $currentYear->year_name }} 
            ({{ $currentYear->start_date->format('M d, Y') }} - {{ $currentYear->end_date->format('M d, Y') }})
        </p>
    </div>
</div>
@endif

<div class="grid gap-5">
    @forelse($availableCourses as $course)
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden">
        <div class="p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start space-x-4">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center shadow-lg flex-shrink-0">
                        <span class="text-white font-bold text-lg">{{ substr($course->course_code, 0, 2) }}</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">{{ $course->course_name }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ $course->course_code }} · {{ $course->credits }} Credits · {{ $course->semester ?? 'N/A' }}
                        </p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">
                            <i class="fas fa-user-tie mr-1"></i> {{ $course->lecturer?->full_name ?? 'TBA' }} 
                            · {{ $course->department->name }}
                        </p>
                        @if($course->description)
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">{{ $course->description }}</p>
                        @endif
                        @if($course->prerequisites->isNotEmpty())
                        <div class="mt-2 flex items-center space-x-2">
                            <span class="text-xs text-amber-600 dark:text-amber-400">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Prerequisites: 
                            </span>
                            @foreach($course->prerequisites as $prereq)
                                <span class="text-xs px-2 py-0.5 rounded bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300">
                                    {{ $prereq->prerequisiteCourse->course_code }}
                                </span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                <div class="flex-shrink-0">
                    <form method="POST" action="{{ route('student.enroll') }}" class="flex items-center space-x-2">
                        @csrf
                        <input type="hidden" name="course_id" value="{{ $course->id }}">
                        <select name="semester" required class="text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white px-2 py-2 focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select Semester</option>
                            <option value="Semester 1">Semester 1</option>
                            <option value="Semester 2">Semester 2</option>
                            <option value="Semester 3">Semester 3</option>
                        </select>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-gradient-to-r from-indigo-500 to-blue-600 text-white text-sm font-medium hover:from-indigo-600 hover:to-blue-700 shadow-lg shadow-indigo-500/30 hover:shadow-xl transition-all duration-300">
                            <i class="fas fa-plus-circle mr-1"></i> Enroll
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-12">
        <div class="w-20 h-20 mx-auto rounded-2xl bg-gradient-to-br from-indigo-100 to-blue-100 dark:from-indigo-900/30 dark:to-blue-900/30 flex items-center justify-center mb-4">
            <i class="fas fa-check-circle text-3xl text-emerald-400"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white">No Available Courses</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">You are enrolled in all available courses for your program.</p>
        <a href="{{ route('student.my-courses') }}" class="mt-4 inline-flex items-center px-4 py-2 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 text-sm font-medium hover:bg-indigo-100 transition-colors">
            View My Courses <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>
    @endforelse
</div>
@endsection
