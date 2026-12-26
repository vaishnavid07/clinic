@extends('layouts.app')
@section('title', 'Registration certificate')
@section('description', 'Registration details of the clinic.')
@section('heading', 'Registration certificate')
@section('lead', 'The clinic’s registration details. The certificate is also displayed at reception.')
@section('content')
@php $r = $clinic['registration']; @endphp
<div class="wrap section narrow">
    <dl class="facts registration-details">
        @foreach (['Name of establishment' => $clinic['name'], 'Registration number' => $r['number'], 'Type of registration' => $r['type'], 'Category' => $r['category'], 'System of medicine' => $r['system'], 'Owner' => $r['owner'], 'Registering authority' => $r['authority'], 'Date of issue' => $r['issued'], 'Valid until' => $r['valid_until'], 'Address' => implode(', ', $clinic['address'])] as $label => $value)
            <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
        @endforeach
    </dl>
    @if ($r['certificate_file'])<p><a class="button" href="{{ asset($r['certificate_file']) }}">View the certificate</a></p>@endif
</div>
@endsection
