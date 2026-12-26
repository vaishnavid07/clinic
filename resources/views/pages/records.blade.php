@extends('layouts.app')
@section('title', 'Medical records')
@section('description', 'How to see your medical records and get copies.')
@section('heading', 'Medical records')
@section('lead', 'You can see your records and case papers, and take copies.')
@section('content')
<div class="wrap section narrow prose">
    <h2>How to ask</h2>
    <ol>
        <li>Come to reception, or write to {{ $clinic['email'] }}. Please do not email reports or health details.</li>
        <li>Give your name, mobile number and the approximate date of your visit.</li>
        <li>Show photo identification when you collect the copies.</li>
    </ol>
    <p>We provide copies within 72 hours of your request.</p>
    <h2>Asking for someone else</h2>
    <p>Bring a signed letter from the patient and identification for both of you. A parent or guardian can ask for a child’s records.</p>
    <h2>Discharge card</h2>
    <p>If you were kept under observation, you will receive a discharge card when you leave. If you did not get one, reception can issue it.</p>
</div>
@endsection
