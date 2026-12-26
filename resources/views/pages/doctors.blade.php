@extends('layouts.app')
@section('title', 'Doctors')
@section('description', 'Names, qualifications, registration numbers and timings of the doctors practising at the clinic.')
@section('heading', 'Doctors')
@section('lead', 'Qualifications, medical council registration and timings of every doctor practising here.')
@section('content')
@php $dayNames = [1 => 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']; @endphp
<div class="wrap section doctors">
    @foreach ($clinic['doctors'] as $key => $doctor)
        <article class="panel">
            <h2>{{ $doctor['name'] }}</h2>
            <p>{{ $doctor['qualifications'] }}<br>{{ $doctor['specialty'] }}</p>
            <dl class="facts">
                <div><dt>Registered with</dt><dd>{{ $doctor['council'] }}</dd></div>
                <div><dt>Registration number</dt><dd>{{ $doctor['registration'] }}</dd></div>
                <div><dt>Registration status</dt><dd>{{ $doctor['status'] }}</dd></div>
                <div><dt>Sees patients</dt><dd>{{ implode(', ', array_map(fn ($d) => $dayNames[$d], $doctor['days'])) }}<br>{{ $doctor['time'] }}</dd></div>
                <div><dt>Consultation charge</dt><dd>₹{{ number_format($rateItems[$doctor['fee']]['amount']) }}</dd></div>
            </dl>
            <a class="button" href="{{ route('appointment', ['doctor' => $key]) }}">Request a visit</a>
        </article>
    @endforeach
</div>
@endsection
