<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Events - Campus Connect</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-white text-gray-900 min-h-screen antialiased">
    @include('partials.header')

    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Manage Events</h1>
                <p class="mt-1 text-sm text-gray-600">Create, edit, and remove campus events.</p>
            </div>

            <a
                href="{{ route('admin.events.create') }}"
                class="rounded bg-black px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800"
            >
                + Add Event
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

        @if ($events->isEmpty())
            <div class="rounded border border-dashed border-gray-300 bg-white p-10 text-center">
                <h2 class="text-base font-semibold text-gray-900">No events yet</h2>
                <p class="mt-1 text-sm text-gray-500">Get started by creating the first campus event.</p>
                <div class="mt-4">
                    <a
                        href="{{ route('admin.events.create') }}"
                        class="inline-block rounded bg-black px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800"
                    >
                        Add Event
                    </a>
                </div>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($events as $event)
                    <article class="bg-white rounded border border-gray-200 shadow-xs p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h2 class="text-base font-bold text-gray-900">
                                    <a href="{{ route('events.show', $event) }}" class="hover:underline">
                                        {{ $event->title }}
                                    </a>
                                </h2>
                                <span class="inline-flex items-center rounded border border-gray-200 bg-gray-50 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                                    {{ $event->category }}
                                </span>
                            </div>

                            <p class="mt-1 text-xs text-gray-500">
                                {{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}
                                at {{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}
                                | {{ $event->location }}
                                | {{ $event->registered_count }} / {{ $event->capacity }} registered
                            </p>
                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            <a
                                href="{{ route('admin.events.edit', $event) }}"
                                class="rounded border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                            >
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.events.destroy', $event) }}"
                                onsubmit="return confirm('Are you sure you want to delete this event?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="rounded border border-red-300 bg-red-50 px-3.5 py-2 text-sm font-medium text-red-700 hover:bg-red-100 cursor-pointer"
                                >
                                    Delete
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </main>
</body>
</html>
