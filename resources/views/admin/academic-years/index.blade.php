@extends('layouts.university')

@section('title', 'Academic Years')
@section('page-header', 'Academic Years')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600">Academic Years</span>
@endsection

@section('content')
<div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
    <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
        <p class="text-sm text-gray-500">{{ $academicYears->total() }} academic years</p>
        <a href="{{ route('admin.academic-years.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 text-white text-sm font-medium hover:from-indigo-600 hover:to-blue-700 shadow-lg shadow-indigo-500/30 transition-all">
            <i class="fas fa-plus mr-2"></i> Add Academic Year
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800/50">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Year</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Start Date</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">End Date</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Current</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @foreach($academicYears as $year)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $year->year_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $year->start_date->format('M d, Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $year->end_date->format('M d, Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @if($year->is_current)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700">
                            <i class="fas fa-check-circle mr-1"></i> Current
                        </span>
                        @else
                        <span class="text-xs text-gray-400">No</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <a href="{{ route('admin.academic-years.edit', $year) }}" class="px-3 py-1.5 text-xs rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 hover:bg-indigo-100 transition-colors">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($academicYears->hasPages())
    <div class="p-6 border-t border-gray-100 dark:border-gray-700">{{ $academicYears->links() }}</div>
    @endif
</div>
@endsection
