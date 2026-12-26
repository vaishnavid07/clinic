@extends('layouts.app')
@section('title', 'Doctors')
@section('description', 'Names, qualifications, registration numbers and consultation hours for the doctors practising at the clinic.')
@section('heading', 'Doctors')
@section('lead', 'See consultation hours, fees and registration details for each doctor.')
@section('content')
@php $dayNames = [1 => 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']; @endphp
<div class="wrap section doctors">
    @if($clinic['demo'])<p class="directory-demo">These are demonstration profiles.</p>@endif
    @foreach ($clinic['doctors'] as $key => $doctor)
        <article class="doctor" id="{{ $key }}" tabindex="-1">
            <div class="doctor-intro">
                <p>{{ $doctor['specialty'] }}</p>
                <h2>{{ $doctor['name'] }}</h2>
                <p>{{ $doctor['qualifications'] }}</p>
            </div>
            <dl class="facts">
                <div><dt>Registered with</dt><dd>{{ $doctor['council'] }}</dd></div>
                <div><dt>Registration number</dt><dd>{{ $doctor['registration'] }}</dd></div>
                <div><dt>Registration status</dt><dd>{{ $doctor['status'] }}</dd></div>
                <div><dt>Consultation hours</dt><dd>{{ implode(', ', array_map(fn ($d) => $dayNames[$d], $doctor['days'])) }}<br>{{ $doctor['time'] }}</dd></div>
                <div><dt>Consultation charge</dt><dd>₹{{ number_format($rateItems[$doctor['fee']]['amount']) }}</dd></div>
            </dl>
            <a class="button" href="{{ route('appointment', ['doctor' => $key]) }}" aria-label="Request a visit with {{ $doctor['name'] }}">Request a visit</a>
        </article>
    @endforeach
</div>
@endsection
