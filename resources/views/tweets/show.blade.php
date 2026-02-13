<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Tweet
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ $tweet->user->name }} · {{ $tweet->created_at->format('M j, Y g:i A') }}
                    </p>
                    <p class="mt-2 text-lg">{{ $tweet->body }}</p>
                    @if(auth()->id() === $tweet->user_id)
                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('tweets.edit', $tweet) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">Edit</a>
                            <form action="{{ route('tweets.destroy', $tweet) }}" method="POST" class="inline" onsubmit="return confirm('Delete this tweet?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 dark:text-red-400 hover:underline">Delete</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
