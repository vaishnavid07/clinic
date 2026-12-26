@extends('layouts.app')
@section('title', 'Out-patient clinic in Pune')
@section('description', 'Out-patient clinic with published rates, named and registered doctors, and patients’ rights in Marathi, Hindi and English.')
@section('content')
<section class="hero">
    <div class="wrap hero-grid">
        <div>
            <h1>Know the charge before you see the doctor.</h1>
            <p class="lead">We are an out-patient clinic for everyday illness, long-term conditions and child health. Our charges are published in Marathi, Hindi and English, and anything extra needs your consent first, except in an emergency.</p>
            <p class="actions"><a class="button" href="{{ route('appointment') }}">Request a visit</a> <a class="text-link" href="{{ route('doctors') }}">See doctors and timings</a></p>
        </div>
        <div class="rate-card">
            <h2>Rates and charges</h2>
            <dl>
                @foreach (['consult_general', 'consult_specialist', 'follow_up', 'ecg'] as $key)
                    <div><dt>{{ $rateItems[$key]['en'] }}</dt><dd>₹{{ number_format($rateItems[$key]['amount']) }}</dd></div>
                @endforeach
            </dl>
            <p>Full list in <a href="{{ route('rates', ['lang' => 'mr']) }}" lang="mr">मराठी</a>, <a href="{{ route('rates', ['lang' => 'hi']) }}" lang="hi">हिन्दी</a> and <a href="{{ route('rates') }}">English</a></p>
        </div>
    </div>
</section>
<section class="wrap section split">
    <div>
        <h2>What we treat</h2>
        <ul class="plain-list">
            @foreach ($clinic['services'] as $service)<li><strong>{{ $service['name'] }}</strong> {{ $service['text'] }}</li>@endforeach
        </ul>
        <p><a class="text-link" href="{{ route('services') }}">Services and what they cost</a></p>
    </div>
    <div class="panel">
        <h2>Opening hours</h2>
        @include('partials.hours')
        <p>{{ $clinic['phone'] }}</p>
    </div>
</section>
<section class="tint">
    <div class="wrap section">
        <h2>Your rights here</h2>
        <div class="columns">
            <p><strong>An estimate first.</strong> If you need something beyond the listed charges, we write down the cost and ask for your consent, except in an emergency. <a href="{{ route('billing') }}">Estimates and billing</a></p>
            <p><strong>Your own records.</strong> You can see your case papers and take copies. <a href="{{ route('records') }}">Medical records</a></p>
            <p><strong>A way to complain.</strong> Complaints get a reference number and a named person to answer them. <a href="{{ route('grievance') }}">Complaints</a></p>
        </div>
        <p><a class="text-link" href="{{ route('rights') }}">Read all {{ count($clinic['rights']) }} rights in three languages</a></p>
    </div>
</section>
@endsection
