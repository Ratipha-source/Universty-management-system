@extends('layouts.university')

@section('title', $course->course_name . ' - Students')
@section('page-header', $course->course_name . ' - Enrolled Students')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <a href="{{ route('lecturer.courses') }}">My Courses</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600">{{ $course->course_code }}</span>
@endsection

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 shadow-lg">
        <p class="text-sm text-gray-500">Course Code</p>
        <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $course->course_code }}</p>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 shadow-lg">
        <p class="text-sm text-gray-500">Enrolled Students</p>
        <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $registrations->count() }}</p>
    </div>
</div>

<div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800/50">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Student #</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Program</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @foreach($registrations as $index => $reg)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-100 to-blue-100 dark:from-indigo-900/30 dark:to-blue-900/30 flex items-center justify-center">
                                <i class="fas fa-user text-indigo-500 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $reg->student->full_name }}</p>
                                <p class="text-xs text-gray-500">{{ $reg->student->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-600 dark:text-gray-400">{{ $reg->student->student_number }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600 dark:text-gray-400">{{ $reg->student->program->program_name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('lecturer.marks.create', $course) }}" class="text-xs px-3 py-1.5 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 hover:bg-indigo-100 transition-colors">
                            <i class="fas fa-pen mr-1"></i> Record Marks
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($registrations->isEmpty())
    <div class="p-8 text-center text-gray-400">
        <i class="fas fa-users text-3xl mb-2"></i>
        <p>No enrolled students</p>
    </div>
    @endif
</div>
@endsection
