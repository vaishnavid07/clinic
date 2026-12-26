@extends('layouts.app')
@section('title', 'Complaints')
@section('description', 'How to make a complaint about the clinic and who will answer it.')
@section('heading', 'Complaints')
@section('lead', 'Tell us what went wrong. Making a complaint will not affect your treatment.')
@section('content')
@php $g = $clinic['grievance_officer']; @endphp
<div class="wrap section split">
    <div>
        @if (session('reference'))
            <div class="success" role="status"><h2>Your complaint has been recorded</h2><p>Reference number: <strong>{{ session('reference') }}</strong></p><p>Please write this down. We will reply within {{ $g['acknowledge'] }}.</p></div>
        @else
            <form method="post" action="{{ route('grievance.store') }}">
                @csrf
                @include('partials.form-errors')
                @include('partials.field', ['name' => 'name', 'label' => 'Your name', 'autocomplete' => 'name'])
                @include('partials.field', ['name' => 'phone', 'label' => 'Mobile number', 'type' => 'tel', 'autocomplete' => 'tel'])
                @include('partials.field', ['name' => 'category', 'label' => 'What is it about?', 'type' => 'select', 'options' => \App\Models\Complaint::CATEGORIES])
                @include('partials.field', ['name' => 'visit_date', 'label' => 'Date of visit', 'type' => 'date', 'required' => false, 'max' => now()->toDateString()])
                @include('partials.field', ['name' => 'details', 'label' => 'What happened?', 'type' => 'textarea', 'hint' => 'Leave out medical details that are not needed to explain the problem.'])
                @include('partials.consent', ['text' => 'I agree to the clinic using these details to look into my complaint and contact me.'])
                <button class="button" type="submit">Send complaint</button>
            </form>
        @endif
    </div>
    <div class="prose">
        <div class="panel">
            <h2>Patient grievance officer</h2>
            <p><strong>{{ $g['name'] }}</strong><br>{{ $g['phone'] }}<br>{{ $g['email'] }}</p>
            <p>First reply within {{ $g['acknowledge'] }}. Outcome within {{ $g['resolve'] }}.</p>
        </div>
        <h2>In person</h2>
        <p>Ask reception for the complaint register and write your complaint in it.</p>
        <h2>If you are not satisfied</h2>
        <p>You can take a complaint about a doctor’s conduct to the Maharashtra Medical Council. The state is also to set up its own complaint system for clinics, and we will add its details here once it is running.</p>
    </div>
</div>
@endsection
