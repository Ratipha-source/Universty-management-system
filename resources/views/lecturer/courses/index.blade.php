@extends('layouts.university')

@section('title', 'My Courses')
@section('page-header', 'My Courses')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600 dark:text-indigo-400 font-medium">Courses</span>
@endsection

@section('content')
<div class="grid gap-5">
    @forelse($courses as $course)
    <div class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center shadow-lg">
                        <span class="text-white font-bold text-lg">{{ substr($course->course_code, 0, 2) }}</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">{{ $course->course_name }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ $course->course_code }} · {{ $course->credits }} Credits · {{ $course->semester ?? 'N/A' }}
                        </p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $course->department->name }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="px-3 py-1 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-sm font-medium">
                        {{ $course->registrations_count ?? 0 }} Students
                    </span>
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('lecturer.courses.students', $course) }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-sm font-medium hover:bg-indigo-100 dark:hover:bg-indigo-900/50 transition-colors">
                    <i class="fas fa-users mr-2"></i> View Students
                </a>
                <a href="{{ route('lecturer.marks.create', $course) }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 text-sm font-medium hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition-colors">
                    <i class="fas fa-pen mr-2"></i> Record Marks
                </a>
                <a href="{{ route('lecturer.attendance.take', $course) }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 text-sm font-medium hover:bg-amber-100 dark:hover:bg-amber-900/50 transition-colors">
                    <i class="fas fa-clipboard-check mr-2"></i> Take Attendance
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-12">
        <div class="w-20 h-20 mx-auto rounded-2xl bg-gradient-to-br from-indigo-100 to-blue-100 dark:from-indigo-900/30 dark:to-blue-900/30 flex items-center justify-center mb-4">
            <i class="fas fa-book text-3xl text-indigo-400"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white">No Courses Assigned</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">You haven't been assigned any courses yet.</p>
    </div>
    @endforelse
</div>
@endsection
