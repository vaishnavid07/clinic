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
        <p>{{ $clinic['phone'] }}<br>{{ $clinic['email'] }}</p>
        <p>Email is not suitable for urgent problems or medical details.</p>
        <p><a class="button" href="{{ route('appointment') }}">Request a visit</a></p>
    </div>
    <div class="panel"><h2>Opening hours</h2>@include('partials.hours')</div>
</div>
@endsection
