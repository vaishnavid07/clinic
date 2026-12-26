@extends('layouts.app')
@section('title', 'Request a visit')
@section('description', 'Ask for an appointment with a doctor at the clinic.')
@section('heading', 'Request a visit')
@section('lead', 'Choose a doctor and a day. Reception will call you to confirm the time.')
@section('content')
@php $asked = request()->query('doctor'); @endphp
<div class="wrap section split">
    <div>
        @if (session('reference'))
            <div class="success" role="status"><h2>We have your request</h2><p>Reference number: <strong>{{ session('reference') }}</strong></p><p>Reception will call to confirm your visit.</p></div>
        @else
            <form method="post" action="{{ route('appointment.store') }}">
                @csrf
                @include('partials.form-errors')
                @include('partials.field', ['name' => 'name', 'label' => 'Patient’s name', 'autocomplete' => 'name'])
                @include('partials.field', ['name' => 'phone', 'label' => 'Mobile number', 'type' => 'tel', 'autocomplete' => 'tel'])
                @include('partials.field', ['name' => 'doctor', 'label' => 'Doctor', 'type' => 'select', 'selected' => is_string($asked) ? $asked : '', 'options' => array_map(fn ($d) => $d['name'].', '.$d['specialty'], $clinic['doctors'])])
                @include('partials.field', ['name' => 'date', 'label' => 'Preferred date', 'type' => 'date', 'min' => now()->toDateString(), 'max' => now()->addDays(60)->toDateString()])
                @include('partials.consent', ['text' => 'I agree to the clinic using these details to arrange this visit.'])
                <button class="button" type="submit">Send request</button>
            </form>
        @endif
    </div>
    <div class="panel">
        <h2>Consultation hours</h2>
        @php $dayNames = [1 => 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']; @endphp
        <dl class="facts">
            @foreach ($clinic['doctors'] as $doctor)
                <div><dt>{{ $doctor['name'] }}</dt><dd>{{ implode(', ', array_map(fn ($d) => $dayNames[$d], $doctor['days'])) }}<br>{{ $doctor['time'] }}<br>₹{{ number_format($rateItems[$doctor['fee']]['amount']) }}</dd></div>
            @endforeach
        </dl>
        <p>In an emergency do not use this form. Call <a href="tel:108">108</a>.</p>
    </div>
</div>
@endsection
