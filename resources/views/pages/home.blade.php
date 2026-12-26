@extends('layouts.app')
@section('title', 'Outpatient care in Pune')
@section('description', 'Outpatient consultations, child health and follow-up care in Pune. Find a doctor, check treatment charges and request a visit.')
@section('content')
@php
    $specialities = [
        ['General medicine', 'Consultations for new symptoms, medication reviews and follow-up for diabetes and high blood pressure.', 'general', 'campaign-consultation.webp', 'A physician talks with a patient across a desk', 1440, 810],
        ['Family practice', 'A first point of care for everyday illness, minor injuries and routine check-ups.', 'family', 'editorial-family.webp', 'A mother with her son outdoors', 1300, 866],
        ['Child health', 'Care for childhood illness, growth checks and advice on the immunisation schedule.', 'child', 'editorial-child.webp', 'A baby smiling at their mother', 1300, 866],
    ];
    $portraits = [
        'general' => 'campaign-portrait-general.webp',
        'family' => 'campaign-portrait-family.webp',
        'child' => 'editorial-portrait-child.webp',
    ];
    $dayNames = [1 => 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    $updated = \Illuminate\Support\Carbon::parse($clinic['rates_updated']);
@endphp

<section class="home-hero" aria-labelledby="home-heading">
    <div class="wrap editorial-hero">
        <div class="hero-story">
            <p class="hero-location"><a href="{{ route('contact') }}">Outpatient care in Pune</a></p>
            <h1 id="home-heading"><span>Your health.</span> <em>Our priority.</em></h1>
            <p class="hero-intro">Care for you and your family, with clear treatment charges and time to ask questions.</p>
            <div class="hero-actions">
                <a class="button button-accent" href="{{ route('appointment') }}">Request a visit @include('partials.icon', ['icon' => 'arrow'])</a>
                <a class="arrow-link" href="{{ route('rates') }}">Treatment charges @include('partials.icon', ['icon' => 'arrow'])</a>
            </div>
        </div>
        <figure class="hero-frame">
            <picture>
                <source media="(max-width: 690px)" srcset="{{ asset('images/campaign-clinician-small.webp') }}">
                <img src="{{ asset('images/campaign-clinician.webp') }}" alt="A medical professional standing in a clinic corridor" width="1280" height="1677" fetchpriority="high">
            </picture>
            <figcaption>@if($clinic['demo']) Demo clinic · @endif <a href="{{ route('about') }}#photo-credits">Illustrative photograph</a></figcaption>
        </figure>
    </div>
</section>

<nav class="wrap visit-index" aria-label="Plan your visit">
    <a href="{{ route('doctors') }}">Find a doctor @include('partials.icon', ['icon' => 'arrow'])</a>
    <a href="{{ route('contact') }}">Hours &amp; location @include('partials.icon', ['icon' => 'arrow'])</a>
    <a href="#patient-information">Before your visit @include('partials.icon', ['icon' => 'arrow'])</a>
</nav>

<section class="speciality-section section" id="specialities" aria-labelledby="specialities-heading" data-specialities>
    <div class="wrap speciality-editorial">
        <div class="speciality-navigation">
            <h2 class="section-heading" id="specialities-heading">Care for every stage of life</h2>
            <div class="speciality-tabs" data-speciality-tabs hidden>
                @foreach ($specialities as [$title, $description, $key])
                    <button type="button" id="speciality-tab-{{ $key }}" aria-controls="speciality-panel-{{ $key }}">
                        <span class="speciality-number" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span>{{ $title }}</span>
                        @include('partials.icon', ['icon' => 'arrow'])
                    </button>
                @endforeach
            </div>
            <a class="arrow-link" href="{{ route('services') }}">All services @include('partials.icon', ['icon' => 'arrow'])</a>
        </div>
        <div class="speciality-panels">
            @foreach ($specialities as [$title, $description, $key, $photo, $alt, $width, $height])
                <article class="speciality-panel" id="speciality-panel-{{ $key }}" data-speciality-panel>
                    <div class="editorial-image speciality-image speciality-image-{{ $key }}">
                        <img src="{{ asset('images/'.$photo) }}" alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}" loading="lazy">
                    </div>
                    <div class="speciality-caption">
                        <div>
                            <h3>{{ $title }}</h3>
                            <p>{{ $description }}</p>
                        </div>
                        <a class="arrow-link" href="{{ route('doctors') }}#{{ $key }}">Consultation hours @include('partials.icon', ['icon' => 'arrow'])</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="wrap section clinicians" aria-labelledby="doctors-heading">
    <div class="editorial-heading-row">
        <div>
            <h2 class="section-heading" id="doctors-heading">Find your doctor</h2>
            @if ($clinic['demo'])<p>Demonstration profiles. Photographs show other clinicians.</p>@endif
        </div>
        <a class="arrow-link" href="{{ route('doctors') }}">Full doctor directory @include('partials.icon', ['icon' => 'arrow'])</a>
    </div>
    <div class="clinician-composition">
        @foreach ($clinic['doctors'] as $key => $doctor)
            <article @class(['clinician-preview', 'clinician-feature' => $loop->first])>
                @if ($clinic['demo'] && isset($portraits[$key]))
                    <div class="editorial-image clinician-photo clinician-photo-{{ $key }}">
                        <img src="{{ asset('images/'.$portraits[$key]) }}" alt="" width="760" height="950" loading="lazy">
                    </div>
                @endif
                <div class="clinician-copy">
                    <p class="clinician-speciality">{{ $doctor['specialty'] }}</p>
                    <h3><a href="{{ route('doctors') }}#{{ $key }}">{{ $doctor['name'] }}</a></h3>
                    <p>{{ $doctor['qualifications'] }}</p>
                    <p class="clinician-hours">{{ implode(', ', array_map(fn ($day) => $dayNames[$day], $doctor['days'])) }}<br>{{ $doctor['time'] }}</p>
                    <a @class(['clinician-book', 'button' => $loop->first, 'arrow-link' => !$loop->first]) href="{{ route('appointment', ['doctor' => $key]) }}" aria-label="Request a visit with {{ $doctor['name'] }}">Request a visit @include('partials.icon', ['icon' => 'arrow'])</a>
                </div>
            </article>
        @endforeach
    </div>
