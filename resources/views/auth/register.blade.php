<x-app-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="h4 fw-bold mb-1">{{ __('Create Account') }}</h2>
                        <p class="text-muted small mb-4">{{ __('Register as a customer to order fresh pizzas.') }}</p>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">{{ __('Name') }}</label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">{{ __('Email') }}</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">{{ __('Password') }}</label>
                                <input id="password" type="password" name="password" required minlength="8" class="form-control">
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-semibold">{{ __('Confirm Password') }}</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" class="form-control">
                            </div>

                            <x-primary-button class="w-100 py-2">{{ __('Register') }}</x-primary-button>
                        </form>

                        <div class="mt-3 text-center">
                            <a href="{{ route('login') }}" class="small text-decoration-none">{{ __('Already registered? Sign in') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
