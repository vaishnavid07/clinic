@extends('layouts.app')
@section('title', 'Statutory information')
@section('description', 'Index of the information the clinic publishes under the Maharashtra Clinical Establishments (Registration and Regulation) Bill, 2026.')
@section('heading', 'Statutory information')
@section('lead', 'Where to find the information described in the Maharashtra Clinical Establishments (Registration and Regulation) Bill, 2026.')
@section('content')
<div class="wrap section">
    <p class="note">Both Houses of the Maharashtra Legislature passed the Bill in December 2026. It takes effect on a date the State Government will notify. Detailed rules and forms are still to come, and we will update these pages when they are published.</p>
    <table class="index">
        <thead><tr><th scope="col">Information</th><th scope="col">Section</th></tr></thead>
        <tbody>
        @foreach ([
            ['registration', 'Registration certificate', '11(1)(a)'],
            ['rates', 'Rates and charges in Marathi, Hindi and English', '11(1)(b)'],
            ['doctors', 'Doctors’ names, qualifications and registration numbers', '11(1)(c)'],
            ['billing', 'Estimates, itemised bills and additional charges', '11(2)'],
            ['rights', 'Charter of patients’ rights in Marathi, Hindi and English', '13(1)'],
            ['records', 'Medical records and discharge cards', '13(1)(b), (h)'],
            ['grievance', 'Complaints', '13(1)(i), 45'],
            ['emergency', 'Emergency care', '10(2), (3)'],
        ] as [$route, $label, $section])
            <tr><td><a href="{{ route($route) }}">{{ $label }}</a></td><td>{{ $section }}</td></tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
