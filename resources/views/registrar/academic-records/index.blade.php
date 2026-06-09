@extends('layouts.university')

@section('title', 'Academic Records')
@section('page-header', 'Academic Records')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600">Academic Records</span>
@endsection

@section('content')
<div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
    <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
        <p class="text-sm text-gray-500">{{ $records->total() }} records</p>
        <a href="{{ route('registrar.academic-records.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 text-white text-sm font-medium hover:from-indigo-600 hover:to-blue-700 shadow-lg shadow-indigo-500/30 transition-all">
            <i class="fas fa-plus mr-2"></i> Add Record
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800/50">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Course</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Marks</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Grade</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Semester</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Year</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @foreach($records as $record)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $record->student->full_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $record->course->course_code }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium text-gray-900 dark:text-white">{{ $record->marks }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold
                            @if(in_array($record->grade, ['A','B+'])) bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700
                            @elseif(in_array($record->grade, ['B','C+'])) bg-blue-100 dark:bg-blue-900/30 text-blue-700
                            @elseif($record->grade === 'F') bg-red-100 dark:bg-red-900/30 text-red-700
                            @else bg-amber-100 dark:bg-amber-900/30 text-amber-700
                            @endif">{{ $record->grade }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600 dark:text-gray-400">{{ $record->semester }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $record->academicYear->year_name ?? 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