</section>

<section class="pricing-feature section" aria-labelledby="pricing-heading">
    <div class="wrap pricing-editorial">
        <div class="pricing-story">
            @include('partials.care-mark', ['class' => 'pricing-mark'])
            <h2 class="section-heading" id="pricing-heading">Good care.<br><em>No guesswork.</em></h2>
            <p>See your consultation charge before you book. If your visit needs additional care, we’ll explain the cost and ask for your consent beforehand, except in an emergency.</p>
            <a class="button button-accent" href="{{ route('rates') }}">Explore treatment charges @include('partials.icon', ['icon' => 'arrow'])</a>
        </div>
        <div class="pricing-ledger">
            <h3>{{ $clinic['demo'] ? 'Illustrative consultation charges' : 'Consultation charges' }}</h3>
            <dl>
                @foreach (['consult_general', 'consult_specialist', 'follow_up'] as $key)
                    <div><dt>{{ $rateItems[$key]['en'] }}</dt><dd><span>₹</span>{{ number_format($rateItems[$key]['amount']) }}</dd></div>
                @endforeach
            </dl>
            <div class="ledger-meta">
                <p>Last updated <time datetime="{{ $updated->toDateString() }}">{{ $updated->format('j F Y') }}</time></p>
                <nav aria-label="Treatment charges languages">
                    @foreach (['en' => 'English', 'mr' => 'मराठी', 'hi' => 'हिन्दी'] as $code => $label)
                        <a href="{{ route('rates', ['lang' => $code]) }}" lang="{{ $code }}" hreflang="{{ $code }}">{{ $label }}</a>
                    @endforeach
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="wrap section patient-editorial" id="patient-information" tabindex="-1" aria-labelledby="patient-heading">
    <div>
        <h2 class="section-heading" id="patient-heading">Before your visit</h2>
        <p>Find out what to bring, how we confirm appointments and where to get your records.</p>
        <div class="patient-links">
            <a class="arrow-link" href="{{ route('rights') }}">Patients’ rights @include('partials.icon', ['icon' => 'arrow'])</a>
            <a class="arrow-link" href="{{ route('about') }}">About the clinic @include('partials.icon', ['icon' => 'arrow'])</a>
        </div>
    </div>
    <div class="faq">
        <details><summary>How will I know my appointment is confirmed?</summary><div class="faq-answer"><p>Choose a doctor and preferred date on the <a href="{{ route('appointment') }}">visit request form</a>. Reception will call to confirm your appointment time.</p></div></details>
        <details><summary>What should I bring?</summary><div class="faq-answer"><p>Bring any recent reports, prescriptions and a list of the medicines you currently take.</p></div></details>
        <details><summary>Can I get an estimate before treatment?</summary><div class="faq-answer"><p>See our <a href="{{ route('rates') }}">treatment charges</a>. Your doctor will explain the proposed care and estimated cost.</p></div></details>
        <details><summary>How do I get copies of my records?</summary><div class="faq-answer"><p>Ask at reception or follow the instructions on the <a href="{{ route('records') }}">medical records page</a>.</p></div></details>
    </div>
</section>

<section class="appointment-editorial" aria-labelledby="appointment-heading">
    <figure class="editorial-image closing-image">
        <img src="{{ asset('images/campaign-reception.webp') }}" alt="A daylit waiting area in a clinic" width="1450" height="849" loading="lazy">
        <figcaption>Illustrative photograph</figcaption>
    </figure>
    <div class="closing-copy">
        <h2 class="section-heading" id="appointment-heading">Let’s make time for your care.</h2>
        <p>Choose a doctor and preferred date. Reception will call to confirm your visit.</p>
        <a class="button" href="{{ route('appointment') }}">Request a visit @include('partials.icon', ['icon' => 'arrow'])</a>
    </div>
</section>
@endsection
