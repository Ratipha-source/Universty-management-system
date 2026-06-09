@extends('layouts.university')

@section('title', 'Transcript - {{ $student->full_name }}')
@section('page-header', 'Academic Transcript')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <a href="{{ route('registrar.transcripts') }}">Transcripts</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600">{{ $student->full_name }}</span>
@endsection

@section('content')
<div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden mb-6">
    <div class="p-6 border-b border-gray-100 dark:border-gray-700">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center shadow-lg">
                    <span class="text-2xl font-bold text-white">{{ substr($student->full_name, 0, 1) }}</span>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white font-poppins">{{ $student->full_name }}</h3>
                    <p class="text-sm text-gray-500">{{ $student->student_number }} · {{ $student->program->program_name ?? 'N/A' }}</p>
                </div>
            </div>
            <a href="{{ route('registrar.transcripts.pdf', $student) }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 text-white text-sm font-medium hover:from-indigo-600 hover:to-blue-700 shadow-lg shadow-indigo-500/30 transition-all">
                <i class="fas fa-file-pdf mr-2"></i> Download PDF
            </a>
        </div>
    </div>
    <div class="p-6">
        <div class="grid sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl p-4 text-center">
                <p class="text-sm text-gray-500 dark:text-gray-400">Total Credits</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white font-poppins">{{ $totalCredits }}</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl p-4 text-center">
                <p class="text-sm text-gray-500 dark:text-gray-400">Cumulative GPA</p>
                <p class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 to-blue-600 font-poppins">{{ number_format($gpa, 2) }}</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl p-4 text-center">
                <p class="text-sm text-gray-500 dark:text-gray-400">Courses Completed</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white font-poppins">{{ $records->count() }}</p>
            </div>
        </div>
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800/50">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Code</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Course</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Credits</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Marks</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Grade</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">GP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @foreach($records as $record)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <td class="px-4 py-3 text-sm font-mono text-gray-600 dark:text-gray-400">{{ $record->course->course_code }}</td>
                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">{{ $record->course->course_name }}</td>
                    <td class="px-4 py-3 text-center text-sm text-gray-900 dark:text-white">{{ $record->course->credits }}</td>
                    <td class="px-4 py-3 text-center text-sm font-medium text-gray-900 dark:text-white">{{ $record->marks }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold
                            @if(in_array($record->grade, ['A','B+'])) bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700
                            @elseif(in_array($record->grade, ['B','C+'])) bg-blue-100 dark:bg-blue-900/30 text-blue-700
                            @elseif($record->grade === 'F') bg-red-100 dark:bg-red-900/30 text-red-700
                            @else bg-amber-100 dark:bg-amber-900/30 text-amber-700
                            @endif">{{ $record->grade }}</span>
                    </td>
                    <td class="px-4 py-3 text-center text-sm font-medium text-gray-900 dark:text-white">{{ number_format($record->grade_point, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
