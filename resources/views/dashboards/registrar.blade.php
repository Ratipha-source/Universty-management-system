@extends('layouts.university')

@section('title', 'Registrar Dashboard')
@section('page-header', 'Registrar Dashboard')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> Dashboard
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600 dark:text-indigo-400 font-medium">Registrar</span>
@endsection

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                <i class="fas fa-user-graduate text-white"></i>
            </div>
            <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalStudents }}</span>
        </div>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Students</p>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center">
                <i class="fas fa-hourglass-half text-white"></i>
            </div>
            <span class="text-2xl font-bold text-amber-500">{{ $pendingRegistrations }}</span>
        </div>
        <p class="text-sm text-gray-500 dark:text-gray-400">Pending Approvals</p>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center">
                <i class="fas fa-check-circle text-white"></i>
            </div>
            <span class="text-2xl font-bold text-emerald-500">{{ $approvedRegistrations }}</span>
        </div>
        <p class="text-sm text-gray-500 dark:text-gray-400">Approved Enrollments</p>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl shadow-indigo-500/5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center">
                <i class="fas fa-book text-white"></i>
            </div>
            <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalCourses }}</span>
        </div>
        <p class="text-sm text-gray-500 dark:text-gray-400">Available Courses</p>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <a href="{{ route('registrar.students') }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 hover:shadow-lg transition-all duration-300 flex items-center space-x-3">
        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform">
            <i class="fas fa-user-plus text-white"></i>
        </div>
        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Register Student</span>
    </a>
    <a href="{{ route('registrar.enrollments') }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 hover:shadow-lg transition-all duration-300 flex items-center space-x-3">
        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
            <i class="fas fa-clipboard-check text-white"></i>
        </div>
        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Manage Enrollments</span>
    </a>
    <a href="{{ route('registrar.academic-records') }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 hover:shadow-lg transition-all duration-300 flex items-center space-x-3">
        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center group-hover:scale-110 transition-transform">
            <i class="fas fa-graduation-cap text-white"></i>
        </div>
        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Academic Records</span>
    </a>
    <a href="{{ route('registrar.transcripts') }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 hover:shadow-lg transition-all duration-300 flex items-center space-x-3">
        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center group-hover:scale-110 transition-transform">
            <i class="fas fa-file-pdf text-white"></i>
        </div>
        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Transcripts</span>
    </a>
</div>

<!-- Recent Students and Enrollment Requests -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-8">
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">
                <i class="fas fa-user-graduate text-indigo-500 mr-2"></i>
                Recent Students
            </h3>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
            @forelse($recentStudents as $student)
                <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-100 to-blue-100 dark:from-indigo-900/30 dark:to-blue-900/30 flex items-center justify-center">
                            <i class="fas fa-user text-indigo-500"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $student->full_name }}</p>
                            <p class="text-xs text-gray-500">{{ $student->student_number }} · {{ $student->program->program_name ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-gray-400">
                    <i class="fas fa-user-graduate text-3xl mb-2"></i>
                    <p>No students yet</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">
                <i class="fas fa-clock text-indigo-500 mr-2"></i>
                Recent Enrollments
            </h3>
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
                                <p class="text-xs text-gray-500">{{ $reg->course->course_code }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 text-xs font-medium rounded-full 
                            @if($reg->status === 'approved') bg-green-100 dark:bg-green-900/30 text-green-700
                            @else bg-amber-100 dark:bg-amber-900/30 text-amber-700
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
</div>
@endsection
