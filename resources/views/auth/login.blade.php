<x-guest-layout>
<div class="min-h-screen flex items-center justify-center bg-zinc-50 p-4">

    <div class="w-full max-w-md bg-white p-8 rounded-3xl shadow-xl shadow-zinc-200/50 border border-zinc-100">

        <!-- Logo -->
        <div class="text-center mb-8">

            <div class="w-16 h-16 bg-zinc-900 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-zinc-900/20 text-white">
                <i data-lucide="calendar" class="w-8 h-8"></i>
            </div>

            <h1 class="text-2xl font-bold text-zinc-900">LabBook</h1>
            <p class="text-zinc-500 mt-1 text-sm">
                Sign in to book your laboratory
            </p>
        </div>

        <!-- Status -->
        @if (session('status'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-50 text-emerald-700 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-zinc-700 mb-1">
                    Email or Username
                </label>

                <input type="text"
                    name="login"
                    value="{{ old('login') }}"
                    autofocus
                    class="w-full px-4 py-2.5 bg-white border border-zinc-200 rounded-xl
                           focus:outline-none focus:ring-2 focus:ring-zinc-900/10
                           focus:border-zinc-900 transition text-sm
                           @error('login') border-red-500 @enderror"
                    placeholder="Enter your email or username">

                <x-input-error :messages="$errors->get('login')" class="mt-2 text-sm" />
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-zinc-700 mb-1">
                    Password
                </label>

                <div class="relative">
                    <input type="password"
                        name="password"
                        autocomplete="current-password"
                        class="w-full px-4 py-2.5 bg-white border border-zinc-200 rounded-xl
                               focus:outline-none focus:ring-2 focus:ring-zinc-900/10
                               focus:border-zinc-900 transition text-sm
                               @error('password') border-red-500 @enderror"
                        placeholder="••••••••">

                </div>

                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm" />
            </div>

            <!-- Remember + Forgot -->
            <div class="flex items-center justify-between text-sm">

                <label class="flex items-center gap-2 text-zinc-600 cursor-pointer">
                    <input type="checkbox"
                        name="remember"
                        class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                    Remember me
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-zinc-900 font-medium hover:underline">
                        Forgot password?
                    </a>
                @endif

            </div>

            <!-- Button -->
            <button type="submit"
                class="w-full py-3 bg-zinc-900 text-white rounded-xl font-medium
                       hover:bg-zinc-800 transition active:scale-95">
                Sign In
            </button>

        </form>

        <!-- Register -->
        <p class="text-center mt-6 text-sm text-zinc-600">
            New on our platform?
            <a href="{{ route('register') }}"
               class="text-zinc-900 font-medium hover:underline">
                Create an account
            </a>
        </p>

    </div>

</div>
</x-guest-layout>