@extends('layouts.university')

@section('title', 'My Timetable')
@section('page-header', 'My Timetable')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600 dark:text-indigo-400 font-medium">Timetable</span>
@endsection

@section('content')
@php
    $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
    $dayLabels = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
@endphp

@if($timetables->isEmpty())
<div class="text-center py-12">
    <div class="w-20 h-20 mx-auto rounded-2xl bg-gradient-to-br from-indigo-100 to-blue-100 dark:from-indigo-900/30 dark:to-blue-900/30 flex items-center justify-center mb-4">
        <i class="fas fa-calendar-alt text-3xl text-indigo-400"></i>
    </div>
    <h3 class="text-lg font-medium text-gray-900 dark:text-white">No Timetable Available</h3>
    <p class="text-sm text-gray-500 dark:text-gray-400">Your course timetable hasn't been set up yet.</p>
</div>
@else
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($timetables as $timetable)
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-indigo-500 to-blue-600">
            <div class="flex items-center justify-between text-white">
                <span class="text-sm font-medium capitalize">{{ $timetable->day_of_week }}</span>
                <span class="text-xs opacity-80">{{ $timetable->course->course_code }}</span>
            </div>
            <p class="text-lg font-bold text-white mt-1 font-poppins">
                {{ \Carbon\Carbon::parse($timetable->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($timetable->end_time)->format('H:i') }}
            </p>
        </div>
        <div class="p-4 space-y-2">
            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $timetable->course->course_name }}</p>
            <div class="flex items-center text-xs text-gray-500 dark:text-gray-400 space-x-3">
                <span><i class="fas fa-user-tie mr-1"></i> {{ $timetable->lecturer->full_name }}</span>
                @if($timetable->room)
                <span><i class="fas fa-door-open mr-1"></i> {{ $timetable->room }}</span>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
