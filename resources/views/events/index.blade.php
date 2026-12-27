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
<body class="bg-slate-50 text-slate-900 min-h-screen antialiased">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
            <a href="{{ url('/') }}" class="text-xl font-bold text-indigo-600 tracking-tight">
                Campus Connect
            </a>
            <nav class="flex items-center gap-6 text-sm font-medium text-slate-600">
                <a href="{{ route('events.index') }}" class="text-indigo-600 font-semibold">Events</a>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">Upcoming Events</h1>
                <p class="mt-1 text-sm text-slate-600">Browse campus workshops, seminars, sports, and social events.</p>
            </div>
            <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-600/20">
                {{ $events->count() }} {{ Str::plural('Event', $events->count()) }}
            </span>
        </div>

        @if ($events->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <h2 class="text-lg font-semibold text-slate-900">No events found</h2>
                <p class="mt-1 text-sm text-slate-500">Check back later for upcoming campus events.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($events as $event)
                    <article class="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700">
                                    {{ $event->category }}
                                </span>
                                <time datetime="{{ $event->date }}" class="text-xs font-medium text-slate-500">
                                    {{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}
                                </time>
                            </div>

                            <h2 class="text-lg font-semibold text-slate-900 leading-snug">
                                {{ $event->title }}
                            </h2>

                            @if (!empty($event->description))
                                <p class="mt-2 text-sm text-slate-600 line-clamp-2">
                                    {{ $event->description }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-3 text-sm">
                            <div class="flex items-center text-slate-600 gap-2 min-w-0">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="truncate">{{ $event->location }}</span>
                            </div>

                            <a href="{{ route('events.show', $event) }}" class="shrink-0 font-semibold text-indigo-600 hover:text-indigo-500 transition-colors">
                                View Details &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </main>
</body>
</html>
