@extends('layouts.university')

@section('title', 'Create Academic Year')
@section('page-header', 'Create Academic Year')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <a href="{{ route('admin.academic-years') }}">Academic Years</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600">Create</span>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.academic-years.store') }}" class="max-w-2xl">
    @csrf
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">Academic Year Details</h3>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Year Name</label>
                <input type="text" name="year_name" value="{{ old('year_name') }}" placeholder="e.g. 2024-2025" required class="w-full rounded-xl border border-gray-200 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 transition-all">
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Start Date</label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" required class="w-full rounded-xl border border-gray-200 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">End Date</label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" required class="w-full rounded-xl border border-gray-200 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>
            </div>
            <div>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_current" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Set as current academic year</span>
                </label>
            </div>
        </div>
        <div class="p-6 border-t border-gray-100 dark:border-gray-700 flex space-x-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 text-white text-sm font-medium hover:from-indigo-600 hover:to-blue-700 shadow-lg shadow-indigo-500/30 transition-all">
                <i class="fas fa-save mr-2"></i> Create Academic Year
            </button>
            <a href="{{ route('admin.academic-years') }}" class="px-6 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">Cancel</a>
        </div>
    </div>
</form>
@endsection
