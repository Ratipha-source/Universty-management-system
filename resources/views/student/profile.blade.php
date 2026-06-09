@extends('layouts.university')

@section('title', 'My Profile')
@section('page-header', 'My Profile')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600 dark:text-indigo-400 font-medium">Profile</span>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1">
        <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
            <div class="p-6 text-center">
                <div class="w-24 h-24 mx-auto rounded-2xl bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center shadow-xl shadow-indigo-500/30">
                    <span class="text-3xl font-bold text-white">{{ substr($student->full_name, 0, 1) }}</span>
                </div>
                <h2 class="mt-4 text-xl font-bold text-gray-900 dark:text-white font-poppins">{{ $student->full_name }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $student->student_number }}</p>
                <span class="inline-flex items-center px-3 py-1 mt-2 rounded-full text-xs font-medium bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300">
                    <i class="fas fa-circle text-[6px] mr-1.5 text-indigo-500"></i>
                    {{ $student->status ? 'Active' : 'Inactive' }}
                </span>
            </div>
            <div class="border-t border-gray-100 dark:border-gray-700 p-4 space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Program</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $student->program->program_name ?? 'N/A' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Department</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $student->program->department->name ?? 'N/A' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Academic Year</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $student->academic_year }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Gender</span>
                    <span class="font-medium text-gray-900 dark:text-white capitalize">{{ $student->gender ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2">
        <form method="POST" action="{{ route('student.profile.update') }}" class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
            @csrf @method('PUT')
            <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">
                    <i class="fas fa-user-cog text-indigo-500 mr-2"></i>
                    Edit Profile
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" class="w-full rounded-xl border border-gray-200 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gender</label>
                        <select name="gender" class="w-full rounded-xl border border-gray-200 dark:border-gray-600 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-white px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 transition-all">
                            <option value="">Select Gender</option>
                            <option value="male" @if($student->gender === 'male') selected @endif>Male</option>
                            <option value="female" @if($student->gender === 'female') selected @endif>Female</option>
                            <option value="other" @if($student->gender === 'other') selected @endif>Other</option>
                        </select>
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                        <input type="email" value="{{ $student->email }}" disabled class="w-full rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 px-4 py-2.5 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Student Number</label>
                        <input type="text" value="{{ $student->student_number }}" disabled class="w-full rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 px-4 py-2.5 cursor-not-allowed font-mono">
                    </div>
                </div>
            </div>
            <div class="p-6 border-t border-gray-100 dark:border-gray-700">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 text-white text-sm font-medium hover:from-indigo-600 hover:to-blue-700 shadow-lg shadow-indigo-500/30 transition-all">
                    <i class="fas fa-save mr-2"></i> Update Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
