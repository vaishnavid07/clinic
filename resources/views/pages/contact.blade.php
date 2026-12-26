@extends('layouts.app')
@section('title', 'Contact')
@section('description', 'Address, phone number and opening hours.')
@section('heading', 'Contact')
@section('lead', 'Address, phone number and opening hours.')
@section('content')
<div class="wrap section split">
    <div class="prose">
        <h2>Address</h2>
        <address>{!! implode('<br>', array_map('e', $clinic['address'])) !!}</address>
        <h2>Phone and email</h2>
        @if ($clinic['demo'])
            <p>{{ $clinic['phone'] }}<br>{{ $clinic['email'] }}</p>
        @else
            <p><a href="tel:{{ preg_replace('/[^+0-9]/', '', $clinic['phone']) }}">{{ $clinic['phone'] }}</a><br>
            <a href="mailto:{{ $clinic['email'] }}">{{ $clinic['email'] }}</a></p>
        @endif
        <p>Email is not suitable for urgent problems or medical details.</p>
        <p><a class="button" href="{{ route('appointment') }}">Request a visit</a></p>
    </div>
    <div class="panel"><h2>Opening hours</h2>@include('partials.hours')</div>
</div>
@endsection
