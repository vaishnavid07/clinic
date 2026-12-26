@php
    $clinic = config('clinic');
    $nav = ['services' => 'Specialities', 'doctors' => 'Doctors', 'rates' => 'Treatment charges', 'patient-information' => 'Patient information', 'contact' => 'Contact'];
    $translatedPage = request()->routeIs('rights') ? 'rights' : 'rates';
    $languages = \App\Http\Controllers\PageController::LANGUAGES;
    $currentLanguage = (request()->routeIs('rates', 'rights') ? ($lang ?? 'en') : 'en');
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ $clinic['name'] }}</title>
    <meta name="description" content="@yield('description')">
    @if ($clinic['demo'])<meta name="robots" content="noindex, nofollow">@endif
    <meta name="theme-color" content="#FAFAF7">
    <link rel="icon" href="{{ asset('images/clinic-mark.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    <script defer src="{{ asset('js/clinic.js') }}?v={{ filemtime(public_path('js/clinic.js')) }}"></script>
    @stack('head')
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<div class="utility">
    <div class="wrap utility-inner">
        <a href="{{ route('contact') }}">@include('partials.icon', ['icon' => 'location']) {{ $clinic['location_label'] ?? 'Pune, Maharashtra' }}</a>
        <a href="tel:108">@include('partials.icon', ['icon' => 'phone']) Ambulance <strong>108</strong></a>
    </div>
</div>
<header class="site-header">
    <div class="wrap bar">
        @include('partials.brand')
        <button class="menu-button" type="button" aria-expanded="false" aria-controls="nav">Menu</button>
        <div class="header-links" id="nav">
            <nav aria-label="Main">
                @foreach ($nav as $route => $label)
                    <a href="{{ $route === 'patient-information' ? route('home').'#patient-information' : route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <details class="header-language">
                <summary aria-label="{{ $translatedPage === 'rights' ? 'Patients’ rights languages' : 'Treatment charges languages' }}">@include('partials.icon', ['icon' => 'globe']) <span lang="{{ $currentLanguage }}">{{ $languages[$currentLanguage] }}</span> @include('partials.icon', ['icon' => 'chevron'])</summary>
                <div>
                    <p class="language-context">{{ $translatedPage === 'rights' ? 'Patients’ rights' : 'Treatment charges' }}</p>
                    @foreach ($languages as $code => $label)
                        <a href="{{ route($translatedPage, ['lang' => $code]) }}" lang="{{ $code }}" hreflang="{{ $code }}" @if(request()->routeIs($translatedPage) && $currentLanguage === $code) aria-current="page" @endif>{{ $label }}</a>
                    @endforeach
                </div>
            </details>
            <a class="button button-primary" href="{{ route('appointment') }}" @if(request()->routeIs('appointment')) aria-current="page" @endif>Request a visit @include('partials.icon', ['icon' => 'arrow'])</a>
        </div>
    </div>
</header>
<main id="main" tabindex="-1">
    @hasSection('heading')
        <header class="page-head">
            <div class="wrap">
                <h1>@yield('heading')</h1>
                @hasSection('lead')<p>@yield('lead')</p>@endif
            </div>
        </header>
    @endif
    @yield('content')
</main>
<footer class="site-footer">
    <div class="wrap footer-masthead">
        <a href="{{ route('home') }}">{{ $clinic['name'] }}</a>
        <a href="tel:108">Ambulance <strong>108</strong></a>
    </div>
    <div class="wrap footer-grid">
        <div class="footer-intro">
            <address>{!! implode('<br>', array_map('e', $clinic['address'])) !!}</address>
            @if ($clinic['demo'])
                <p>{{ $clinic['phone'] }}<br>{{ $clinic['email'] }}</p>
            @else
                <p><a href="tel:{{ preg_replace('/[^+0-9]/', '', $clinic['phone']) }}">{{ $clinic['phone'] }}</a><br><a href="mailto:{{ $clinic['email'] }}">{{ $clinic['email'] }}</a></p>
            @endif
        </div>
        <nav aria-label="Plan a visit">
            <h2>Plan a visit</h2>
            <a href="{{ route('appointment') }}">Request a visit</a>
            <a href="{{ route('doctors') }}">Find a doctor</a>
            <a href="{{ route('services') }}">Specialities</a>
            <a href="{{ route('rates') }}">Treatment charges</a>
            <a href="{{ route('contact') }}">Hours and directions</a>
        </nav>
        <nav aria-label="Patient support">
            <h2>Patient support</h2>
            <a href="{{ route('billing') }}">Estimates and billing</a>
            <a href="{{ route('records') }}">Medical records</a>
            <a href="{{ route('rights') }}">Patients’ rights</a>
            <a href="{{ route('grievance') }}">Complaints</a>
            <a href="{{ route('emergency') }}">Emergency care</a>
        </nav>
        <nav aria-label="Clinic information">
            <h2>Clinic information</h2>
            <a href="{{ route('about') }}">About the clinic</a>
            <a href="{{ route('registration') }}">Registration</a>
            <a href="{{ route('statutory') }}">Statutory information</a>
            <a href="{{ route('privacy') }}">Privacy notice</a>
            <a href="{{ route('terms') }}">Terms of use</a>
            <a href="{{ route('about') }}#photo-credits">Photo credits</a>
        </nav>
    </div>
    <div class="wrap legal">
        <span>Registration no. {{ $clinic['registration']['number'] }}</span>
        @if ($clinic['demo'])<span>Sample website. Clinic details, doctor profiles and charges are illustrative.</span>@endif
    </div>
</footer>
</body>
</html>
