<x-guest-layout>
<div class="min-h-screen flex items-center justify-center bg-zinc-50 p-4">

    <div class="w-full max-w-md bg-white p-8 rounded-3xl shadow-xl shadow-zinc-200/50 border border-zinc-100">

        <!-- Icon -->
        <div class="text-center mb-8">

            <div class="w-16 h-16 bg-zinc-900 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-zinc-900/20 text-white">
                <i data-lucide="shield-check" class="w-8 h-8"></i>
            </div>

            <h1 class="text-2xl font-bold text-zinc-900">
                Confirm Password
            </h1>

            <p class="text-zinc-500 mt-1 text-sm">
                This is a secure area. Please confirm your password before continuing.
            </p>

        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
            @csrf

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-zinc-700 mb-1">
                    Password
                </label>

                <div class="relative">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        autocomplete="current-password"
                        class="w-full px-4 py-2.5 border border-zinc-200 rounded-xl
                               focus:outline-none focus:ring-2 focus:ring-zinc-900/10
                               focus:border-zinc-900 text-sm
                               @error('password') border-red-500 @enderror"
                        placeholder="Enter your password"
                    >

                    <!-- toggle icon -->
                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-700"
                    >
                        <i data-lucide="eye" class="w-5 h-5"></i>
                    </button>

                </div>

                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm"/>
            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full py-3 bg-zinc-900 text-white rounded-xl font-medium
                       hover:bg-zinc-800 transition active:scale-95"
            >
                Confirm Password
            </button>

        </form>

    </div>

</div>

<script>
function togglePassword(){
    const input = document.getElementById("password");
    input.type = input.type === "password" ? "text" : "password";
}
</script>

</x-guest-layout>