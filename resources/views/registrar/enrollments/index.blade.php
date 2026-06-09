@extends('layouts.university')

@section('title', 'Manage Enrollments')
@section('page-header', 'Manage Enrollments')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600 dark:text-indigo-400 font-medium">Enrollments</span>
@endsection

@section('content')
@php
    $stats = \App\Models\Registration::selectRaw('status, COUNT(*) as total')
        ->groupBy('status')
        ->pluck('total', 'status');
@endphp
<div class="grid grid-cols-1 lg:grid-cols-4 gap-5 mb-6">
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 shadow-lg">
        <p class="text-2xl font-bold text-amber-500">{{ $stats['pending'] ?? 0 }}</p>
        <p class="text-xs text-gray-500 dark:text-gray-400">Pending</p>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 shadow-lg">
        <p class="text-2xl font-bold text-emerald-500">{{ $stats['approved'] ?? 0 }}</p>
        <p class="text-xs text-gray-500 dark:text-gray-400">Approved</p>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 shadow-lg">
        <p class="text-2xl font-bold text-red-500">{{ $stats['rejected'] ?? 0 }}</p>
        <p class="text-xs text-gray-500 dark:text-gray-400">Rejected</p>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 shadow-lg">
        <p class="text-2xl font-bold text-gray-500">{{ $stats['dropped'] ?? 0 }}</p>
        <p class="text-xs text-gray-500 dark:text-gray-400">Dropped</p>
    </div>
</div>

<div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
    <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
        <p class="text-sm text-gray-500 dark:text-gray-400">All enrollment records</p>
        <a href="{{ route('registrar.enrollments.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 text-white text-sm font-medium hover:from-indigo-600 hover:to-blue-700 shadow-lg shadow-indigo-500/30 transition-all">
            <i class="fas fa-plus mr-2"></i> New Enrollment
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800/50">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Course</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Semester</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @foreach($registrations as $reg)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $reg->student->full_name }}</div>
                        <div class="text-xs text-gray-500">{{ $reg->student->student_number }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $reg->course->course_code }} - {{ $reg->course->course_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900 dark:text-white">{{ $reg->semester }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600 dark:text-gray-400">{{ $reg->registration_date->format('M d, Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium
                            @if($reg->status === 'approved') bg-green-100 dark:bg-green-900/30 text-green-700
                            @elseif($reg->status === 'pending') bg-amber-100 dark:bg-amber-900/30 text-amber-700
                            @elseif($reg->status === 'rejected') bg-red-100 dark:bg-red-900/30 text-red-700
                            @else bg-gray-100 dark:bg-gray-700 text-gray-600
                            @endif">
                            {{ ucfirst($reg->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        @if($reg->status === 'pending')
                        <form method="POST" action="{{ route('registrar.enrollments.approve', $reg) }}" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 text-xs rounded-lg bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 hover:bg-emerald-100 transition-colors">
                                <i class="fas fa-check mr-1"></i> Approve
                            </button>
                        </form>
                        <form method="POST" action="{{ route('registrar.enrollments.reject', $reg) }}" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 text-xs rounded-lg bg-red-50 dark:bg-red-900/30 text-red-600 hover:bg-red-100 transition-colors">
                                <i class="fas fa-times mr-1"></i> Reject
                            </button>
                        </form>
                        @else
                        <form method="POST" action="{{ route('registrar.enrollments.drop', $reg) }}" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 text-xs rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-600 hover:bg-gray-100 transition-colors" onclick="return confirm('Drop this enrollment?')">
                                <i class="fas fa-times mr-1"></i> Drop
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($registrations->hasPages())
    <div class="p-6 border-t border-gray-100 dark:border-gray-700">{{ $registrations->links() }}</div>
    @endif
</div>
@endsection
