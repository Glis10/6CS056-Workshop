<x-layouts.app title="User Login">
    <div class="my-auto max-w-md mx-auto w-full rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="text-center text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">User Login</h1>

        <form class="mt-6 space-y-5" action="{{ route('users.login.submit') }}" method="POST">
            @csrf

            <x-form-input name="email" label="Email" type="email" required />
            <x-form-input name="password" label="Password" type="password" minlength="8" pattern=".*[^A-Za-z0-9\s].*" required />

            <button type="submit" class="w-full inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-blue-800">Login</button>
            <a href="{{ route('users.register') }}" class="block text-center text-sm font-medium text-blue-700 hover:text-blue-800 hover:underline">
                Don't have an account? Register
            </a>
        </form>
    </div>
</x-layouts.app>
