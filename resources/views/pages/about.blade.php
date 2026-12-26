@extends('layouts.app')
@section('title', 'About the clinic')
@section('description', 'Who runs the clinic, what it provides and what it does not.')
@section('heading', 'About the clinic')
@section('lead', 'Outpatient care, referrals and clinic ownership.')
@section('content')
<div class="wrap section split">
    <div class="prose">
        <h2>Outpatient care</h2>
        <p>{{ $clinic['name'] }} sees out-patients only. Patients go home the same day. We have an observation bed for short monitoring, but no overnight admission, operating theatre or intensive care.</p>
        <h2>When we refer you</h2>
        <p>If you need care we cannot provide, we give you a referral note that explains your condition and what has been done so far. You decide which hospital to go to.</p>
        <h2>Medicines and tests</h2>
        <p>You are free to buy medicines from any shop and to have tests done at any laboratory.</p>
    </div>
    <dl class="facts panel">
        <div><dt>Type of establishment</dt><dd>{{ $clinic['registration']['category'] }}</dd></div>
        <div><dt>System of medicine</dt><dd>{{ $clinic['registration']['system'] }}</dd></div>
        <div><dt>Owner</dt><dd>{{ $clinic['registration']['owner'] }}</dd></div>
        <div><dt>Registration number</dt><dd><a href="{{ route('registration') }}">{{ $clinic['registration']['number'] }}</a></dd></div>
    </dl>
</div>
<div class="wrap narrow after" id="photo-credits">
    <details class="credits">
        <summary>Photography credits</summary>
        <ul>
            <li><a href="https://www.pexels.com/photo/professional-female-doctor-portrait-in-clinic-32428850/">Hero portrait by Dr Haror’s Wellness</a>, photographed in Delhi and cropped for the site.</li>
            <li>Family photographs by <a href="https://www.pexels.com/photo/mother-and-child-in-traditional-indian-attire-outdoors-34653642/">the Amritdev</a> and <a href="https://www.pexels.com/photo/a-woman-with-a-child-12153361/">Ganesh Adyapady</a>. Illustrative clinician portraits cropped from a <a href="https://www.pexels.com/photo/healthcare-professionals-at-fertility-clinic-in-ahmedabad-36035002/">photograph by Mayflower Fertility</a>. These photographs are used under the <a href="https://www.pexels.com/license/">Pexels License</a>.</li>
            <li><a href="https://unsplash.com/photos/doctor-consults-with-patient-in-medical-office-iyeUwItlIPk">Consultation by Vitaly Gariev</a> and <a href="https://unsplash.com/photos/three-red-chairs-in-a-waiting-room-by-window-2d3cHa8RMSY">waiting area by Adhitya Sibikumar</a>, both under the <a href="https://unsplash.com/license">Unsplash License</a>.</li>
        </ul>
    </details>
</div>
@endsection
