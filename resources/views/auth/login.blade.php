<x-layouts.app title="Login">
    <div class="flex flex-1 items-center justify-center">
        <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white shadow-sm p-6 sm:p-8">
            <h1 class="text-center text-2xl font-bold text-gray-900">Login</h1>
            <p class="mt-1 mb-6 text-center text-sm text-gray-500">Log in to manage courses and students.</p>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <x-form-input name="email" label="Email" type="email" required autofocus />
                <x-form-input name="password" label="Password" type="password" required />

                <x-button type="submit" class="w-full">Log In</x-button>
            </form>

            <p class="mt-6 text-center text-sm">
                <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">Need an account? Register</a>
            </p>
        </div>
    </div>
</x-layouts.app>
