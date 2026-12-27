<x-app-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="h4 fw-bold mb-1">{{ __('Sign In') }}</h2>
                        <p class="text-muted small mb-4">{{ __('Welcome back. Sign in to order or manage orders.') }}</p>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">{{ __('Email') }}</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="form-control @error('email') is-invalid @enderror">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">{{ __('Password') }}</label>
                                <input id="password" type="password" name="password" required class="form-control">
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check mb-0">
                                    <input id="remember" type="checkbox" name="remember" class="form-check-input">
                                    <label for="remember" class="form-check-label small text-muted">{{ __('Remember me') }}</label>
                                </div>
                                <a href="{{ route('password.request') }}" class="small text-decoration-none">{{ __('Forgot your password?') }}</a>
                            </div>

                            <x-primary-button class="w-100 py-2">{{ __('Sign in') }}</x-primary-button>
                        </form>

                        <div class="mt-3 text-center">
                            <a href="{{ route('register') }}" class="small text-decoration-none">{{ __('New here? Register') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
