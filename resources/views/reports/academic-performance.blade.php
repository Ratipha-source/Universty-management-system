@extends('layouts.university')

@section('title', 'Academic Performance Report')
@section('page-header', 'Academic Performance Report')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <a href="{{ route('reports.index') }}">Reports</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600">Performance</span>
@endsection

@section('content')
<div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
    <div class="p-6 border-b border-gray-100 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">Student Performance Overview</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800/50">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Program</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Courses</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Avg Marks</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @foreach($students as $student)
                @php
                    $marks = $student->academicRecords->whereNotNull('marks');
                    $avg = $marks->avg('marks') ?? 0;
                @endphp
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $student->full_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $student->program->program_name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900 dark:text-white">{{ $marks->count() }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium
                        @if($avg >= 70) text-emerald-600
                        @elseif($avg >= 50) text-amber-600
                        @else text-red-600
                        @endif">{{ number_format($avg, 1) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
