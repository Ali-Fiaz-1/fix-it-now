@extends('layouts.app')
@section('preload')<link rel="preload" as="image" href="{{ asset('images/garage-architecture.webp') }}" fetchpriority="high">@endsection
@section('content')
<section class="hero" aria-labelledby="hero-title">
    <div class="hero-copy">
        <p class="eyebrow"><span class="status-dot"></span> TEMPE, ARIZONA & THE SURROUNDING VALLEY</p>
        <h1 id="hero-title">Good days<br>start with a<br><span>working door.</span></h1>
        <p class="hero-description">Life doesn’t stop for a broken garage door.<br class="desktop-break"> Neither do we. Repairs and installations for<br class="desktop-break"> your home, your business, and your peace of mind.</p>
        <div class="hero-actions"><a class="button button-dark" href="tel:{{ $business['phone_link'] }}">Let’s fix your door <span>↗</span></a><a class="text-link" href="#services">Explore services <span>↓</span></a></div>
        <div class="hero-note"><span class="sun-icon" aria-hidden="true">✳</span><p><strong>Around the clock. Around the Valley.</strong><br>24/7 emergency service. No extra emergency fee.</p></div>
    </div>
    <div class="hero-visual">
        <img src="{{ asset('images/garage-architecture.webp') }}" alt="Architectural illustration of a modern Arizona home with a charcoal sectional garage door" width="1536" height="1024" fetchpriority="high">
        <div class="photo-shade"></div>
        <div class="image-caption"><span>GOOD DESIGN. SMOOTH OPERATION.</span><span>01 / HOME</span></div>
        <a class="emergency-tab" href="tel:{{ $business['phone_link'] }}"><span class="tab-top">DOOR TROUBLE?</span><strong>We’re on<br>your side.</strong><span class="tab-bottom">Call anytime <b>↗</b></span></a>
        <span class="image-credit">Architectural inspiration</span>
    </div>
    <a class="scroll-cue" href="#services"><span class="scroll-line"></span> A LITTLE SCROLL. A LOT OF POSSIBILITIES. <span>↓</span></a>
</section>
<div class="page-sections">
    <div class="assurance-strip"><span><b>01</b> Residential & commercial</span><span><b>02</b> Repair & installation</span><span><b>03</b> Emergency service, 24/7</span><span><b>04</b> Based right here in Tempe</span></div>
    <section class="section services" id="services" aria-labelledby="services-title">
        <div class="section-heading" data-reveal><div><p class="eyebrow">01 / WHAT WE DO</p><h2 id="services-title">Every door.<br><span>A way forward.</span></h2></div><p>From the first lift of the morning to the last delivery of the day, we help your doors do their job.</p></div>
        <div class="service-grid">
        @foreach($business['services'] as $service)
            <article class="service-card" id="{{ $service['id'] }}" data-reveal>
                <div class="service-top"><x-door-icon /><span>0{{ $loop->iteration }}</span></div>
                <p class="eyebrow">{{ $service['tag'] }}</p><h3>{{ $service['title'] }}</h3><p>{{ $service['description'] }}</p>
                <details class="service-details"><summary>Explore this service <span aria-hidden="true">↗</span></summary><div><p>{{ $service['detail'] }}</p><a href="tel:{{ $business['phone_link'] }}">Talk to us about your door ↗</a></div></details>
            </article>
        @endforeach
        </div>
    </section>
    <section class="commercial-section" id="commercial-services" aria-labelledby="commercial-title">
        <div class="commercial-intro" data-reveal><p class="eyebrow">02 / BEYOND THE GARAGE</p><h2 id="commercial-title">Your business<br>has a lot of<br><span>moving parts.</span></h2><p>We help keep them moving. One team for your commercial doors, loading docks, and the equipment around them.</p><a class="button button-orange" href="#contact">Talk commercial services <span>↗</span></a>
        <div class="warehouse" aria-hidden="true"><div class="warehouse-roof"></div><div class="warehouse-label">KEEP BUSINESS MOVING</div><div class="warehouse-bays">@for($i=1;$i<=3;$i++)<div class="warehouse-bay"><span>0{{ $i }}</span><div class="warehouse-opening"><div class="warehouse-shutter"></div><span class="warehouse-arrow">↗</span></div><i></i><i></i></div>@endfor</div><div class="warehouse-ground"></div></div></div>
        <div class="commercial-list">@foreach($business['commercial'] as [$title, $description])<details data-reveal><summary><span class="list-number">0{{ $loop->iteration }}</span><h3>{{ $title }}</h3><span class="plus" aria-hidden="true">+</span></summary><div><p>{{ $description }}</p><a href="tel:{{ $business['phone_link'] }}">Discuss your service needs ↗</a></div></details>@endforeach</div>
    </section>
    <section class="section about-section" id="about" aria-labelledby="about-title">
        <div class="about-visual" data-reveal><div class="about-frame"><div class="mini-door-scene"><div class="mini-door"><span class="mini-handle"></span></div><span class="mini-message">A better day<br>is on the<br>other side.<span>↗</span></span></div></div><button class="door-demo-button" type="button" aria-expanded="false">Open a little possibility <span>↗</span></button></div>
        <div class="about-copy" data-reveal><p class="eyebrow">03 / YOUR LOCAL DOOR PEOPLE</p><h2 id="about-title">The right fix.<br>The right people.</h2><p class="large-copy">A working door is a small thing that makes a big difference. We take that seriously.</p><p>At Fix It Now Garage Doors, our commitment is simple: quality work at a fair price, respect for every customer, and care for the homes and businesses we serve.</p><div class="values"><p><span>↗</span> Honest conversations about what your door needs.</p><p><span>↗</span> Residential and commercial experience.</p><p><span>↗</span> Emergency help without an extra emergency fee.</p></div><a class="text-link" href="#contact">Get to know your local team <span>↗</span></a></div>
    </section>
    <section class="process-section section" aria-labelledby="process-title"><div class="section-heading" data-reveal><div><p class="eyebrow">04 / LET’S GET IT SORTED</p><h2 id="process-title">Less door trouble.<br><span>More getting on with life.</span></h2></div></div><div class="process-grid">@foreach([['Give us a call.', 'Tell us what’s happening and where you are. We’ll discuss your service needs and availability.'], ['Get a clear next step.', 'We assess the door, explain the issue, and discuss the work and price with you.'], ['Get back to your day.', 'From a repair to a replacement, we help restore a door that works for your space.']] as [$title, $description])<div data-reveal><span class="step-number">0{{ $loop->iteration }}</span><h3>{{ $title }}</h3><p>{{ $description }}</p></div>@endforeach</div></section>
    <section class="section areas-section" id="service-areas" aria-labelledby="areas-title"><div data-reveal><p class="eyebrow">05 / CLOSE TO HOME</p><h2 id="areas-title">Tempe roots.<br><span>Valley-wide service.</span></h2><p>For homes, warehouses, and everything in between.<br>Call to confirm service at your location.</p><a class="text-link" href="{{ $business['google'] }}" target="_blank" rel="noopener noreferrer">Find us on Google <span>↗</span></a></div><div class="area-grid" data-reveal>@foreach($business['areas'] as $area)<a href="tel:{{ $business['phone_link'] }}" aria-label="Call about garage door service in {{ $area }}, Arizona"><span>{{ $area }}<small>AZ</small></span><span>↗</span></a>@endforeach</div></section>
    <section class="section faq-section" id="faqs" aria-labelledby="faq-title"><div data-reveal><p class="eyebrow">06 / GOOD QUESTIONS</p><h2 id="faq-title">Before you<br><span>open the door.</span></h2><p>Have something else in mind?<br>We’re a phone call away.</p><a class="text-link" href="tel:{{ $business['phone_link'] }}">{{ $business['phone'] }} <span>↗</span></a></div><div class="faq-list">@foreach($business['faqs'] as [$question, $answer])<details data-reveal><summary>{{ $question }}<span class="plus" aria-hidden="true">+</span></summary><p>{{ $answer }}</p></details>@endforeach</div></section>
    <section class="contact-section" id="contact" aria-labelledby="contact-title"><div data-reveal><p class="eyebrow"><span class="status-dot"></span> LET’S OPEN UP YOUR DAY</p><h2 id="contact-title">Door not working?<br><span>Let’s fix it now.</span></h2><a class="contact-phone" href="tel:{{ $business['phone_link'] }}">{{ $business['phone'] }} <span>↗</span></a><p>Emergency services available 24/7.<br>No extra emergency-service charge.</p></div><div class="contact-info" data-reveal><div><p class="eyebrow">PREFER TO EMAIL?</p><a href="mailto:{{ $business['email'] }}">{{ $business['email'] }} ↗</a></div><div><p class="eyebrow">BASED IN TEMPE</p><address>2401 W Southern Ave, Suite 250<br>Tempe, AZ 85282</address><a class="directions" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($business['address']) }}" target="_blank" rel="noopener noreferrer">Get directions ↗</a></div><div class="contact-door-lines" aria-hidden="true"><i></i><i></i><i></i><i></i></div></div></section>
</div>
@endsection

