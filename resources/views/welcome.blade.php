<x-app-layout>
    <div class="container py-5">
        <div class="p-4 p-md-5 mb-5 bg-white rounded-3 shadow-sm">
            <h1 class="display-5 fw-bold mb-2">{{ __('Hot, Fresh, Delivered') }}</h1>
            <p class="lead text-muted mb-4">{{ __('Order your favourite pizza in just a few clicks.') }}</p>
            <div class="d-flex flex-wrap gap-2">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-lg fw-semibold">{{ __('Go to Admin Dashboard') }}</a>
                    @else
                        <a href="{{ route('menu.index') }}" class="btn btn-danger btn-lg fw-semibold">{{ __('Browse Menu') }}</a>
                        <a href="{{ route('dashboard.customer') }}" class="btn btn-dark btn-lg">{{ __('My Orders') }}</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-danger btn-lg fw-semibold">{{ __('Browse Menu') }}</a>
                    <a href="{{ route('login') }}" class="btn btn-dark btn-lg">{{ __('Login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg">{{ __('Register') }}</a>
                @endauth
            </div>
        </div>

        <h2 class="h3 fw-bold mb-4">{{ __("Today's Menu") }}</h2>
        <div class="row g-4">
            @foreach ($pizzas as $pizza)
                <div class="col-md-6 col-lg-4">
                    <x-pizza-card :pizza="$pizza" :interactive="false" />
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
