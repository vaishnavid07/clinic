@extends('layouts.app')
@section('title', 'Privacy notice')
@section('description', 'What personal data this website collects, why, and what you can ask us to do with it.')
@section('heading', 'Privacy notice')
@section('lead', 'What this website collects, why, and what you can ask us to do.')
@section('content')
@php $g = $clinic['grievance_officer']; @endphp
<div class="wrap section narrow prose">
    <h2>What we collect and why</h2>
    <ul>
        <li><strong>Visit requests:</strong> name, mobile number, doctor and date, used to arrange your visit.</li>
        <li><strong>Complaints:</strong> name, mobile number, date of visit and what you tell us, used to look into the complaint and reply.</li>
    </ul>
    <p>We ask for your consent on each form and do not use these details for advertising.</p>
    <h2>Cookies</h2>
    <p>The site sets cookies only to keep its forms secure and working. It has no advertising or analytics cookies.</p>
    <h2>Who can see it</h2>
    <p>Only clinic staff who need the details, and the company that hosts this website on our behalf. We disclose information to others only when the law requires it.</p>
    <h2>How long we keep it</h2>
    <p>We delete details sent through this website when they are no longer needed for the purpose above, unless the law requires us to keep them. Medical records made during your visit are kept separately.</p>
    <h2>Your choices</h2>
    <p>You can ask for a summary of your data, have it corrected or erased, withdraw your consent, or name someone to act for you if you die or become unable to. Withdrawing consent does not affect what was done before.</p>
    <p>Write to {{ $g['name'] }} at {{ $g['email'] }} or call {{ $g['phone'] }}. If we do not resolve your concern, you can complain to the Data Protection Board of India.</p>
    <h2>Children</h2>
    <p>A parent or guardian should fill in the forms for anyone under 18.</p>
</div>
@endsection
