@extends('layouts.university')

@section('title', 'Reports')
@section('page-header', 'Reports & Analytics')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600 dark:text-indigo-400 font-medium">Reports</span>
@endsection

@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
    <a href="{{ route('reports.student-course') }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-user-graduate text-white text-lg"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">Student Course Report</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">View all student course registrations and enrollment details.</p>
    </a>

    <a href="{{ route('reports.enrollment') }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-clipboard-list text-white text-lg"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">Enrollment Report</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Enrollment statistics by course, program, and department.</p>
    </a>

    <a href="{{ route('reports.academic-performance') }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-chart-line text-white text-lg"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">Academic Performance</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">View academic performance of all students with marks and grades.</p>
    </a>

    <a href="{{ route('reports.gpa') }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-star text-white text-lg"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">GPA Report</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Student GPA rankings and academic performance summaries.</p>
    </a>

    <a href="{{ route('reports.lecturer-workload') }}" class="group backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-pink-400 to-pink-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-chalkboard-teacher text-white text-lg"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">Lecturer Workload</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Lecturer assignments, courses taught, and student counts.</p>
    </a>

    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl p-6 border border-white/20 dark:border-gray-700/30 shadow-xl">
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center mb-4">
            <i class="fas fa-download text-white text-lg"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">Export Options</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Export reports in PDF or CSV format.</p>
        <div class="mt-4 space-y-2">
            <a href="{{ route('reports.export.csv', 'students') }}" class="block text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800">
                <i class="fas fa-file-csv mr-2"></i> Export Students CSV
            </a>
            <a href="{{ route('reports.export.csv', 'enrollments') }}" class="block text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800">
                <i class="fas fa-file-csv mr-2"></i> Export Enrollments CSV
            </a>
            <a href="{{ route('reports.export.student-course-pdf') }}" class="block text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800">
                <i class="fas fa-file-pdf mr-2"></i> Export Student Course PDF
            </a>
            <a href="{{ route('reports.export.enrollment-pdf') }}" class="block text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800">
                <i class="fas fa-file-pdf mr-2"></i> Export Enrollment PDF
            </a>
        </div>
    </div>
</div>
@endsection
