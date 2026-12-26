@extends('layouts.app')
@php $t = $clinic['rates_text'][$lang]; @endphp
@section('title', $t['title'])
@section('description', 'Rates and charges for consultations, procedures, investigations and facilities, in Marathi, Hindi and English.')
@section('content')
<div lang="{{ $lang }}">
    <div class="page-head"><div class="wrap">
        <h1>{{ $t['title'] }}</h1>
        <p>{{ $t['effective'] }}: {{ $clinic['rates_effective'] }}</p>
        @include('partials.languages', ['page' => 'rates'])
    </div></div>
    <div class="wrap section narrow">
        <p class="note">{{ $t['note'] }}</p>
        <table class="rates">
            <thead><tr><th scope="col">{{ $t['item'] }}</th><th scope="col">{{ $t['amount'] }}</th></tr></thead>
            @foreach ($clinic['rates'] as $group)
                <tbody>
                    <tr class="group"><th colspan="2" scope="rowgroup">{{ $group['title'][$lang] }}</th></tr>
                    @foreach ($group['items'] as $item)<tr><td>{{ $item[$lang] }}</td><td>₹{{ number_format($item['amount']) }}</td></tr>@endforeach
                </tbody>
            @endforeach
        </table>
    </div>
</div>
@endsection
