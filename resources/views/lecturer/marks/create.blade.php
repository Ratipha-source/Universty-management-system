@extends('layouts.university')

@section('title', 'Record Marks - ' . $course->course_name)
@section('page-header', 'Record Marks: ' . $course->course_name)
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <a href="{{ route('lecturer.marks') }}" class="hover:text-indigo-600">Marks</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600 dark:text-indigo-400 font-medium">{{ $course->course_code }}</span>
@endsection

@section('content')
<form method="POST" action="{{ route('lecturer.marks.store', $course) }}">
    @csrf
    <input type="hidden" name="academic_year_id" value="{{ $academicYear->id ?? '' }}">
    <input type="hidden" name="semester" value="{{ $course->semester }}">

    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">
                        <i class="fas fa-users text-indigo-500 mr-2"></i>
                        Enrolled Students ({{ $registrations->count() }})
                    </h3>
                    @if($academicYear)
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        {{ $academicYear->year_name }} · {{ $course->semester }}
                    </p>
                    @endif
                </div>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 text-white text-sm font-medium hover:from-indigo-600 hover:to-blue-700 shadow-lg shadow-indigo-500/30 hover:shadow-xl transition-all duration-300">
                    <i class="fas fa-save mr-2"></i> Save All Marks
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800/50">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Student #</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Marks (0-100)</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Grade Preview</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                    @foreach($registrations as $index => $reg)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-100 to-blue-100 dark:from-indigo-900/30 dark:to-blue-900/30 flex items-center justify-center">
                                    <i class="fas fa-user text-indigo-500 text-xs"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $reg->student->full_name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400 font-mono">{{ $reg->student->student_number }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <input type="number" 
                                   name="marks[{{ $reg->id }}]" 
                                   min="0" max="100" step="0.5"
                                   value="{{ old('marks.' . $reg->id, $reg->academicRecord?->marks) }}"
                                   class="w-24 text-center rounded-lg border border-gray-200 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white text-sm font-medium focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all @error('marks.' . $reg->id) border-red-500 @enderror"
                                   x-on:input.debounce="
                                        let val = parseFloat($el.value);
                                        let gradeSpan = $el.closest('tr').querySelector('.grade-preview');
                                        if (val >= 80) gradeSpan.textContent = 'A (4.0)';
                                        else if (val >= 75) gradeSpan.textContent = 'B+ (3.5)';
                                        else if (val >= 70) gradeSpan.textContent = 'B (3.0)';
                                        else if (val >= 65) gradeSpan.textContent = 'C+ (2.5)';
                                        else if (val >= 60) gradeSpan.textContent = 'C (2.0)';
                                        else if (val >= 55) gradeSpan.textContent = 'D+ (1.5)';
                                        else if (val >= 50) gradeSpan.textContent = 'D (1.0)';
                                        else if (val >= 0) gradeSpan.textContent = 'F (0.0)';
                                        else gradeSpan.textContent = '-';
                                   "
                                   placeholder="Marks">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="grade-preview inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold text-gray-500 dark:text-gray-400 bg-gray-50 dark:bg-gray-800/50">
                                {{ $reg->academicRecord?->grade ? $reg->academicRecord->grade . ' (' . number_format($reg->academicRecord->grade_point, 1) . ')' : '-' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center">
            <p class="text-sm text-gray-500 dark:text-gray-400">Enter marks for each student (0-100)</p>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 text-white text-sm font-medium hover:from-indigo-600 hover:to-blue-700 shadow-lg shadow-indigo-500/30 transition-all">
                <i class="fas fa-save mr-2"></i> Save All Marks
            </button>
        </div>
    </div>
</form>
@endsection
