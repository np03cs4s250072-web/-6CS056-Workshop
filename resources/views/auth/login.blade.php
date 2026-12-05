<x-layouts.app title="Login">
    <h1>Login</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <x-form-input name="email" label="Email" type="email" required autofocus />
        <x-form-input name="password" label="Password" type="password" required />

        <button type="submit" class="btn">Log In</button>
    </form>

    <p><a href="{{ route('register') }}">Need an account? Register</a></p>
</x-layouts.app>
