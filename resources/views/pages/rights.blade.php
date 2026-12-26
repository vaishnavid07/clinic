@extends('layouts.app')
@php $t = $clinic['rights_text'][$lang]; @endphp
@section('title', $t['title'])
@section('description', 'The charter of patients’ rights in Marathi, Hindi and English.')
@section('content')
<div lang="{{ $lang }}">
    <div class="page-head"><div class="wrap">
        <h1>{{ $t['title'] }}</h1>
        <p>{{ $t['intro'] }}</p>
        @include('partials.languages', ['page' => 'rights'])
    </div></div>
    <div class="wrap section narrow">
        <ol class="charter">@foreach ($clinic['rights'] as $right)<li>{{ $right[$lang] }}</li>@endforeach</ol>
    </div>
</div>
<div class="wrap narrow after">
    <p>If you feel one of these rights was not respected, <a href="{{ route('grievance') }}">make a complaint</a>.</p>
</div>
@endsection
