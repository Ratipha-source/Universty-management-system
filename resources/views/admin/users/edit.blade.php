@extends('layouts.university')

@section('title', 'Edit User')
@section('page-header', 'Edit User')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <a href="{{ route('admin.users') }}">Users</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600">Edit</span>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.users.update', $user) }}" class="max-w-2xl">
    @csrf @method('PUT')
    @include('admin.users._form', ['user' => $user])
</form>
@endsection
