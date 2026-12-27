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

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-6">
            <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 hover:text-indigo-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Events
            </a>
        </div>

        <article class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/20">
                        {{ $event->category }}
                    </span>
                    <span class="text-sm font-medium text-slate-500">
                        Capacity: {{ $event->capacity }} {{ Str::plural('attendee', $event->capacity) }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                    {{ $event->title }}
                </h1>

                <p class="mt-4 text-base leading-relaxed text-slate-700 whitespace-pre-line">
                    {{ $event->description }}
                </p>

                <dl class="mt-8 pt-6 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-indigo-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Date</dt>
                            <dd class="mt-0.5 text-sm font-medium text-slate-900">
                                {{ \Carbon\Carbon::parse($event->date)->format('l, M d, Y') }}
                            </dd>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-indigo-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Time</dt>
                            <dd class="mt-0.5 text-sm font-medium text-slate-900">
                                {{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}
                            </dd>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-indigo-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Location</dt>
                            <dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $event->location }}</dd>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-indigo-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Capacity</dt>
                            <dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $event->capacity }}</dd>
                        </div>
                    </div>
                </dl>
            </div>
        </article>
    </main>
</body>
</html>
