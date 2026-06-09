@extends('layouts.university')

@section('title', 'Notifications')
@section('page-header', 'Notifications')
@section('breadcrumbs')
    <i class="fas fa-home mr-1"></i> <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
    <i class="fas fa-chevron-right mx-2 text-[10px]"></i>
    <span class="text-indigo-600 dark:text-indigo-400 font-medium">Notifications</span>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-4 gap-5 mb-6">
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 shadow-lg">
        <p class="text-2xl font-bold text-indigo-500">{{ $notifications->total() }}</p>
        <p class="text-xs text-gray-500">Total</p>
    </div>
    <div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-xl p-4 border border-white/20 dark:border-gray-700/30 shadow-lg">
        <p class="text-2xl font-bold text-amber-500">{{ $notifications->where('is_read', false)->count() }}</p>
        <p class="text-xs text-gray-500">Unread</p>
    </div>
</div>

<div class="backdrop-blur-xl bg-white/80 dark:bg-gray-800/80 rounded-2xl border border-white/20 dark:border-gray-700/30 shadow-xl overflow-hidden">
    <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white font-poppins">
            <i class="fas fa-bell text-indigo-500 mr-2"></i>
            All Notifications
        </h3>
        <form method="POST" action="{{ route('notifications.mark-all-read') }}">
            @csrf
            <button type="submit" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 font-medium">
                <i class="fas fa-check-double mr-1"></i> Mark All Read
            </button>
        </form>
    </div>
    <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
        @forelse($notifications as $notif)
        <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors @if(!$notif->is_read) bg-indigo-50/50 dark:bg-indigo-900/10 @endif">
            <div class="flex items-start space-x-3">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-br 
                    @if($notif->type === 'success') from-green-400 to-emerald-500
                    @elseif($notif->type === 'error') from-red-400 to-rose-500
                    @elseif($notif->type === 'warning') from-amber-400 to-orange-500
                    @else from-indigo-400 to-blue-500
                    @endif flex items-center justify-center flex-shrink-0">
                    <i class="fas 
                        @if($notif->type === 'success') fa-check-circle
                        @elseif($notif->type === 'error') fa-times-circle
                        @elseif($notif->type === 'warning') fa-exclamation-triangle
                        @else fa-info-circle
                        @endif text-white"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $notif->title }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $notif->message }}</p>
                        </div>
                        <div class="flex items-center space-x-2 flex-shrink-0">
                            <span class="text-xs text-gray-400">{{ $notif->created_at->diffForHumans() }}</span>
                            @if(!$notif->is_read)
                                <form method="POST" action="{{ route('student.notifications.read', $notif) }}">
                                    @csrf
                                    <button type="submit" class="text-xs text-indigo-500 hover:text-indigo-700 font-medium">Mark Read</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="p-12 text-center text-gray-400">
            <i class="fas fa-inbox text-4xl mb-3"></i>
            <p class="text-sm">No notifications yet</p>
        </div>
        @endforelse
    </div>
    @if($notifications->hasPages())
    <div class="p-6 border-t border-gray-100 dark:border-gray-700">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
