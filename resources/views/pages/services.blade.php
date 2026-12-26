@extends('layouts.app')
@section('title', 'Services')
@section('description', 'Services available at the clinic and the published charge for each.')
@section('heading', 'Services')
@section('lead', 'What we provide, with the main charge for each service.')
@section('content')
<div class="wrap section">
    <div class="rows">
        @foreach ($clinic['services'] as $service)
            <div><h2>{{ $service['name'] }}</h2><p>{{ $service['text'] }}</p><p class="price">₹{{ number_format($rateItems[$service['rate']]['amount']) }}<small>{{ $rateItems[$service['rate']]['en'] }}</small></p></div>
        @endforeach
    </div>
    <p><a class="text-link" href="{{ route('rates') }}">Full list of rates and charges</a></p>
</div>
@endsection
