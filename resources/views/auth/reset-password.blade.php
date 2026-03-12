<x-guest-layout>
<div class="min-h-screen flex items-center justify-center bg-zinc-50 p-4">

    <div class="w-full max-w-md bg-white p-8 rounded-3xl shadow-xl shadow-zinc-200/50 border border-zinc-100">

        <!-- Icon -->
        <div class="text-center mb-8">

            <div class="w-16 h-16 bg-zinc-900 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-zinc-900/20 text-white">
                <i data-lucide="key-round" class="w-8 h-8"></i>
            </div>

            <h1 class="text-2xl font-bold text-zinc-900">
                Reset Password
            </h1>

            <p class="text-zinc-500 mt-1 text-sm">
                Choose a new password for your account
            </p>

        </div>

        @if (session('status'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-50 text-emerald-700 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-zinc-700 mb-1">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $request->email) }}"
                    class="w-full px-4 py-2.5 border border-zinc-200 rounded-xl
                           focus:outline-none focus:ring-2 focus:ring-zinc-900/10
                           focus:border-zinc-900 text-sm
                           @error('email') border-red-500 @enderror"
                    placeholder="Enter your email"
                    required
                >

                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm"/>
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-zinc-700 mb-1">
                    New Password
                </label>

                <input
                    type="password"
                    name="password"
                    autocomplete="new-password"
                    class="w-full px-4 py-2.5 border border-zinc-200 rounded-xl
                           focus:outline-none focus:ring-2 focus:ring-zinc-900/10
                           focus:border-zinc-900 text-sm
                           @error('password') border-red-500 @enderror"
                    placeholder="Enter new password"
                >

                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm"/>
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-sm font-medium text-zinc-700 mb-1">
                    Confirm Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    autocomplete="new-password"
                    class="w-full px-4 py-2.5 border border-zinc-200 rounded-xl
                           focus:outline-none focus:ring-2 focus:ring-zinc-900/10
                           focus:border-zinc-900 text-sm
                           @error('password_confirmation') border-red-500 @enderror"
                    placeholder="Confirm new password"
                >

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm"/>
            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full py-3 bg-zinc-900 text-white rounded-xl font-medium
                       hover:bg-zinc-800 transition active:scale-95"
            >
                Reset Password
            </button>

        </form>

        <p class="text-center mt-6 text-sm text-zinc-600">
            <a href="{{ route('login') }}"
               class="flex items-center justify-center gap-1 text-zinc-900 font-medium hover:underline">

                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Back to login

            </a>
        </p>

    </div>

</div>
</x-guest-layout>