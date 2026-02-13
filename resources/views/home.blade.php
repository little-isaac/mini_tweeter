<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home – {{ config('app.name', 'Mini Tweet') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600 dark:text-gray-400">Logged in as <strong>{{ auth()->user()->name }}</strong></span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">Log out</button>
                </form>
            </div>
            @if (session('success'))
                <div class="rounded-lg bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif
            <div class="rounded-lg bg-white dark:bg-gray-800 shadow p-6">
                <h2 class="text-xl font-semibold">Welcome</h2>
                <p class="mt-2 text-gray-600 dark:text-gray-400">You're logged in. We'll add Change Password in the next step and the timeline later.</p>
                <p class="mt-2 text-sm">
                    <a href="{{ route('password.change') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">Change Password</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
