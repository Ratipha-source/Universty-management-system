@extends('layouts.university')

@section('title', 'Generate Transcript')
@section('page-header', 'Generate Transcript')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600">Transcripts</span>
@endsection

@section('content')
<div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
    <div class="p-6 border-b border-gray-100 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">
            <i class="fas fa-file-alt text-indigo-500 mr-2"></i>
            Select Student for Transcript
        </h3>
    </div>
    <div class="p-6">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($students as $student)
            <a href="{{ route('registrar.transcripts.show', $student) }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-5 border border-white/20 dark:border-gray-700/30 hover:shadow-lg hover:border-indigo-200 dark:hover:border-indigo-700 transition-all duration-300">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-400 to-blue-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas fa-user-graduate text-white"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $student->full_name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $student->student_number }}</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">{{ $student->program->program_name ?? 'N/A' }}</p>
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-full text-center py-8 text-gray-400">
                <i class="fas fa-user-graduate text-3xl mb-2"></i>
                <p>No active students found</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
