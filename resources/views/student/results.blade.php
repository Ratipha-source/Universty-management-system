@extends('layouts.university')

@section('title', 'Academic Results')
@section('page-header', 'Academic Results')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600 dark:text-indigo-400 font-medium">Results</span>
@endsection

@section('content')
<!-- CGPA Overview -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Cumulative GPA</p>
        <p class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 to-blue-600 font-poppins">{{ number_format($cgpa, 2) }}</p>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Total Courses</p>
        <p class="text-3xl font-bold text-gray-900 dark:text-white font-poppins">{{ $records->count() }}</p>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Semesters</p>
        <p class="text-3xl font-bold text-gray-900 dark:text-white font-poppins">{{ $semesterGpas->count() }}</p>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">A's Earned</p>
        <p class="text-3xl font-bold text-emerald-500 font-poppins">{{ $records->where('grade', 'A')->count() }}</p>
    </div>
</div>

<!-- Per Semester GPA -->
@foreach($semesterGpas as $semesterKey => $semester)
<div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden mb-6">
    <div class="p-6 border-b border-gray-100 dark:border-gray-700">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">
                <i class="fas fa-calendar-alt text-indigo-500 mr-2"></i>
                {{ $semesterKey }}
            </h3>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-500 dark:text-gray-400">GPA:</span>
                <span class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 to-blue-600">{{ number_format($semester['gpa'], 2) }}</span>
                <span class="text-sm text-gray-500">Credits: {{ $semester['total_credits'] }}</span>
            </div>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800/50">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Course Code</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Course Name</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Credits</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Marks</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Grade</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Grade Point</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @foreach($semester['records'] as $record)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-600 dark:text-gray-400">{{ $record->course->course_code }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $record->course->course_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900 dark:text-white">{{ $record->course->credits }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium text-gray-900 dark:text-white">{{ $record->marks }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold
                            @if($record->grade === 'A') bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700
                            @elseif($record->grade === 'B+') bg-blue-100 dark:bg-blue-900/30 text-blue-700
                            @elseif($record->grade === 'B') bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700
                            @elseif($record->grade === 'C+') bg-amber-100 dark:bg-amber-900/30 text-amber-700
                            @elseif($record->grade === 'C') bg-orange-100 dark:bg-orange-900/30 text-orange-700
                            @elseif($record->grade === 'D+' || $record->grade === 'D') bg-red-100 dark:bg-red-900/30 text-red-700
                            @else bg-gray-100 dark:bg-gray-700 text-gray-600
                            @endif">
                            {{ $record->grade }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium text-gray-900 dark:text-white">{{ number_format($record->grade_point, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endforeach

@if($records->isEmpty())
<div class="text-center py-12">
    <div class="w-20 h-20 mx-auto rounded-2xl bg-gradient-to-br from-indigo-100 to-blue-100 dark:from-indigo-900/30 dark:to-blue-900/30 flex items-center justify-center mb-4">
        <i class="fas fa-chart-bar text-3xl text-indigo-400"></i>
    </div>
    <h3 class="text-lg font-medium text-gray-900 dark:text-white">No Results Yet</h3>
    <p class="text-sm text-gray-500 dark:text-gray-400">Your academic results will appear here once marks are recorded.</p>
</div>
@endif
@endsection
