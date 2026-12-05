<x-layouts.app title="Register">
    <h1>Register</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <x-form-input name="name" label="Name" type="text" required autofocus />
        <x-form-input name="email" label="Email" type="email" required />
        <x-form-input name="password" label="Password" type="password" required />
        <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />

        <button type="submit" class="btn">Register</button>
    </form>

    <p><a href="{{ route('login') }}">Already have an account? Log in</a></p>
</x-layouts.app>
