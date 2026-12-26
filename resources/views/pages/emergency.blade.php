@extends('layouts.app')
@section('title', 'Emergency care')
@section('description', 'What the clinic does when someone arrives in an emergency.')
@section('heading', 'Emergency care')
@section('lead', 'For chest pain, trouble breathing, heavy bleeding or loss of consciousness, call for an ambulance now.')
@section('content')
<div class="wrap section emergency-layout">
    <div class="numbers" aria-label="Emergency phone numbers" role="group">
        <a href="tel:108"><strong>108</strong> <span>Ambulance</span></a>
        <a href="tel:112"><strong>112</strong> <span>All emergencies</span></a>
    </div>
    <div class="prose">
        <h2>If you come to the clinic</h2>
        <p>Emergency patients are seen first. Within the staff and equipment we have, we examine you at once and give first aid and basic life support to stabilise you. We do this without asking whether you can pay.</p>
        <h2>Moving you to a hospital</h2>
        <p>We are an out-patient clinic and cannot provide critical care. As soon as possible we will advise the nearest suitable hospital and give you a referral note about your condition.</p>
    </div>
</div>
@endsection
