@extends('layouts.app')
@php
    $t = $clinic['rates_text'][$lang];
    $ui = $clinic['rates_ui'][$lang];
    $updated = \Illuminate\Support\Carbon::parse($clinic['rates_updated'])->locale($lang);
    $effective = \Illuminate\Support\Carbon::parse($clinic['rates_effective'])->locale($lang);
@endphp
@section('title', $t['title'])
@section('description', $ui['description'])
@section('content')
<div class="rates-page" lang="{{ $lang }}" data-rates>
    <header class="rates-header">
        <div class="wrap rates-heading">
            <div>
                <p class="print-clinic" lang="en">{{ $clinic['name'] }}</p>
                <h1>{{ $t['title'] }}</h1>
                <p>{{ $ui['description'] }}</p>
                <div class="rates-meta">
                    <span>{{ $t['effective'] }} <time data-rate-effective datetime="{{ $effective->toDateString() }}">{{ $effective->translatedFormat('j F Y') }}</time></span>
                    <span>{{ $ui['updated'] }} <time datetime="{{ $updated->toDateString() }}">{{ $updated->translatedFormat('j F Y') }}</time></span>
                    @if ($clinic['demo'])<span class="rate-demo">{{ $ui['demo'] }}</span>@endif
                </div>
            </div>
            @include('partials.languages', ['page' => 'rates', 'label' => $ui['language']])
        </div>
    </header>

    <div class="wrap rates-shell">
        <div class="rate-toolbar" data-rates-controls hidden>
            <div>
                <label for="charge-search">{{ $ui['search'] }}</label>
                <div class="search-field">
                    @include('partials.icon', ['icon' => 'search'])
                    <input id="charge-search" type="search" placeholder="{{ $ui['placeholder'] }}" autocomplete="off" aria-controls="rate-schedule">
                </div>
            </div>
            <div>
                <label for="charge-category">{{ $ui['category'] }}</label>
                <select id="charge-category" aria-controls="rate-schedule">
                    <option value="">{{ $ui['all'] }}</option>
                    @foreach ($clinic['rates'] as $key => $group)
                        <option value="{{ $key }}">{{ $group['title'][$lang] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="rate-exports">
                <button class="button button-outline" type="button" data-print-rates>{{ $ui['print'] }}</button>
                <button class="button button-outline" type="button" data-download-rates>{{ $ui['download'] }}</button>
            </div>
        </div>
        <div class="rates-layout grid-12">
            <aside class="rates-sidebar">
                <nav class="rate-index" aria-labelledby="rate-index-title">
                    <h2 id="rate-index-title">{{ $ui['contents'] }}</h2>
                    <ul>
                        @foreach ($clinic['rates'] as $key => $group)
                            <li><a href="#{{ $key }}" data-rate-jump="{{ $key }}">{{ $group['title'][$lang] }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            </aside>
            <div class="rate-schedule" id="rate-schedule">
                <p class="result-count" role="status" data-rate-result data-result-template="{{ $ui['result'] }}" hidden></p>
                <div class="empty-state" data-rate-empty hidden>
                    <p>{{ $ui['empty'] }}</p>
                    <button type="button" class="button button-outline" data-reset-rates>{{ $ui['reset'] }}</button>
                </div>
                @foreach ($clinic['rates'] as $key => $group)
                    <section class="rate-group" data-rate-group="{{ $key }}" aria-labelledby="{{ $key }}">
                        <h2 id="{{ $key }}" tabindex="-1">{{ $group['title'][$lang] }}</h2>
                        <table class="rates" aria-labelledby="{{ $key }}" data-category="{{ $group['title'][$lang] }}">
                            <thead>
                                <tr><th scope="col">{{ $t['item'] }}</th><th scope="col">{{ $t['amount'] }}</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($group['items'] as $item)
                                    <tr data-rate-amount="{{ $item['amount'] }}" @if($lang !== 'en') data-rate-label="{{ $item['en'] }}" @endif><th scope="row">{{ $item[$lang] }}</th><td>₹{{ number_format($item['amount']) }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </section>
                @endforeach
                <section class="billing-note" aria-labelledby="billing-heading">
                    <h2 id="billing-heading">{{ $ui['billing'] }}</h2>
                    <p>{{ $t['note'] }}</p>
                    <a class="arrow-link" href="{{ route('billing') }}" hreflang="en">{{ $ui['billing_link'] }} @include('partials.icon', ['icon' => 'arrow'])</a>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
