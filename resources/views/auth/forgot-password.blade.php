<x-app-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="h4 fw-bold mb-1">{{ __('Forgot Password') }}</h2>
                        <p class="text-muted small mb-4">
                            {{ __('Forgot your password? Enter your email address and we will email you a password reset link.') }}
                        </p>

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <div class="mb-4">
                                <label for="email" class="form-label fw-semibold">{{ __('Email') }}</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="form-control @error('email') is-invalid @enderror">
                            </div>

                            <x-primary-button class="w-100 py-2">{{ __('Email Password Reset Link') }}</x-primary-button>
                        </form>

                        <div class="mt-3 text-center">
                            <a href="{{ route('login') }}" class="small text-decoration-none">{{ __('Back to login') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
