<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in - Campus Connect</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-white text-gray-900 min-h-screen antialiased">
    @include('partials.header')

    <main class="max-w-md mx-auto px-4 sm:px-6 py-10">
        <div class="bg-white rounded border border-gray-200 shadow-xs p-6 sm:p-8">
            <h1 class="text-xl font-bold text-gray-900">Student Log In</h1>
            <p class="mt-1 text-sm text-gray-600">Sign in to register for campus events.</p>

            @if (session('success'))
                <div class="mt-4 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-black focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-black focus:outline-none"
                    >
                </div>

                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-gray-300">
                    <label for="remember" class="ml-2 text-sm text-gray-700">Remember me</label>
                </div>

                <button
                    type="submit"
                    class="w-full rounded bg-black px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800 cursor-pointer"
                >
                    Log in
                </button>
            </form>

            <p class="mt-5 text-sm text-gray-600 text-center">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-blue-600 underline hover:text-blue-800">Register</a>
            </p>
        </div>
    </main>
</body>
</html>
