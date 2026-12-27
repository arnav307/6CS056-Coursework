<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event->title }} - Campus Connect</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-white text-gray-900 min-h-screen antialiased">
    <header class="bg-black text-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3.5 flex items-center justify-between">
            <a href="{{ route('events.index') }}" class="text-lg font-bold tracking-tight">
                Campus Connect
            </a>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 sm:px-6 py-8">
        <div class="mb-6">
            <a href="{{ route('events.index') }}" class="text-sm text-blue-600 underline hover:text-blue-800">
                &lt; Back to events
            </a>
        </div>

        <article class="bg-white rounded border border-gray-200 shadow-xs p-6 sm:p-8">
            <p class="text-xs text-gray-500">
                {{ $event->category }}
            </p>

            <h1 class="mt-2 text-2xl font-bold text-gray-900 leading-snug">
                {{ $event->title }}
            </h1>

            <p class="mt-3 text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                {{ $event->description }}
            </p>

            <dl class="mt-6 pt-5 border-t border-gray-200 space-y-2.5 text-sm text-gray-800">
                <div>
                    <dt class="inline font-semibold">Date:</dt>
                    <dd class="inline">{{ \Carbon\Carbon::parse($event->date)->format('l, M d, Y') }}</dd>
                </div>

                <div>
                    <dt class="inline font-semibold">Time:</dt>
                    <dd class="inline">{{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}</dd>
                </div>

                <div>
                    <dt class="inline font-semibold">Location:</dt>
                    <dd class="inline">{{ $event->location }}</dd>
                </div>

                <div>
                    <dt class="inline font-semibold">Capacity:</dt>
                    <dd class="inline">{{ $event->capacity }} {{ Str::plural('attendee', $event->capacity) }}</dd>
                </div>
            </dl>
        </article>
    </main>
</body>
</html>
