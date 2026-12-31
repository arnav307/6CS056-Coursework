<header class="bg-black text-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3.5 flex items-center justify-between">
        <a href="{{ route('events.index') }}" class="text-lg font-bold tracking-tight">
            Campus Connect
        </a>

        <nav class="flex items-center gap-4 text-sm">
            <a href="{{ route('events.index') }}" class="text-gray-300 hover:text-white">
                Events
            </a>

            @auth
                @if (auth()->user()->isStudent())
                    <a href="{{ route('registrations.index') }}" class="text-gray-300 hover:text-white">
                        My Registrations
                    </a>
                @endif
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.events.index') }}" class="text-gray-300 hover:text-white">
                        Manage Events
                    </a>
                @endif
                <span class="text-gray-300">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-gray-300 hover:text-white underline cursor-pointer">
                        Log out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-gray-300 hover:text-white">
                    Log in
                </a>
                <a href="{{ route('register') }}" class="rounded bg-white px-3 py-1.5 text-xs font-semibold text-black hover:bg-gray-200">
                    Register
                </a>
            @endauth
        </nav>
    </div>
</header>
