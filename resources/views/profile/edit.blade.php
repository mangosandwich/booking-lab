<x-master-layout>
    @section('title', 'Profile | STARTER APP')
    <div class="container-fluid flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-md-12">
                <div class="nav-align-top">
                    <div class="row d-flex justify-content-start">
                        <div class="col order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="float-start float-lg-start">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="/">Home</a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0);">Profile</a>
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <div class="card mb-6">
                    <!-- Account -->
                    <div class="card-body">
                        <div class="d-flex align-items-start align-items-sm-center gap-6 pb-4 border-bottom">
                            <img src="{{ Avatar::create(user()->name)->toBase64() }}" alt="Avatar"
                                class="d-block w-px-100 h-px-100" id="uploadedAvatar">
                            <div class="mt-2">
                                <h4 class="mb-1">{{ user()->name }}</h4>
                                <p class="text-body-secondary">{{ ucfirst(user()->roles->first()->name) }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-12 g-6">
                        <div class="col-md">
                            <div class="card-body">
                                <div class="card-title">
                                    <h5 class="mb-4">Profile Details</h5>
                                </div>
                                <form method="post" action="{{ route('profile.update') }}" id="profile-form">
                                    @csrf
                                    @method('patch')
                                    <x-form.input name="name" label="Name" type="text"
                                        value="{{ old('name', $user->name) }}" />
                                    <x-form.input name="email" label="Email" type="email"
                                        value="{{ old('email', $user->email) }}" :readonly="true" />
                                    <div class="form-group text-end mt-4">
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-md">
                            <div class="card-body">
                                <div class="card-title">
                                    <h5 class="mb-4">Change Password</h5>
                                </div>
                                <form method="post" action="{{ route('password.update') }}" id="password-form">
                                    @csrf
                                    @method('put')
                                    <x-form.input name="current_password" label="Current Password" type="password"
                                        placeholder="Enter your current password" />
                                    <x-form.input name="password" label="Current Password" type="password"
                                        placeholder="Enter new password" />
                                    <x-form.input name="password_confirmation" label="Confirm Password" type="password"
                                        placeholder="Enter confirm password" />
                                    <div class="form-group text-end mt-4">
                                        <button type="submit" class="btn btn-primary">Update Password</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- /Account -->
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
    </div>
    @push('js')
        <script>
            $(document).ready(function() {

                profileFormAjax({
                    formSelector: "#profile-form",
                    onSuccess: function(res, form) {
                        window.location.reload();
                    }
                });


                profileFormAjax({
                    formSelector: "#password-form",
                    onSuccess: function(res, form) {
                        window.location.reload();
                    }
                });

            });
        </script>
    @endpush
</x-master-layout>
