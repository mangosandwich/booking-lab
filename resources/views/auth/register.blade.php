<x-guest-layout>
<div class="min-h-screen flex items-center justify-center bg-zinc-50 p-4">

    <div class="w-full max-w-md bg-white p-8 rounded-3xl shadow-xl shadow-zinc-200/50 border border-zinc-100">

        <!-- Logo -->
        <div class="text-center mb-8">

            <div class="w-16 h-16 bg-zinc-900 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-zinc-900/20 text-white">
                <i data-lucide="user-plus" class="w-8 h-8"></i>
            </div>

            <h1 class="text-2xl font-bold text-zinc-900">Create Account</h1>
            <p class="text-zinc-500 mt-1 text-sm">
                Input your data to register
            </p>
        </div>

        <!-- Status -->
        @if (session('status'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-50 text-emerald-700 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-zinc-700 mb-1">
                    Name
                </label>

                <input type="text"
                    name="name"
                    value="{{ old('name') }}"
                    autofocus
                    class="w-full px-4 py-2.5 border border-zinc-200 rounded-xl
                           focus:outline-none focus:ring-2 focus:ring-zinc-900/10
                           focus:border-zinc-900 text-sm
                           @error('name') border-red-500 @enderror"
                    placeholder="Enter your name">

                <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm"/>
            </div>

            <!-- Username -->
            <div>
                <label class="block text-sm font-medium text-zinc-700 mb-1">
                    Username
                </label>

                <input type="text"
                    name="username"
                    value="{{ old('username') }}"
                    class="w-full px-4 py-2.5 border border-zinc-200 rounded-xl
                           focus:outline-none focus:ring-2 focus:ring-zinc-900/10
                           focus:border-zinc-900 text-sm
                           @error('username') border-red-500 @enderror"
                    placeholder="Enter your username">

                <x-input-error :messages="$errors->get('username')" class="mt-2 text-sm"/>
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-zinc-700 mb-1">
                    Email
                </label>

                <input type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="w-full px-4 py-2.5 border border-zinc-200 rounded-xl
                           focus:outline-none focus:ring-2 focus:ring-zinc-900/10
                           focus:border-zinc-900 text-sm
                           @error('email') border-red-500 @enderror"
                    placeholder="Enter your email">

                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm"/>
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-zinc-700 mb-1">
                    Password
                </label>

                <input type="password"
                    name="password"
                    autocomplete="new-password"
                    class="w-full px-4 py-2.5 border border-zinc-200 rounded-xl
                           focus:outline-none focus:ring-2 focus:ring-zinc-900/10
                           focus:border-zinc-900 text-sm
                           @error('password') border-red-500 @enderror"
                    placeholder="••••••••">

                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm"/>
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-sm font-medium text-zinc-700 mb-1">
                    Confirm Password
                </label>

                <input type="password"
                    name="password_confirmation"
                    autocomplete="new-password"
                    class="w-full px-4 py-2.5 border border-zinc-200 rounded-xl
                           focus:outline-none focus:ring-2 focus:ring-zinc-900/10
                           focus:border-zinc-900 text-sm
                           @error('password_confirmation') border-red-500 @enderror"
                    placeholder="••••••••">

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm"/>
            </div>

            <!-- Button -->
            <button type="submit"
                class="w-full py-3 bg-zinc-900 text-white rounded-xl font-medium
                       hover:bg-zinc-800 transition active:scale-95">
                Sign Up
            </button>

        </form>

        <!-- Login -->
        <p class="text-center mt-6 text-sm text-zinc-600">
            Already have an account?
            <a href="{{ route('login') }}"
               class="text-zinc-900 font-medium hover:underline">
                Sign in instead
            </a>
        </p>

    </div>

</div>
</x-guest-layout>