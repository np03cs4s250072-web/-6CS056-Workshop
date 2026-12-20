@php
    $link = 'rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white';
    $active = 'bg-gray-700 text-white';
    $inactive = 'text-gray-300';
@endphp

<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:max-w-6xl lg:px-8">
        <a href="{{ url('/') }}" class="text-xl font-bold whitespace-nowrap">Training Institute</a>

        <div class="flex min-w-0 flex-wrap items-center gap-2">
            @guest
                <a href="{{ route('register') }}"
                   class="{{ $link }} {{ request()->routeIs('register') ? $active : $inactive }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="{{ $link }} {{ request()->routeIs('login') ? $active : $inactive }}">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="{{ $link }} {{ request()->routeIs('courses.*') ? $active : $inactive }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="{{ $link }} {{ request()->routeIs('students.*') ? $active : $inactive }}">
                    Students
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="{{ $link }} {{ $inactive }} cursor-pointer">Log Out</button>
                </form>

                <span class="w-full truncate px-3 text-sm text-gray-400 md:order-first md:w-auto md:max-w-60">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            @endauth
        </div>
    </div>
</nav>
