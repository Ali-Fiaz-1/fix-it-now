@php
    $navigation = \App\Support\SiteMap::navigation();
    $currentPath = $path ?? '/';
    $metaTitle = $page['meta_title'] ?? 'Garage Door Repair in Tempe, AZ';
    $metaDescription = $page['meta'] ?? 'Residential and commercial garage door repair, installation, spring repair, and loading dock services in Tempe, AZ. Call (480) 858-0170. Emergency service available.';
    $canonical = 'https://fixitnowgaragedoors.com'.$currentPath;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f3ed">
    <title>{{ $metaTitle }} | Fix It Now Garage Doors</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonical }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <meta property="og:title" content="{{ $metaTitle }} | Fix It Now Garage Doors">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ asset('images/garage-architecture.webp') }}">
    @yield('preload')
    <script>document.documentElement.classList.add('js'); window.doorFallback = setTimeout(() => { document.documentElement.classList.add('entrance-finished'); document.documentElement.classList.remove('entrance-running'); const loader = document.getElementById('door-loader'); if (loader) loader.hidden = true; }, 5000);</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'HomeAndConstructionBusiness', 'name' => $business['name'], 'url' => 'https://fixitnowgaragedoors.com', 'telephone' => $business['phone_link'], 'email' => $business['email'], 'address' => ['@type' => 'PostalAddress', 'streetAddress' => '2401 W Southern Ave, Suite 250', 'addressLocality' => 'Tempe', 'addressRegion' => 'AZ', 'postalCode' => '85282', 'addressCountry' => 'US'], 'areaServed' => $business['areas'], 'openingHours' => 'Mo-Su 00:00-23:59'], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @yield('head')
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <div class="door-loader" id="door-loader" aria-hidden="true">
        <div class="loader-light"></div><div class="entry-door"><div class="door-inset inset-top"></div><div class="door-inset inset-bottom"></div><span class="door-plaque">FIX IT NOW<small>WELCOME HOME.</small></span><div class="handle-mount"><span class="entry-handle"></span><span class="keyhole"></span></div><span class="door-hinge hinge-top"></span><span class="door-hinge hinge-bottom"></span></div>
        <span class="loader-caption">OPENING THE WAY TO A BETTER DAY</span>
        <button class="skip-entrance" type="button" tabindex="-1">Skip intro ↗</button>
    </div>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand-link" href="{{ url('/') }}" aria-label="Fix It Now Garage Doors home"><x-brand /></a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-navigation"><span>Menu</span><i aria-hidden="true"></i></button>
            <nav id="main-navigation" aria-label="Main navigation">
                <ul class="nav-list">
                @foreach($navigation as $index => $group)
                    @if(!empty($group['items']))
                    <li class="nav-item has-menu">
                        <button class="nav-trigger" type="button" aria-expanded="false" aria-controls="nav-menu-{{ $index }}">{{ $group['label'] }} <i aria-hidden="true"></i></button>
                        <ul @class(['nav-menu', 'nav-menu-wide' => count($group['items']) > 7]) id="nav-menu-{{ $index }}">
                        @foreach($group['items'] as $item)
                            <li><a href="{{ $item['path'] }}" @if($item['path'] === $currentPath) aria-current="page" @endif>{{ $item['label'] }}</a></li>
                        @endforeach
                        </ul>
                    </li>
                    @else
                    <li class="nav-item"><a href="{{ $group['path'] }}" @if($group['path'] === $currentPath) aria-current="page" @endif>{{ $group['label'] }}</a></li>
                    @endif
                @endforeach
                </ul>
            </nav>
            <a class="header-phone" href="tel:{{ $business['phone_link'] }}"><span aria-hidden="true">↗</span> {{ $business['phone'] }}</a>
        </div>
    </header>
    <main id="main">@yield('content')</main>
    <footer>
        <div class="footer-main"><x-brand /><p>Opening doors.<br>Keeping life moving.</p><a href="tel:{{ $business['phone_link'] }}">{{ $business['phone'] }} ↗</a></div>
        <nav class="footer-nav" aria-label="Footer navigation">
        @foreach($navigation as $group)
            @if(!empty($group['items']))
            <div class="footer-column">
                <p class="footer-heading">{{ $group['label'] }}</p>
                <ul>@foreach($group['items'] as $item)<li><a href="{{ $item['path'] }}">{{ $item['label'] }}</a></li>@endforeach</ul>
            </div>
            @endif
        @endforeach
            <div class="footer-column">
                <p class="footer-heading">Company</p>
                <ul>@foreach($navigation as $group)@if(empty($group['items']))<li><a href="{{ $group['path'] }}">{{ $group['label'] }}</a></li>@endif @endforeach</ul>
            </div>
        </nav>
        <div class="footer-bottom"><span>© {{ date('Y') }} Fix It Now Garage Doors, LLC</span><span>Tempe, Arizona · Residential &amp; commercial</span><button type="button" id="replay-entrance">Replay door entrance ↗</button></div>
    </footer>
    <a class="mobile-call" href="tel:{{ $business['phone_link'] }}">Call Fix It Now <span>{{ $business['phone'] }} ↗</span></a>
</body>
</html>
