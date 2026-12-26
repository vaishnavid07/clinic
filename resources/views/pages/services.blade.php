@extends('layouts.app')
@section('title', 'Specialities and services')
@section('description', 'Consultations, procedures and tests available at the clinic, with their published charges.')
@section('heading', 'Specialities and services')
@section('lead', 'Find consultations, outpatient procedures and tests, and see the published charge for each.')
@section('content')
<div class="wrap section">
    @foreach (['Consultations' => array_slice($clinic['services'], 0, 3), 'Procedures and tests' => array_slice($clinic['services'], 3)] as $title => $services)
        @if ($services)
            <section class="service-section">
                <h2>{{ $title }}</h2>
                <div class="service-grid grid-12">
                    @foreach ($services as $service)
                        @php $rate = $rateItems[$service['rate']]; @endphp
                        <article class="service-tile">
                            <h3>{{ $service['name'] }}</h3>
                            <p>{{ $service['text'] }}</p>
                            <div class="service-fee"><small>{{ $rate['en'] }}</small><strong>₹{{ number_format($rate['amount']) }}</strong></div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach
    <a class="button button-primary" href="{{ route('rates') }}">Explore treatment charges @include('partials.icon', ['icon' => 'arrow'])</a>
</div>
@endsection
