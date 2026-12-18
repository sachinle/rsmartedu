@extends('layouts.app')

@section('title', 'Placements | Raise Smart Intellect')

@push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-5.15.4/css/all.css') }}" />
    <link rel="stylesheet" href="{{ versioned_asset('css/home-modern.css') }}" media="all" />
    <link rel="stylesheet" href="{{ versioned_asset('css/pages-modern.css') }}" media="all" />
@endpush

@php
    $row1 = ['HCL.webp','nimble.png','chainsys.png','Qualitest.png','capgemini.webp','Wipro.webp','infosys.webp','Ibm.webp','tcs.webp','intellipaat.webp','paloalto.webp','zappy.webp'];
    $row2 = ['vivnovation.webp','ust.webp','tvs.webp','turing.webp','trustt.webp','tafe.webp','servicenow.webp','valuemomentum.webp','autodesk.webp','abluva.webp','zoho.webp','rently.webp'];
@endphp

@section('content')
<div class="rgu-home">
    {{-- 1. HERO KPI BANNER --}}
    <section class="rgu-panel rgu-panel--plum rgu-spotlight rgu-section" style="padding: 56px 0;">
        <div class="rgu-container">
            <div class="rgu-head-center">
                <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Placements</span>
                <h1 class="rgu-hero__heading" style="margin: 0 auto 12px; max-width: 760px;">
                    Discover Yourself, <span class="rgu-title-gradient">Find Your Perfect Fit</span>
                </h1>
                <p class="rgu-subtitle" style="margin: 0 auto 24px;">
                    Intensive placement training from Day 1, with eligibility for super-dream category recruiters and hand-holding by our Centre of Excellence.
                </p>
                <button type="button" class="rgu-btn rgu-btn--accent" onclick="openEnquiry()">Secure Your Spot <i class="fas fa-arrow-right"></i></button>
            </div>

            <div class="rgu-kpi-strip rgu-reveal" style="margin-top: 32px; margin-bottom: 0;">
                <div class="rgu-kpi-box"><div class="rgu-kpi-box__num" data-count="58" data-prefix="₹" data-suffix=" LPA">₹58 LPA</div><div class="rgu-kpi-box__label">Highest Package (Batch 2024)</div></div>
                <div class="rgu-kpi-box"><div class="rgu-kpi-box__num" data-count="41" data-prefix="₹" data-suffix=" LPA">₹41 LPA</div><div class="rgu-kpi-box__label">Autodesk · CSE</div></div>
                <div class="rgu-kpi-box"><div class="rgu-kpi-box__num" data-count="35" data-prefix="₹" data-suffix=" LPA">₹35 LPA</div><div class="rgu-kpi-box__label">ServiceNow · AI &amp; DS</div></div>
            </div>
        </div>
    </section>

    {{-- 2. TOP PACKAGES: AVATAR ACHIEVER CARDS + MORE PLACEMENTS --}}
    <section class="rgu-panel rgu-panel--warm rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Top Packages</span>
                <h2 class="rgu-title">Highest Packages from <span class="rgu-title-gradient">Recent Batches</span></h2>
            </div>

            <div class="rgu-mentor-grid rgu-reveal" style="margin-bottom: 28px;">
                <article class="rgu-mentor-card" data-tilt><span class="rgu-avatar">KB</span><div><span class="rgu-prog-card__badge" style="margin-bottom:4px;">₹41 LPA · Autodesk</span><h4>Karthick Balashanmugam</h4><p>Dept. of CSE</p></div></article>
                <article class="rgu-mentor-card" data-tilt><span class="rgu-avatar">NR</span><div><span class="rgu-prog-card__badge" style="margin-bottom:4px;">₹35 LPA · ServiceNow</span><h4>Naveenkumar R</h4><p>Dept. of AI &amp; DS</p></div></article>
                <article class="rgu-mentor-card" data-tilt><span class="rgu-avatar">VR</span><div><span class="rgu-prog-card__badge" style="margin-bottom:4px;">₹15 LPA · Vivnovation</span><h4>Vishwanathan R</h4><p>Dept. of BME</p></div></article>
                <article class="rgu-mentor-card" data-tilt><span class="rgu-avatar">HS</span><div><span class="rgu-prog-card__badge" style="margin-bottom:4px;">₹10–11 LPA · Turing</span><h4>Harish S</h4><p>B.Tech. AI &amp; DS</p></div></article>
                <article class="rgu-mentor-card" data-tilt><span class="rgu-avatar">SS</span><div><span class="rgu-prog-card__badge" style="margin-bottom:4px;">₹10–11 LPA · Turing</span><h4>Sanjay S</h4><p>B.Tech. AI &amp; DS</p></div></article>
                <article class="rgu-mentor-card" data-tilt><span class="rgu-avatar">ST</span><div><span class="rgu-prog-card__badge" style="margin-bottom:4px;">₹10 LPA · Turing</span><h4>Stevinton S</h4><p>B.E. CSE</p></div></article>
            </div>

            <h3 style="margin-bottom: 14px;">More Placements</h3>
            <div class="rgu-pcard-grid rgu-reveal">
                @foreach ([['Hari Kumaran · Turing','₹7.5 LPA'],['Moulikrishnan A · Turing','₹6.5 LPA'],['Pradhiksha S · Abluva','₹6.5 LPA'],['Yashwanth M R · Abluva','₹6.5 LPA'],['Roshni S','₹6.5 LPA'],['Kiran Mohan','₹6.5 LPA'],['Anugraha S','₹6.5 LPA'],['Tamilarasi S','₹6.5 LPA'],['Shanmathi L A','₹6.5 LPA'],['Muni Hari Krishnan M','₹6.5 LPA']] as $p)
                    <div class="rgu-pcard"><div class="rgu-pcard__co"><strong>{{ $p[0] }}</strong></div><div class="rgu-pcard__pkg" style="font-size:20px;">{{ $p[1] }}</div></div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. POSTERS MOSAIC + LIGHTBOX --}}
    <section class="rgu-panel rgu-panel--night rgu-spotlight rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Spotlight</span>
                <h2 class="rgu-title">Placement <span class="rgu-title-gradient">Celebration Posters</span></h2>
            </div>

            <div class="rgu-posters-mosaic">
                <div class="rgu-poster-card rgu-poster-card--tall rgu-reveal"><img src="{{ storage_asset('assets/images/2025/06/WhatsApp-Image-2025-06-07-at-10.40.10-AM-768x1086.jpeg') }}" alt="Placement Poster 4" loading="lazy"></div>
                <div class="rgu-poster-card rgu-reveal"><img src="{{ storage_asset('assets/images/2025/07/WhatsApp-Image-2025-07-08-at-10.41.30-AM-768x768.jpeg') }}" alt="Placement Poster 1" loading="lazy"></div>
                <div class="rgu-poster-card rgu-reveal"><img src="{{ storage_asset('assets/images/2025/07/WhatsApp-Image-2025-07-08-at-10.41.36-AM-768x768.jpeg') }}" alt="Placement Poster 2" loading="lazy"></div>
                <div class="rgu-poster-card rgu-poster-card--wide rgu-reveal"><img src="{{ storage_asset('assets/images/2025/07/WhatsApp-Image-2025-07-08-at-3.01.02-PM-768x768.jpeg') }}" alt="Placement Poster 3" loading="lazy"></div>
            </div>
        </div>
        <div id="rgu-lightbox" class="rgu-lightbox" hidden>
            <button id="rgu-lightbox-close" class="rgu-lightbox__close" type="button" aria-label="Close preview">&times;</button>
            <img id="rgu-lightbox-img" class="rgu-lightbox__img" src="" alt="Placement Poster Preview">
        </div>
    </section>

    {{-- 4. COHORT OUTCOMES + RECRUITER MARQUEE --}}
    <section class="rgu-panel rgu-panel--tint rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Batch Outcomes</span>
                <h2 class="rgu-title">Average, Median &amp; <span class="rgu-title-gradient">Highest CTC</span></h2>
            </div>
            <div class="rgu-table-wrap rgu-reveal" style="margin-bottom: 34px;">
                <table class="rgu-table">
                    <thead><tr><th>Cohort</th><th class="c">Average CTC</th><th class="c">Median CTC</th><th class="c">Highest CTC</th></tr></thead>
                    <tbody>
                        <tr><td><strong>Batch of 2024</strong></td><td class="c num">5.5 LPA</td><td class="c num">3.75 LPA</td><td class="c num">58 LPA</td></tr>
                        <tr><td><strong>Cohort 23'</strong></td><td class="c num">5 LPA</td><td class="c num">3.5 LPA</td><td class="c num">10 LPA</td></tr>
                        <tr><td><strong>Cohort 22'</strong></td><td class="c num">4 LPA</td><td class="c num">3.25 LPA</td><td class="c num">9 LPA</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rgu-marquee"><div class="rgu-marquee__track">
            @foreach (array_merge($row1, $row1) as $logo)
                <div class="rgu-logo-pill"><img src="{{ storage_asset('assets/images/2025/02/' . $logo) }}" alt="Recruiter" loading="lazy"></div>
            @endforeach
        </div></div>
        <div class="rgu-marquee rgu-marquee--reverse" style="margin-top: 12px;"><div class="rgu-marquee__track">
            @foreach (array_merge($row2, $row2) as $logo)
                <div class="rgu-logo-pill"><img src="{{ storage_asset('assets/images/2025/02/' . $logo) }}" alt="Recruiter" loading="lazy"></div>
            @endforeach
        </div></div>

        <div class="rgu-container" style="margin-top: 26px;">
            <div class="rgu-pill-cloud rgu-reveal">
                @foreach (['ServiceNow','TCS','Infosys','Autodesk','TAFE','abluvo','Trustt','Neotech','IntelliPaat','UST','ValueMomentum','TechGenzi','Vivnovation','Turing','Qualitest','Palo Alto Networks','Datapage','TVS','Rently','Zappyworks','IBM','Zoho','Crayonte','SigniGroup','Wipro','Tartlabs','Unschool.in','Seyon','Technosoft','State Street HCL Services','Dhyan Infotech','JMAN Group','Softcrylic','Cognizant','ChainSys','SISA','Robosoft','Expleo','Deloitte','Accenture','Axis Bank','Capgemini','CorroHealth','Avantor','Omega Healthcare','NicheHands','Cotiviti','Cloud Destinations','HDFC Life','Mitsogo','Sutherland','Heritage Insurance Broking','Hexaware','Allsec Technologies','Tata Elxsi','CSS Corp','Avasoft','Radware','Titan Company','HCL','Nimble Wireless','Focus Edumatics','Vee Technologies','Winways','Claysys'] as $rec)
                    <span class="rgu-pill-chip">{{ $rec }}</span>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <script src="{{ versioned_asset('js/home-modern.js') }}"></script>
@endpush
