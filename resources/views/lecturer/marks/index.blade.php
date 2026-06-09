@extends('layouts.university')

@section('title', 'Record Marks')
@section('page-header', 'Record Marks')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600 dark:text-indigo-400 font-medium">Marks</span>
@endsection

@section('content')
<div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
    <div class="p-6 border-b border-gray-100 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">
            <i class="fas fa-chart-line text-indigo-500 mr-2"></i>
            Select a Course to Record Marks
        </h3>
    </div>
    <div class="p-6">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($courses as $course)
                <a href="{{ route('lecturer.marks.create', $course) }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-5 border border-white/20 dark:border-gray-700/30 hover:shadow-lg hover:border-indigo-200 dark:hover:border-indigo-700 transition-all duration-300">
                    <div class="flex items-center space-x-3 mb-3">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-400 to-blue-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-book text-white"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $course->course_name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $course->course_code }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                        <span><i class="fas fa-users mr-1"></i> {{ $course->registrations_count ?? 0 }} students</span>
                        <span class="text-indigo-500 group-hover:translate-x-1 transition-transform">
                            Record <i class="fas fa-arrow-right ml-1"></i>
                        </span>
                    </div>
                </a>
            @empty
                <div class="col-span-full text-center py-8 text-gray-400">
                    <i class="fas fa-chart-line text-3xl mb-2"></i>
                    <p>No courses assigned</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

@if($records->isNotEmpty())
<div class="mt-6 backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
    <div class="p-6 border-b border-gray-100 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">
            <i class="fas fa-history text-indigo-500 mr-2"></i>
            Recently Recorded Marks
        </h3>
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
                            @if(in_array($record->grade, ['A', 'B+'])) bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700
                            @elseif(in_array($record->grade, ['B', 'C+'])) bg-blue-100 dark:bg-blue-900/30 text-blue-700
                            @elseif($record->grade === 'F') bg-red-100 dark:bg-red-900/30 text-red-700
                            @else bg-amber-100 dark:bg-amber-900/30 text-amber-700
                            @endif">
                            {{ $record->grade }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600 dark:text-gray-400">{{ $record->semester }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
