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
    @include('partials.header')

    <main class="max-w-3xl mx-auto px-4 sm:px-6 py-8">
        <div class="mb-6">
            <a href="{{ route('events.index') }}" class="text-sm text-blue-600 underline hover:text-blue-800">
                &lt; Back to events
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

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
                    <dd class="inline">
                        {{ $event->capacity }} {{ Str::plural('attendee', $event->capacity) }}
                        ({{ max(0, $event->capacity - $registeredCount) }} {{ Str::plural('spot', max(0, $event->capacity - $registeredCount)) }} remaining)
                    </dd>
                </div>
            </dl>

            <div class="mt-6 pt-5 border-t border-gray-200">
                @auth
                    @if (!auth()->user()->isStudent())
                        <div class="inline-flex items-center rounded border border-gray-300 bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700">
                            Only student accounts can register for events.
                        </div>
                    @elseif ($isRegistered)
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="inline-flex items-center rounded border border-green-200 bg-green-50 px-4 py-2 text-sm font-medium text-green-800">
                                You are registered for this event. (Status: {{ ucfirst($registration->status) }})
                            </div>

                            <form method="POST" action="{{ route('registrations.destroy', $registration) }}">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="redirect_to" value="event">
                                <button
                                    type="submit"
                                    class="rounded border border-red-300 bg-red-50 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-100 cursor-pointer"
                                >
                                    Cancel Registration
                                </button>
                            </form>

                            <a href="{{ route('registrations.index') }}" class="text-sm text-blue-600 underline hover:text-blue-800">
                                Manage Registrations
                            </a>
                        </div>
                    @elseif ($registeredCount >= $event->capacity)
                        <div class="inline-flex items-center rounded border border-gray-300 bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700">
                            This event is at full capacity.
                        </div>
                    @else
                        <form method="POST" action="{{ route('events.register', $event) }}">
                            @csrf
                            <button
                                type="submit"
                                class="rounded bg-black px-5 py-2.5 text-sm font-semibold text-white hover:bg-gray-800 cursor-pointer"
                            >
                                Register for Event
                            </button>
                        </form>
                    @endif
                @else
                    <p class="text-sm text-gray-700">
                        Please
                        <a href="{{ route('login') }}" class="text-blue-600 underline hover:text-blue-800">log in</a>
                        or
                        <a href="{{ route('register') }}" class="text-blue-600 underline hover:text-blue-800">register</a>
                        to sign up for this event.
                    </p>
                @endauth
            </div>
        </article>
    </main>
</body>
</html>
