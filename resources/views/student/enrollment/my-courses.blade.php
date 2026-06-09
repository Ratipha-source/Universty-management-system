@extends('layouts.university')

@section('title', 'My Courses')
@section('page-header', 'My Courses')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600 dark:text-indigo-400 font-medium">My Courses</span>
@endsection

@section('content')
<div class="grid gap-5">
    @forelse($registrations as $reg)
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden">
        <div class="p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start space-x-4">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br 
                        @if($reg->status === 'approved') from-emerald-500 to-green-600
                        @elseif($reg->status === 'pending') from-amber-500 to-yellow-600
                        @elseif($reg->status === 'rejected') from-red-500 to-rose-600
                        @else from-gray-500 to-gray-600
                        @endif flex items-center justify-center shadow-lg flex-shrink-0">
                        <span class="text-white font-bold text-lg">{{ substr($reg->course->course_code, 0, 2) }}</span>
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">{{ $reg->course->course_name }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($reg->status === 'approved') bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300
                                @elseif($reg->status === 'pending') bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300
                                @elseif($reg->status === 'rejected') bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300
                                @else bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400
                                @endif">
                                {{ ucfirst($reg->status) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ $reg->course->course_code }} · {{ $reg->course->credits }} Credits · {{ $reg->semester }}
                        </p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                            <i class="fas fa-user-tie mr-1"></i> {{ $reg->course->lecturer?->full_name ?? 'TBA' }}
                            @if($reg->registration_date)
                             · Registered: {{ $reg->registration_date->format('M d, Y') }}
                            @endif
                        </p>
                    </div>
                </div>
                @if($reg->status === 'approved' || $reg->status === 'pending')
                <div class="flex-shrink-0">
                    <form method="POST" action="{{ route('student.drop-course', $reg) }}" onsubmit="return confirm('Are you sure you want to drop this course?')">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-lg border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 text-sm font-medium hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                            <i class="fas fa-times mr-1"></i> Drop Course
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-12">
        <div class="w-20 h-20 mx-auto rounded-2xl bg-gradient-to-br from-indigo-100 to-blue-100 dark:from-indigo-900/30 dark:to-blue-900/30 flex items-center justify-center mb-4">
            <i class="fas fa-book-open text-3xl text-indigo-400"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white">No Courses Enrolled</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">You haven't enrolled in any courses yet.</p>
        <a href="{{ route('student.available-courses') }}" class="mt-4 inline-flex items-center px-4 py-2 rounded-lg bg-gradient-to-r from-indigo-500 to-blue-600 text-white text-sm font-medium hover:from-indigo-600 hover:to-blue-700 shadow-lg shadow-indigo-500/30 transition-all">
            <i class="fas fa-plus-circle mr-2"></i> Browse Available Courses
        </a>
    </div>
    @endforelse
</div>
@endsection
