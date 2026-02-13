@extends('layouts.guest')

@section('title', 'Timeline – ' . config('app.name', 'Mini Tweet'))

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
        <div class="rounded-lg bg-indigo-50 dark:bg-indigo-900/20 text-indigo-800 dark:text-indigo-200 px-4 py-3 text-sm">
            You're viewing the public timeline. <a href="{{ route('login') }}" class="font-medium underline">Log in</a> or <a href="{{ route('register') }}" class="font-medium underline">Register</a> to post, edit, and delete your own tweets.
        </div>
    </div>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight px-2">Timeline</h2>

            <div class="space-y-4">
                @forelse ($tweets as $tweet)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <div class="flex-1">
                                <span class="font-semibold">{{ $tweet->user->name }}</span>
                                <span class="text-sm text-gray-500 dark:text-gray-400 ml-2">
                                    {{ $tweet->created_at->diffForHumans() }}
                                </span>
                                <p class="mt-2">{{ $tweet->body }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-center text-gray-500 dark:text-gray-400">
                        No tweets yet. <a href="{{ route('register') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">Register</a> to be the first to post!
                    </div>
                @endforelse
            </div>

            {{ $tweets->links() }}
        </div>
    </div>
@endsection
