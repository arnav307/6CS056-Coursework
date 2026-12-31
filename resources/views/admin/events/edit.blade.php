<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Event - Campus Connect</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-white text-gray-900 min-h-screen antialiased">
    @include('partials.header')

    <main class="max-w-2xl mx-auto px-4 sm:px-6 py-8">
        <div class="mb-6">
            <a href="{{ route('admin.events.index') }}" class="text-sm text-blue-600 underline hover:text-blue-800">
                &lt; Back to manage events
            </a>
        </div>

        <div class="bg-white rounded border border-gray-200 shadow-xs p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Event</h1>

            <form method="POST" action="{{ route('admin.events.update', $event) }}">
                @csrf
                @method('PUT')

                @include('admin.events._form', ['event' => $event])

                <div class="mt-6 flex items-center gap-3">
                    <button
                        type="submit"
                        class="rounded bg-black px-5 py-2.5 text-sm font-semibold text-white hover:bg-gray-800 cursor-pointer"
                    >
                        Save Changes
                    </button>
                    <a
                        href="{{ route('admin.events.index') }}"
                        class="rounded border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
