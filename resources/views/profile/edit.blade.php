<x-master-layout>
    @section('title', 'Profile | STARTER APP')

    <div class="max-w-7xl mx-auto p-6">
        <nav class="flex mb-6 text-sm" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3 text-zinc-500">
                <li><a href="/" class="hover:text-zinc-900">Home</a></li>
                <li class="mx-2">/</li>
                <li class="font-bold text-zinc-900">Profile</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="lg:col-span-2 bg-white rounded-2xl border border-zinc-200 p-6 shadow-sm">
                <div class="flex items-center gap-6">
                    <img src="{{ Avatar::create(user()->name)->toBase64() }}" alt="Avatar"
                        class="w-20 h-20 rounded-2xl shadow-inner border border-zinc-100">
                    <div>
                        <h4 class="text-2xl font-bold text-zinc-900">{{ user()->name }}</h4>
                        <p class="text-zinc-500 font-medium capitalize">{{ ucfirst(user()->roles->first()->name ?? 'User') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-zinc-200 p-6 shadow-sm">
                <h5 class="text-lg font-bold text-zinc-900 mb-6">Profile Details</h5>
                <form method="post" action="{{ route('profile.update') }}" id="profile-form" class="space-y-4">
                    @csrf @method('patch')
                    
                    <div>
                        <label class="block text-sm font-semibold text-zinc-700 mb-1">Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-2.5 rounded-xl border border-zinc-200 focus:ring-2 focus:ring-zinc-900 focus:border-zinc-900 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-zinc-700 mb-1">Email</label>
                        <input type="email" value="{{ $user->email }}" disabled class="w-full px-4 py-2.5 rounded-xl border border-zinc-200 bg-zinc-50 cursor-not-allowed text-zinc-500">
                    </div>
                    
                    <div class="pt-4 text-right">
                        <button type="submit" class="bg-zinc-900 text-white px-6 py-2.5 rounded-xl hover:bg-zinc-800 transition font-bold">Save Changes</button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl border border-zinc-200 p-6 shadow-sm">
                <h5 class="text-lg font-bold text-zinc-900 mb-6">Change Password</h5>
                <form method="post" action="{{ route('password.update') }}" id="password-form" class="space-y-4">
                    @csrf @method('put')
                    
                    <div>
                        <label class="block text-sm font-semibold text-zinc-700 mb-1">Current Password</label>
                        <input type="password" name="current_password" class="w-full px-4 py-2.5 rounded-xl border border-zinc-200 focus:ring-2 focus:ring-zinc-900 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-zinc-700 mb-1">New Password</label>
                        <input type="password" name="password" class="w-full px-4 py-2.5 rounded-xl border border-zinc-200 focus:ring-2 focus:ring-zinc-900 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-zinc-700 mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="w-full px-4 py-2.5 rounded-xl border border-zinc-200 focus:ring-2 focus:ring-zinc-900 transition">
                    </div>
                    
                    <div class="pt-4 text-right">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-xl hover:bg-blue-700 transition font-bold">Update Password</button>
                    </div>
                </form>
            </div>
                   {{-- <div class="card">
                    <h5 class="card-header">Delete Account</h5>
                    <div class="card-body">
                        <div class="">
                            <div class="alert alert-warning">
                                <h5 class="alert-heading mb-1">Are you sure you want to delete your account?</h5>
                                <p class="mb-0">Once you delete your account, there is no going back. Please be
                                    certain.</p>
                            </div>
                        </div>
                        <form id="formAccountDeactivation" onsubmit="return false">
                            <div class="form-check my-8 ms-2">
                                <input class="form-check-input" type="checkbox" name="accountActivation"
                                    id="accountActivation" />
                                <label class="form-check-label" for="accountActivation">I confirm my account
                                    deactivation</label>
                            </div>
                            <button type="submit" class="btn btn-danger deactivate-account">Deactivate
                                Account</button>
                        </form>
                    </div>
                </div> --}}
        </div>
    </div>

    @push('js')
        <script>
            $(document).ready(function() {
                profileFormAjax({
                    formSelector: "#profile-form",
                    onSuccess: (res, form) => window.location.reload()
                });

                profileFormAjax({
                    formSelector: "#password-form",
                    onSuccess: (res, form) => window.location.reload()
                });
            });
        </script>
    @endpush
</x-master-layout>
