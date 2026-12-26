@extends('layouts.app')
@section('title', 'Terms of use')
@section('description', 'Terms for using this website.')
@section('heading', 'Terms of use')
@section('lead', 'What this website is for, and what it is not.')
@section('content')
<div class="wrap section narrow prose">
    <h2>General information only</h2>
    <p>This website describes the clinic. It does not give a diagnosis or replace a consultation, and reading it does not make you a patient of the clinic.</p>
    <h2>Visit requests</h2>
    <p>Sending a request does not book a visit. A visit is booked when reception confirms it.</p>
    <h2>Results of treatment</h2>
    <p>Results differ from person to person. Nothing here is a promise of cure or of a particular outcome.</p>
    <h2>Rates</h2>
    <p>The charges on the <a href="{{ route('rates') }}">rates page</a> apply from the date shown there. If they differ from the list at reception, tell us and we will charge the lower amount.</p>
</div>
@endsection
