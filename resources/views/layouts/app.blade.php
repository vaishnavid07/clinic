@php
    $clinic = config('clinic');
    $nav = ['services' => 'Services', 'doctors' => 'Doctors', 'rates' => 'Rates', 'rights' => 'Patients’ rights', 'grievance' => 'Complaints', 'contact' => 'Contact'];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ $clinic['name'] }}</title>
    <meta name="description" content="@yield('description')">
    @if ($clinic['demo'])<meta name="robots" content="noindex, nofollow">@endif
    <meta name="theme-color" content="#140d0a">
    <link rel="icon" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
@if ($clinic['demo'])
    <p class="demo">Sample website. The doctors, registration numbers, rates and contact details shown are not real.</p>
@endif
<header class="site-header">
    <div class="wrap bar">
        <a href="{{ route('home') }}" class="logo"><img src="{{ asset('images/logo.png') }}" width="307" height="98" alt="{{ $clinic['name'] }}, home"></a>
        <button class="menu-button" type="button" aria-expanded="false" aria-controls="nav">Menu</button>
        <nav id="nav" aria-label="Main">
            @foreach ($nav as $route => $label)
                <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            <a class="button" href="{{ route('appointment') }}">Request a visit</a>
        </nav>
    </div>
</header>
<main id="main">
    @hasSection('heading')
        <div class="page-head"><div class="wrap">
            <h1>@yield('heading')</h1>
            <p>@yield('lead')</p>
        </div></div>
    @endif
    @yield('content')
</main>
<footer>
    <div class="wrap footer-grid">
        <div>
            <img src="{{ asset('images/logo.png') }}" width="307" height="98" alt="" class="footer-logo">
            <address>{!! implode('<br>', array_map('e', $clinic['address'])) !!}</address>
            <p>{{ $clinic['phone'] }}<br>{{ $clinic['email'] }}</p>
        </div>
        <nav aria-label="Statutory information">
            <h2>Statutory information</h2>
            <a href="{{ route('registration') }}">Registration certificate</a>
            <a href="{{ route('rates') }}">Rates and charges</a>
            <a href="{{ route('rights') }}">Charter of patients’ rights</a>
            <a href="{{ route('grievance') }}">Complaints</a>
            <a href="{{ route('statutory') }}">All statutory information</a>
        </nav>
        <nav aria-label="For patients">
            <h2>For patients</h2>
            <a href="{{ route('billing') }}">Estimates and billing</a>
            <a href="{{ route('records') }}">Medical records</a>
            <a href="{{ route('emergency') }}">Emergency care</a>
            <a href="{{ route('about') }}">About the clinic</a>
            <a href="{{ route('privacy') }}">Privacy notice</a>
            <a href="{{ route('terms') }}">Terms of use</a>
        </nav>
    </div>
    <div class="wrap legal">Registration no. {{ $clinic['registration']['number'] }}. In an emergency, call 108 or 112.</div>
</footer>
<script>
    const button = document.querySelector('.menu-button');
    button.addEventListener('click', () => {
        const open = document.getElementById('nav').classList.toggle('open');
        button.setAttribute('aria-expanded', open);
    });
</script>
</body>
</html>
