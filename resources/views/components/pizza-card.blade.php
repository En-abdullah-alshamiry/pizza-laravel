@props(['pizza', 'interactive' => true])

@php
    $isPepperoni = str_contains(strtolower($pizza->name), 'pepperoni');
@endphp

<div class="card h-100 shadow-sm border-0 rounded-3">
    <div class="card-body d-flex flex-column p-4">
        <div class="text-center mb-3">
            @if ($isPepperoni)
                <svg width="110" height="110" viewBox="0 0 120 120" aria-hidden="true">
                    <circle cx="60" cy="60" r="54" fill="#d97706"/>
                    <circle cx="60" cy="60" r="46" fill="#dc2626"/>
                    <circle cx="42" cy="40" r="7" fill="#991b1b"/>
                    <circle cx="75" cy="42" r="7" fill="#991b1b"/>
                    <circle cx="58" cy="64" r="8" fill="#991b1b"/>
                    <circle cx="38" cy="75" r="7" fill="#991b1b"/>
                    <circle cx="78" cy="78" r="7" fill="#991b1b"/>
                    <circle cx="60" cy="34" r="3" fill="#fde68a"/>
                    <circle cx="45" cy="57" r="3" fill="#fde68a"/>
                    <circle cx="80" cy="60" r="3" fill="#fde68a"/>
                </svg>
            @else
                <svg width="110" height="110" viewBox="0 0 120 120" aria-hidden="true">
                    <circle cx="60" cy="60" r="54" fill="#d97706"/>
                    <circle cx="60" cy="60" r="46" fill="#fbbf24"/>
                    <circle cx="45" cy="42" r="6" fill="#dc2626"/>
                    <circle cx="75" cy="48" r="6" fill="#dc2626"/>
                    <circle cx="52" cy="74" r="6" fill="#dc2626"/>
                    <circle cx="78" cy="74" r="5" fill="#dc2626"/>
                    <ellipse cx="62" cy="56" rx="7" ry="4" transform="rotate(-25 62 56)" fill="#16a34a"/>
                    <ellipse cx="39" cy="63" rx="6" ry="3.5" transform="rotate(20 39 63)" fill="#16a34a"/>
                    <ellipse cx="64" cy="35" rx="6" ry="3.5" transform="rotate(10 64 35)" fill="#16a34a"/>
                </svg>
            @endif
        </div>

        <h3 class="h4 fw-bold mb-1">{{ __($pizza->name) }}</h3>
        <p class="text-muted small mb-3 flex-grow-1">{{ __($pizza->description) }}</p>
        <p class="h5 text-danger fw-bold mb-3">{{ __('Rs.') }} {{ number_format($pizza->price) }}</p>

        @if ($interactive)
            <form method="POST" action="{{ route('orders.store') }}" class="d-flex gap-2">
                @csrf
                <input type="hidden" name="pizza_id" value="{{ $pizza->id }}">
                <input type="number" name="quantity" value="1" min="1" max="10" class="form-control" style="width: 82px;" aria-label="{{ __('Quantity') }}">
                <x-primary-button class="flex-grow-1">{{ __('Order') }}</x-primary-button>
            </form>
        @else
            <a href="{{ auth()->check() ? route('menu.index') : route('login') }}" class="btn btn-danger fw-semibold w-100">
                {{ __('Order Now') }}
            </a>
        @endif
    </div>
</div>
