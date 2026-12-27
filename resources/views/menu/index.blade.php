<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h1 class="h4 fw-bold mb-0">{{ __('Choose your pizza') }}</h1>
                <small class="text-muted">{{ __('Logged in as:') }} {{ auth()->user()->name }}</small>
            </div>
            <a href="{{ route('dashboard.customer') }}" class="btn btn-outline-dark btn-sm">{{ __('View My Orders') }}</a>
        </div>
    </x-slot>

    <div class="container py-4">
        <div class="row g-4">
            @foreach ($pizzas as $pizza)
                <div class="col-md-6 col-lg-4">
                    <x-pizza-card :pizza="$pizza" />
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
