<x-app-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="h4 fw-bold mb-1">{{ __('Reset Password') }}</h2>
                        <p class="text-muted small mb-4">{{ __('Choose a new password for your account.') }}</p>

                        <form method="POST" action="{{ route('password.store') }}">
                            @csrf
                            <input type="hidden" name="token" value="{{ $request->route('token') }}">

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">{{ __('Email') }}</label>
                                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus class="form-control @error('email') is-invalid @enderror">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">{{ __('New Password') }}</label>
                                <input id="password" type="password" name="password" required minlength="8" class="form-control">
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-semibold">{{ __('Confirm Password') }}</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" class="form-control">
                            </div>

                            <x-primary-button class="w-100 py-2">{{ __('Reset Password') }}</x-primary-button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
