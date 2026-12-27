<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Events - Campus Connect</title>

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

    <main class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Upcoming Events</h1>
            <p class="mt-1 text-sm text-gray-600">Workshops, seminars, sports and social events on campus.</p>
        </div>

        @if ($events->isEmpty())
            <div class="rounded border border-dashed border-gray-300 bg-white p-10 text-center">
                <h2 class="text-base font-semibold text-gray-900">No events found</h2>
                <p class="mt-1 text-sm text-gray-500">Check back later for upcoming campus events.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach ($events as $event)
                    <article class="bg-white rounded border border-gray-200 shadow-xs p-5 flex flex-col justify-between">
                        <div>
                            <p class="text-xs text-gray-500">
                                <time datetime="{{ $event->date }}">
                                    {{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}
                                </time>
                                <span> | {{ $event->category }}</span>
                            </p>

                            <h2 class="mt-1 text-base font-bold text-gray-900 leading-snug">
                                {{ $event->title }}
                            </h2>

                            @if (!empty($event->description))
                                <p class="mt-1.5 text-sm text-gray-700 leading-snug line-clamp-2">
                                    {{ $event->description }}
                                </p>
                            @endif

                            <p class="mt-3 text-sm text-gray-800">
                                <span class="font-semibold">Where:</span> {{ $event->location }}
                            </p>
                        </div>

                        <div class="mt-3">
                            <a href="{{ route('events.show', $event) }}" class="text-sm text-blue-600 underline hover:text-blue-800">
                                View details
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </main>
</body>
</html>
