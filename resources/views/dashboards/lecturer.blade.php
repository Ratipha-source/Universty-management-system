@extends('layouts.university')

@section('title', 'Lecturer Dashboard')
@section('page-header', 'Lecturer Dashboard')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> Dashboard
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600 dark:text-indigo-400 font-medium">Lecturer</span>
@endsection

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                <i class="fas fa-chalkboard-teacher text-white"></i>
            </div>
            <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalCourses }}</span>
        </div>
        <p class="text-sm text-gray-500 dark:text-gray-400">Assigned Courses</p>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center">
                <i class="fas fa-user-graduate text-white"></i>
            </div>
            <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalStudents }}</span>
        </div>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Students</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-8">
    <div class="lg:col-span-2 backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">
                    <i class="fas fa-book text-indigo-500 mr-2"></i>
                    Assigned Courses
                </h3>
                <a href="{{ route('lecturer.marks') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800">
                    Record Marks <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
            @forelse($courses as $course)
                <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-100 to-blue-100 dark:from-indigo-900/30 dark:to-blue-900/30 flex items-center justify-center">
                                <span class="text-sm font-bold text-indigo-600 dark:text-indigo-400">{{ substr($course->course_code, 0, 3) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $course->course_name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $course->course_code }} · {{ $course->registrations_count ?? 0 }} students</p>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('lecturer.courses.students', $course) }}" class="px-3 py-1.5 text-xs rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-100 transition-colors">
                                <i class="fas fa-users mr-1"></i> Students
                            </a>
                            <a href="{{ route('lecturer.marks.create', $course) }}" class="px-3 py-1.5 text-xs rounded-lg bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 transition-colors">
                                <i class="fas fa-pen mr-1"></i> Marks
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-gray-400">
                    <i class="fas fa-book text-3xl mb-2"></i>
                    <p>No courses assigned yet</p>
                </div>
            @endforelse
        </div>
    </div>
    <div class="space-y-5">
        @if(isset($currentYear))
        <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins mb-3">
                <i class="fas fa-calendar text-indigo-500 mr-2"></i>
                Current Academic Year
            </h3>
            <p class="text-sm text-gray-700 dark:text-gray-300">{{ $currentYear->year_name }}</p>
            <p class="text-xs text-gray-500">{{ $currentYear->start_date->format('M d, Y') }} - {{ $currentYear->end_date->format('M d, Y') }}</p>
        </div>
        @endif
        @if($notifications->isNotEmpty())
        <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins mb-3">
                <i class="fas fa-bell text-indigo-500 mr-2"></i>
                Notifications
            </h3>
            @foreach($notifications as $notif)
            <div class="text-sm text-gray-600 dark:text-gray-400 py-2 border-b border-gray-100 dark:border-gray-700 last:border-0">
                <p class="font-medium text-gray-900 dark:text-white">{{ $notif->title }}</p>
                <p class="text-xs">{{ $notif->message }}</p>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection
