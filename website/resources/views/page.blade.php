@extends('layouts.app')

@php
    $crumbs = \App\Support\SiteMap::breadcrumbs($path);
    $index = $page['index'] ?? [];
@endphp

@section('head')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => collect($crumbs)->values()->map(fn ($crumb, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $crumb[1], 'item' => 'https://fixitnowgaragedoors.com'.$crumb[0]])->all()], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endsection

@section('content')
<article class="page">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ol>
        @foreach($crumbs as $i => [$crumbPath, $crumbLabel])
            <li>@if($loop->last)<span aria-current="page">{{ $crumbLabel }}</span>@else<a href="{{ $crumbPath }}">{{ $crumbLabel }}</a><span aria-hidden="true">/</span>@endif</li>
        @endforeach
        </ol>
    </nav>

    <header class="page-header">
        <p class="eyebrow"><span class="status-dot"></span> {{ strtoupper($page['lead'] ?? 'Fix It Now') }}</p>
        <h1>{{ $page['title'] }}</h1>
        <p class="page-intro">{{ $page['intro'] }}</p>
        <div class="page-actions">
            <a class="button button-dark" href="tel:{{ $business['phone_link'] }}">Call {{ $business['phone'] }} <span>↗</span></a>
            <a class="text-link" href="mailto:{{ $business['email'] }}">Email us <span>↗</span></a>
        </div>
    </header>

    @if(!empty($page['points']))
    <section class="page-points" aria-label="What this covers">
        <ul>
        @foreach($page['points'] as $point)
            <li data-reveal><span class="point-number">0{{ $loop->iteration }}</span><p>{{ $point }}</p></li>
        @endforeach
        </ul>
    </section>
    @endif

    @if($index)
    <section class="page-index section" aria-labelledby="index-title">
        <h2 id="index-title">Explore</h2>
        <div class="index-grid">
        @foreach($index as $childPath)
            @php $child = \App\Support\SiteMap::find($childPath); @endphp
            <a class="index-card" href="{{ $childPath }}" data-reveal>
                <span class="index-number">0{{ $loop->iteration }}</span>
                <h3>{{ $child['nav'] ?? $child['title'] }}</h3>
                <p>{{ $child['intro'] }}</p>
                <span class="index-go" aria-hidden="true">↗</span>
            </a>
        @endforeach
        </div>
    </section>
    @endif

    @if(!empty($page['faqs']))
    <section class="section faq-section" aria-labelledby="page-faq-title">
        <div data-reveal><h2 id="page-faq-title">Common questions</h2></div>
        <div class="faq-list">
        @foreach($business['faqs'] as [$question, $answer])
            <details data-reveal><summary>{{ $question }}<span class="plus" aria-hidden="true">+</span></summary><p>{{ $answer }}</p></details>
        @endforeach
        </div>
    </section>
    @endif

    @if(!empty($page['empty']))
    <section class="section page-empty" data-reveal>
        <p>{{ $page['empty'] }}</p>
    </section>
    @endif

    @if(!empty($page['contact']))
    <section class="section contact-details" aria-labelledby="contact-details-title">
        <h2 id="contact-details-title" class="sr-only">Contact details</h2>
        <div class="contact-grid">
            <div data-reveal><p class="eyebrow">CALL</p><a class="contact-phone" href="tel:{{ $business['phone_link'] }}">{{ $business['phone'] }} ↗</a><p>Emergency service available 24/7.</p></div>
            <div data-reveal><p class="eyebrow">EMAIL</p><a href="mailto:{{ $business['email'] }}">{{ $business['email'] }} ↗</a></div>
            <div data-reveal><p class="eyebrow">VISIT</p><address>2401 W Southern Ave, Suite 250<br>Tempe, AZ 85282</address><a class="directions" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($business['address']) }}" target="_blank" rel="noopener noreferrer">Get directions ↗</a></div>
        </div>
    </section>
    @endif

    @isset($page['city'])
    <section class="section areas-section" aria-labelledby="local-title">
        <div data-reveal>
            <p class="eyebrow">06 / IN {{ strtoupper($page['city']) }}</p>
            <h2 id="local-title">What we handle<br><span>in {{ $page['city'] }}.</span></h2>
            <p>Start with {{ strtolower($page['focus']) }}, or call about anything else on your door.</p>
            <a class="text-link" href="{{ $page['focus_path'] }}">{{ $page['focus'] }} <span>↗</span></a>
        </div>
        <div class="area-grid" data-reveal>
        @foreach($business['services'] as $service)
            <a href="{{ $service['path'] }}"><span>{{ $service['title'] }}</span><span>↗</span></a>
        @endforeach
        </div>
    </section>
    @endisset

    <section class="contact-section" aria-labelledby="page-cta-title">
        <div data-reveal>
            <p class="eyebrow"><span class="status-dot"></span> LET’S OPEN UP YOUR DAY</p>
            <h2 id="page-cta-title">Door not working?<br><span>Let’s fix it now.</span></h2>
            <a class="contact-phone" href="tel:{{ $business['phone_link'] }}">{{ $business['phone'] }} <span>↗</span></a>
            <p>Emergency services available 24/7.<br>No extra emergency-service charge.</p>
        </div>
        <div class="contact-info" data-reveal>
            <div><p class="eyebrow">PREFER TO EMAIL?</p><a href="mailto:{{ $business['email'] }}">{{ $business['email'] }} ↗</a></div>
            <div><p class="eyebrow">BASED IN TEMPE</p><address>2401 W Southern Ave, Suite 250<br>Tempe, AZ 85282</address><a class="directions" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($business['address']) }}" target="_blank" rel="noopener noreferrer">Get directions ↗</a></div>
            <div class="contact-door-lines" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
        </div>
    </section>
</article>
@endsection
