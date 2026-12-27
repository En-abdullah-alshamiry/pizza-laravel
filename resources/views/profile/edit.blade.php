<x-app-layout :admin="auth()->user()->isAdmin()">
    <x-slot name="header">
        <h1 class="h4 fw-bold mb-0">{{ __('Profile') }}</h1>
    </x-slot>

    <div class="container py-4">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-1">{{ __('Profile Information') }}</h2>
                        <p class="text-muted small mb-4">{{ __("Update your account's profile information and email address.") }}</p>

                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('PATCH')

                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">{{ __('Name') }}</label>
                                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-control">
                            </div>

                            <div class="mb-4">
                                <label for="email" class="form-label fw-semibold">{{ __('Email') }}</label>
                                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-control">
                            </div>

                            <x-primary-button>{{ __('Save') }}</x-primary-button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-1">{{ __('Update Password') }}</h2>
                        <p class="text-muted small mb-4">{{ __('Ensure your account is using a strong password.') }}</p>

                        <form method="POST" action="{{ route('profile.password') }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="current_password" class="form-label fw-semibold">{{ __('Current Password') }}</label>
                                <input id="current_password" type="password" name="current_password" required class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">{{ __('New Password') }}</label>
                                <input id="password" type="password" name="password" required minlength="8" class="form-control">
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-semibold">{{ __('Confirm Password') }}</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" class="form-control">
                            </div>

                            <x-primary-button>{{ __('Update Password') }}</x-primary-button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
