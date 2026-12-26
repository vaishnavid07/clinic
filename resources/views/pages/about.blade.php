@extends('layouts.app')
@section('title', 'About the clinic')
@section('description', 'Who runs the clinic, what it provides and what it does not.')
@section('heading', 'About the clinic')
@section('lead', 'Who runs the clinic, what we provide, and what we do not.')
@section('content')
<div class="wrap section split">
    <div class="prose">
        <h2>What we are</h2>
        <p>{{ $clinic['name'] }} sees out-patients only. You come in, see a doctor, and go home the same day. We have an observation bed for short monitoring, but no overnight admission, operating theatre or intensive care.</p>
        <h2>When we refer you</h2>
        <p>If you need care we cannot provide, we give you a referral note that explains your condition and what has been done so far. You decide which hospital to go to.</p>
        <h2>Medicines and tests</h2>
        <p>You are free to buy medicines from any shop and to have tests done at any laboratory.</p>
    </div>
    <dl class="facts panel">
        <div><dt>Type of establishment</dt><dd>{{ $clinic['registration']['category'] }}</dd></div>
        <div><dt>System of medicine</dt><dd>{{ $clinic['registration']['system'] }}</dd></div>
        <div><dt>Owner</dt><dd>{{ $clinic['registration']['owner'] }}</dd></div>
        <div><dt>Registration number</dt><dd><a href="{{ route('registration') }}">{{ $clinic['registration']['number'] }}</a></dd></div>
    </dl>
</div>
@endsection
