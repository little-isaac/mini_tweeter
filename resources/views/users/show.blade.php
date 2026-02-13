<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Profile
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Profile card --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-xl font-bold">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $user->email }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">{{ $user->tweets_count }} tweet(s)</p>
                </div>
            </div>

            {{-- User's tweets --}}
            <div class="space-y-4">
                <h4 class="font-semibold text-gray-700 dark:text-gray-300">Tweets</h4>
                @forelse ($tweets as $tweet)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $tweet->created_at->diffForHumans() }}</p>
                            <p class="mt-2">{{ $tweet->body }}</p>
                            <a href="{{ route('tweets.show', $tweet) }}" class="inline-block mt-2 text-sm text-indigo-600 dark:text-indigo-400 hover:underline">View tweet</a>
                        </div>
                    </div>
                @empty
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-center text-gray-500 dark:text-gray-400">
                        No tweets yet.
                    </div>
                @endforelse
            </div>

            {{ $tweets->links() }}
        </div>
    </div>
</x-app-layout>
