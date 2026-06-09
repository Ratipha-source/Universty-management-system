@extends('layouts.university')

@section('title', 'Edit Program')
@section('page-header', 'Edit Program')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <a href="{{ route('admin.programs') }}">Programs</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600">Edit</span>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.programs.update', $program) }}" class="max-w-2xl">
    @csrf @method('PUT')
    @include('admin.programs._form')
</form>
@endsection
