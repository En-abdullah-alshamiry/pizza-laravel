@props(['header' => null, 'admin' => false])
@php
    $locale = app()->getLocale();
    $isRtl = $locale === 'ar';
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Pizza Express') }}</title>
    @if ($isRtl)
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            @if ($isRtl)
                font-family: 'Cairo', system-ui, -apple-system, sans-serif;
            @endif
        }
        main {
            flex: 1;
        }
        .navbar-pizza {
            background-color: {{ $admin ? '#1f2937' : '#dc2626' }};
        }
        .live-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #16a34a;
            margin-inline-end: 6px;
            animation: pulse 1.6s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.35; }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark navbar-pizza shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ auth()->check() && auth()->user()->isAdmin() ? route('admin.dashboard') : route('home') }}">
            {{ $admin ? __('Pizza Express - Admin') : __('Pizza Express') }}
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
                @guest
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">{{ __('Home') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active fw-semibold' : '' }}" href="{{ route('login') }}">{{ __('Login') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('register') ? 'active fw-semibold' : '' }}" href="{{ route('register') }}">{{ __('Register') }}</a>
                    </li>
                @else
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('admin.dashboard') }}">{{ __('Admin Dashboard') }}</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('menu.index') ? 'active fw-semibold' : '' }}" href="{{ route('menu.index') }}">{{ __('Menu') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard.customer') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard.customer') }}">{{ __('Dashboard') }}</a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profile.edit') ? 'active fw-semibold' : '' }}" href="{{ route('profile.edit') }}">{{ __('Profile') }}</a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link px-2">{{ __('Logout') }}</button>
                        </form>
                    </li>
                @endguest

                <li class="nav-item ms-md-2">
                    @if ($isRtl)
                        <a href="{{ route('lang.switch', 'en') }}" class="btn btn-sm btn-outline-light fw-semibold">English</a>
                    @else
                        <a href="{{ route('lang.switch', 'ar') }}" class="btn btn-sm btn-outline-light fw-semibold">العربية</a>
                    @endif
                </li>
            </ul>
        </div>
    </div>
</nav>

@if ($header)
    <header class="bg-white py-3 border-bottom">
        <div class="container">
            {{ $header }}
        </div>
    </header>
@endif

@if (session('success') || session('status'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
            {{ session('success') ?? session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

@if ($errors->any())
    <div class="container mt-3">
        <div class="alert alert-danger mb-0">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<main>
    {{ $slot }}
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
