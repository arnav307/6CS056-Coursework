<div class="space-y-4">
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $event->title ?? '') }}"
            required
            class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-black focus:outline-none"
        >
        @error('title')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
            <input
                type="text"
                id="category"
                name="category"
                value="{{ old('category', $event->category ?? '') }}"
                required
                placeholder="e.g. Workshop, Tech, Sports"
                class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-black focus:outline-none"
            >
            @error('category')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="capacity" class="block text-sm font-medium text-gray-700">Capacity</label>
            <input
                type="number"
                id="capacity"
                name="capacity"
                min="1"
                value="{{ old('capacity', $event->capacity ?? '') }}"
                required
                class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-black focus:outline-none"
            >
            @error('capacity')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="date" class="block text-sm font-medium text-gray-700">Date</label>
            <input
                type="date"
                id="date"
                name="date"
                value="{{ old('date', isset($event) ? \Carbon\Carbon::parse($event->date)->format('Y-m-d') : '') }}"
                required
                class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-black focus:outline-none"
            >
            @error('date')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="time" class="block text-sm font-medium text-gray-700">Time</label>
            <input
                type="time"
                id="time"
                name="time"
                value="{{ old('time', isset($event) ? \Carbon\Carbon::parse($event->time)->format('H:i') : '') }}"
                required
                class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-black focus:outline-none"
            >
            @error('time')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="location" class="block text-sm font-medium text-gray-700">Location</label>
        <input
            type="text"
            id="location"
            name="location"
            value="{{ old('location', $event->location ?? '') }}"
            required
            class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-black focus:outline-none"
        >
        @error('location')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
        <textarea
            id="description"
            name="description"
            rows="4"
            required
            class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-black focus:outline-none"
        >{{ old('description', $event->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
