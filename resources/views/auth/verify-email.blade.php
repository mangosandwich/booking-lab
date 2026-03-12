<x-guest-layout>
<div class="min-h-screen flex items-center justify-center bg-zinc-50 p-4">

    <div class="w-full max-w-md bg-white p-8 rounded-3xl shadow-xl shadow-zinc-200/50 border border-zinc-100">

        <!-- Icon -->
        <div class="text-center mb-8">

            <div class="w-16 h-16 bg-zinc-900 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-zinc-900/20 text-white">
                <i data-lucide="mail-check" class="w-8 h-8"></i>
            </div>

            <h1 class="text-2xl font-bold text-zinc-900">
                Verify Your Email
            </h1>

            <p class="text-zinc-500 mt-2 text-sm leading-relaxed">
                Thanks for signing up! Before getting started, please verify your email address
                by clicking the link we just sent to your inbox.
                If you didn't receive the email, you can request another one.
            </p>

        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 p-3 rounded-xl bg-emerald-50 text-emerald-700 text-sm">
                A new verification link has been sent to your email address.
            </div>
        @endif

        <!-- Resend Email -->
        <form method="POST" action="{{ route('verification.send') }}" class="space-y-4">
            @csrf

            <button
                type="submit"
                class="w-full py-3 bg-zinc-900 text-white rounded-xl font-medium
                       hover:bg-zinc-800 transition active:scale-95">
                Resend Verification Email
            </button>
        </form>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf

            <button
                type="submit"
                class="w-full py-3 border border-zinc-200 rounded-xl text-zinc-700
                       hover:bg-zinc-100 transition">
                Log Out
            </button>

        </form>

    </div>

</div>
</x-guest-layout>