<x-app-layout>
    <meta http-equiv="refresh" content="30">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Timeline
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Success message --}}
            @if (session('success'))
                <div class="rounded-lg bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Post a tweet form --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('tweets.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="body" class="block text-sm font-medium mb-1">What's happening?</label>
                            <textarea
                                name="body"
                                id="body"
                                rows="3"
                                maxlength="280"
                                class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Write your tweet..."
                                required
                            >{{ old('body') }}</textarea>
                            @error('body')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400"><span id="char-count">0</span> / 280</p>
                            <script>
                            document.querySelector('#body').addEventListener('input', function() {
                                document.querySelector('#char-count').textContent = this.value.length;
                            });
                            document.querySelector('#char-count').textContent = document.querySelector('#body').value.length;
                            </script>
                        </div>
                        <button
                            type="submit"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150"
                        >
                            Post Tweet
                        </button>
                    </form>
                </div>
            </div>

            {{-- Timeline: list of tweets --}}
            <div class="space-y-4">
                @forelse ($tweets as $tweet)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <a href="{{ route('users.show', $tweet->user) }}" class="font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                                    {{ $tweet->user->name }}
                                </a>
                                    <span class="text-sm text-gray-500 dark:text-gray-400 ml-2">
                                        {{ $tweet->created_at->diffForHumans() }}
                                    </span>
                                    <p class="mt-2">{{ $tweet->body }}</p>
                                </div>
                                @if(auth()->id() === $tweet->user_id)
                                    <div class="flex gap-2 ml-4">
                                        <a href="{{ route('tweets.edit', $tweet) }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">Edit</a>
                                        <form action="{{ route('tweets.destroy', $tweet) }}" method="POST" class="inline" onsubmit="return confirm('Delete this tweet?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm text-red-600 dark:text-red-400 hover:underline">Delete</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-center text-gray-500 dark:text-gray-400">
                        No tweets yet. Be the first to post!
                    </div>
                @endforelse
            </div>

            {{ $tweets->links() }}
        </div>
    </div>
</x-app-layout>
