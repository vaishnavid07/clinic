@extends('layouts.app')
@section('title', 'Estimates and billing')
@section('description', 'How estimates, additional charges and itemised bills work at the clinic.')
@section('heading', 'Estimates and billing')
@section('lead', 'How we explain costs before treatment and what your bill includes.')
@section('content')
@php $sample = ['consult_general', 'dressing', 'injection']; @endphp
<div class="wrap section split">
    <div class="prose">
        <h2>Before treatment</h2>
        <p>The doctor explains the proposed tests and treatment and tells you the estimated cost. The estimate may be revised as treatment progresses.</p>
        <h2>If something extra is needed</h2>
        <p>Complications or additional procedures can add to the cost. We give you a written estimate and ask for your consent before adding any charge. The only exception is an emergency.</p>
        <h2>Your bill</h2>
        <p>Every patient receives an itemised bill. If you want more detail, ask reception for a full break-up of the charges. No item will be above the <a href="{{ route('rates') }}">published rate</a>.</p>
        <h2>If the bill looks wrong</h2>
        <p>Ask at reception first. If that does not settle it, <a href="{{ route('grievance') }}">make a complaint</a>.</p>
    </div>
    <div class="panel">
        <h2>Example of an itemised bill</h2>
        <table class="rates">
            <thead><tr><th scope="col">Item</th><th scope="col">Amount</th></tr></thead>
            <tbody>@foreach ($sample as $key)<tr><td>{{ $rateItems[$key]['en'] }}</td><td>₹{{ number_format($rateItems[$key]['amount']) }}</td></tr>@endforeach</tbody>
            <tfoot><tr><th scope="row">Total</th><td>₹{{ number_format(array_sum(array_map(fn ($key) => $rateItems[$key]['amount'], $sample))) }}</td></tr></tfoot>
        </table>
    </div>
</div>
@endsection
