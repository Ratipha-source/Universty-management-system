@extends('layouts.university')

@section('title', 'Student Dashboard')
@section('page-header', 'Student Dashboard')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> Dashboard
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600 dark:text-indigo-400 font-medium">Student</span>
@endsection

@section('content')
<!-- Welcome Banner -->
<div class="relative backdrop-blur-xl bg-gradient-to-r from-indigo-500/10 via-blue-500/10 to-indigo-600/10 dark:from-indigo-900/20 dark:via-blue-900/20 dark:to-indigo-900/20 rounded-2xl p-6 mb-8 border border-indigo-200/50 dark:border-indigo-700/30 shadow-xl shadow-indigo-500/5 overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-indigo-400/20 to-blue-400/20 rounded-full blur-3xl -mr-20 -mt-20"></div>
    <div class="relative z-10 flex flex-col sm:flex-row items-start sm:items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-900 dark:text-white font-poppins">Welcome back, {{ $student->full_name }}!</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                <i class="fas fa-id-card mr-1.5 text-indigo-500"></i>
                {{ $student->student_number }} | 
                <i class="fas fa-graduation-cap ml-2 mr-1.5 text-indigo-500"></i>
                {{ $student->program->program_name ?? 'N/A' }}
            </p>
        </div>
        <a href="{{ route('student.registration-slip') }}" class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 text-white text-sm font-medium hover:from-indigo-600 hover:to-blue-700 shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:shadow-indigo-500/40 transition-all duration-300">
            <i class="fas fa-download mr-2"></i>
            Download Registration Slip
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                <i class="fas fa-book-open text-white"></i>
            </div>
            <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $currentRegistrations->count() }}</span>
        </div>
        <p class="text-sm text-gray-500 dark:text-gray-400">Active Courses</p>
    </div>

    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center">
                <i class="fas fa-clock text-white"></i>
            </div>
            <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalCredits }}</span>
        </div>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Credits</p>
    </div>

    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center">
                <i class="fas fa-star text-white"></i>
            </div>
            <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $gpa ?? 'N/A' }}</span>
        </div>
        <p class="text-sm text-gray-500 dark:text-gray-400">Current GPA</p>
    </div>

    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center">
                <i class="fas fa-hourglass-half text-white"></i>
            </div>
            <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $pendingRegistrations }}</span>
        </div>
        <p class="text-sm text-gray-500 dark:text-gray-400">Pending Enrollments</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-8">
    <!-- Current Courses -->
    <div class="lg:col-span-2 backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5 overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">
                    <i class="fas fa-book-open text-indigo-500 mr-2"></i>
                    My Courses
                </h3>
                <a href="{{ route('student.available-courses') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 font-medium">
                    <i class="fas fa-plus-circle mr-1"></i> Enroll
                </a>
            </div>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
            @forelse($currentRegistrations as $reg)
                <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-100 to-blue-100 dark:from-indigo-900/30 dark:to-blue-900/30 flex items-center justify-center">
                                <span class="text-sm font-bold text-indigo-600 dark:text-indigo-400">{{ substr($reg->course->course_code, 0, 3) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $reg->course->course_name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $reg->course->course_code }} · {{ $reg->course->credits }} Credits</p>
                            </div>
                        </div>
                        <span class="text-xs text-gray-400">{{ $reg->semester }}</span>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-gray-400">
                    <i class="fas fa-book-open text-3xl mb-2"></i>
                    <p class="text-sm">No courses enrolled yet</p>
                    <a href="{{ route('student.available-courses') }}" class="inline-block mt-2 text-sm text-indigo-500 hover:text-indigo-700">Browse available courses</a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-5">
        <!-- Recent Results -->
        @if($recentRecords->isNotEmpty())
        <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins mb-4">
                <i class="fas fa-chart-line text-indigo-500 mr-2"></i>
                Recent Results
            </h3>
            <div class="space-y-3">
                @foreach($recentRecords as $record)
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $record->course->course_code }}</p>
                            <p class="text-xs text-gray-500">{{ $record->course->course_name }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-sm font-bold 
                                @if($record->grade === 'A' || $record->grade === 'B+') text-emerald-600 dark:text-emerald-400
                                @elseif($record->grade === 'B' || $record->grade === 'C+') text-blue-600 dark:text-blue-400
                                @elseif($record->grade === 'C' || $record->grade === 'D+') text-amber-600 dark:text-amber-400
                                @else text-red-600 dark:text-red-400
                                @endif">{{ $record->grade }}</span>
                            <p class="text-xs text-gray-400">{{ $record->marks }}%</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('student.results') }}" class="mt-4 block text-center text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800">View All Results</a>
        </div>
        @endif

        <!-- Notifications -->
        @if($notifications->isNotEmpty())
        <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins mb-4">
                <i class="fas fa-bell text-indigo-500 mr-2"></i>
                Notifications
            </h3>
            <div class="space-y-3">
                @foreach($notifications as $notif)
                    <div class="flex items-start space-x-2 p-2 rounded-lg @if(!$notif->is_read) bg-indigo-50 dark:bg-indigo-900/20 @endif">
                        <div class="w-6 h-6 rounded-full bg-gradient-to-br from-indigo-400 to-blue-500 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-info text-white text-[8px]"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-gray-900 dark:text-white">{{ $notif->title }}</p>
                            <p class="text-[11px] text-gray-500 dark:text-gray-400 truncate">{{ $notif->message }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('student.notifications') }}" class="mt-3 block text-center text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800">View All</a>
        </div>
        @endif
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <a href="{{ route('student.available-courses') }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 hover:shadow-lg transition-all duration-300 flex items-center space-x-3">
        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform">
            <i class="fas fa-plus-circle text-white"></i>
        </div>
        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Enroll Courses</span>
    </a>
    <a href="{{ route('student.my-courses') }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 hover:shadow-lg transition-all duration-300 flex items-center space-x-3">
        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
            <i class="fas fa-book text-white"></i>
        </div>
        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">My Courses</span>
    </a>
    <a href="{{ route('student.results') }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 hover:shadow-lg transition-all duration-300 flex items-center space-x-3">
        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center group-hover:scale-110 transition-transform">
            <i class="fas fa-chart-bar text-white"></i>
        </div>
        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">View Results</span>
    </a>
    <a href="{{ route('student.timetable') }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 hover:shadow-lg transition-all duration-300 flex items-center space-x-3">
        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center group-hover:scale-110 transition-transform">
            <i class="fas fa-calendar-alt text-white"></i>
        </div>
        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Timetable</span>
    </a>
</div>
@endsection
