@props(['type' => 'submit'])

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'btn btn-danger fw-semibold']) }}>
    {{ $slot }}
</button>
