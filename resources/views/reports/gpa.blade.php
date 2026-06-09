@extends('layouts.university')

@section('title', 'GPA Report')
@section('page-header', 'GPA Report')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <a href="{{ route('reports.index') }}">Reports</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600">GPA</span>
@endsection

@section('content')
<div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
    <div class="p-6 border-b border-gray-100 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">Student GPA Rankings</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800/50">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Rank</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Program</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Credits</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">GPA</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @foreach($students as $index => $student)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-xs font-bold
                            @if($index === 0) bg-yellow-100 text-yellow-700
                            @elseif($index === 1) bg-gray-100 text-gray-600
                            @elseif($index === 2) bg-orange-100 text-orange-700
                            @else bg-gray-50 text-gray-500
                            @endif">{{ $index + 1 }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $student->full_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $student->program->program_name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900 dark:text-white">{{ $student->total_credits }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="text-sm font-bold
                            @if($student->gpa >= 3.5) text-emerald-600
                            @elseif($student->gpa >= 2.5) text-blue-600
                            @elseif($student->gpa >= 1.5) text-amber-600
                            @else text-red-600
                            @endif">{{ number_format($student->gpa, 2) }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
