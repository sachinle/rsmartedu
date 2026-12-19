@extends('layouts.app')

@section('title', 'Admissions 2026-27 | Raise Smart Intellect')

@push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-5.15.4/css/all.css') }}" />
    <link rel="stylesheet" href="{{ versioned_asset('css/home-modern.css') }}" media="all" />
    <link rel="stylesheet" href="{{ versioned_asset('css/pages-modern.css') }}" media="all" />
@endpush

@section('content')
<div class="rgu-home">
    {{-- 1. SPLIT HERO --}}
    <section class="rgu-hero rgu-spotlight">
        <div class="rgu-aurora rgu-aurora--1"></div>
        <div class="rgu-aurora rgu-aurora--2"></div>
        <div class="rgu-hero__content">
            <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Admissions 2026-27</span>
            <h1 class="rgu-hero__heading">
                Secure your spot for the
                <span class="rgu-kinetic-wrap"><span id="rgu-kinetic-word" class="rgu-kinetic-word">INDUSTRIAL IMMERSION</span></span>
            </h1>
            <p class="rgu-hero__lead">Admissions are open. Choose a programme, speak to our team and reserve your place at Rathinam IT &amp; Technology Park.</p>
            <div class="rgu-hero__actions">
                <button type="button" class="rgu-btn rgu-btn--accent" onclick="openEnquiry()">Secure Your Spot Now <i class="fas fa-arrow-right"></i></button>
                <a href="tel:+917669109660" class="rgu-btn rgu-btn--glass">Call +91 766 910 9660</a>
            </div>
        </div>
        <div class="rgu-hero-showcase">
            <div class="rgu-hero-video-card">
                <img src="{{ storage_asset('assets/images/admission/ban.png') }}" alt="Raise Smart Admissions 2026-27" style="width:100%; height:100%; object-fit:cover; display:block;">
            </div>
        </div>
    </section>

    {{-- 2. CHOOSE YOUR ROUTE: 3D TILT PROGRAMME CARDS --}}
    <section class="rgu-panel rgu-panel--tint rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Choose Your Route</span>
                <h2 class="rgu-title">Programmes Open for <span class="rgu-title-gradient">Admission</span></h2>
            </div>

            <div class="rgu-prog-grid">
                <article class="rgu-prog-card rgu-reveal" data-tilt>
                    <div class="rgu-prog-card__media"><img src="{{ storage_asset('assets/images/admission/arts.png') }}" alt="Arts &amp; Science"><span class="rgu-prog-card__num">01</span></div>
                    <div class="rgu-prog-card__body">
                        <span class="rgu-prog-card__badge">36 Months · Bharathiar University</span>
                        <h3 class="rgu-prog-card__title">Arts &amp; Science</h3>
                        <p style="color:var(--rgu-muted);font-size:14.5px;flex:1;">B.Sc. specialisations in computing, AI, data science and cybersecurity.</p>
                        <a href="{{ route('programmes.show', 'rsmart-intellect-arts-science') }}" class="rgu-btn rgu-btn--primary">View Programme <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
                <article class="rgu-prog-card rgu-reveal" data-tilt>
                    <div class="rgu-prog-card__media"><img src="{{ storage_asset('assets/images/admission/engg.png') }}" alt="Engineering"><span class="rgu-prog-card__num">02</span></div>
                    <div class="rgu-prog-card__body">
                        <span class="rgu-prog-card__badge">48 Months · Anna University</span>
                        <h3 class="rgu-prog-card__title">Engineering</h3>
                        <p style="color:var(--rgu-muted);font-size:14.5px;flex:1;">B.E. and B.Tech. programmes with a global immersion internship.</p>
                        <a href="{{ route('programmes.show', 'rsmart-intellect-engineering') }}" class="rgu-btn rgu-btn--primary">View Programme <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
                <article class="rgu-prog-card rgu-reveal" data-tilt>
                    <div class="rgu-prog-card__media"><img src="{{ storage_asset('assets/images/admission/IT-park.png') }}" alt="Management"><span class="rgu-prog-card__num">03</span></div>
                    <div class="rgu-prog-card__body">
                        <span class="rgu-prog-card__badge">24 Months · Anna / Bharathiar Univ.</span>
                        <h3 class="rgu-prog-card__title">Management</h3>
                        <p style="color:var(--rgu-muted);font-size:14.5px;flex:1;">Business and career programme with live startup and industry projects.</p>
                        <a href="{{ route('programmes.show', 'rsmart-intellect-management') }}" class="rgu-btn rgu-btn--primary">View Programme <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- 3. 8-STEP APPLICATION & FEES STRUCTURE --}}
    <section class="rgu-panel rgu-panel--warm rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Next Steps</span>
                <h2 class="rgu-title">How to <span class="rgu-title-gradient">Apply</span></h2>
                <p class="rgu-subtitle">Eligibility: Arts &amp; Science and Engineering require +2 completion. Management requires a UG degree.</p>
            </div>

            <ol class="rgu-circle-ol rgu-reveal">
                <li>
                    <div class="icon"><i class="fas fa-user-plus"></i></div>
                    <div class="title">Registration</div>
                    <div class="descr">Register online through the admissions link.</div>
                </li>
                <li>
                    <div class="icon"><i class="fas fa-clipboard-list"></i></div>
                    <div class="title">SIIF Form</div>
                    <div class="descr">Submit the Student Interest &amp; Interview Form.</div>
                </li>
                <li>
                    <div class="icon"><i class="fas fa-comments"></i></div>
                    <div class="title">Advisor Meet</div>
                    <div class="descr">Talk through programme options &amp; career direction.</div>
                </li>
                <li>
                    <div class="icon"><i class="fas fa-tasks"></i></div>
                    <div class="title">Assessment</div>
                    <div class="descr">Assessment and review of your application.</div>
                </li>
                <li>
                    <div class="icon"><i class="fas fa-file-signature"></i></div>
                    <div class="title">Submission</div>
                    <div class="descr">Submit your completed application form.</div>
                </li>
                <li>
                    <div class="icon"><i class="fas fa-credit-card"></i></div>
                    <div class="title">Token Fee</div>
                    <div class="descr">Pay the token fee to hold your seat.</div>
                </li>
                <li>
                    <div class="icon"><i class="fas fa-folder-open"></i></div>
                    <div class="title">Documents</div>
                    <div class="descr">Upload or submit the required documents.</div>
                </li>
                <li>
                    <div class="icon"><i class="fas fa-graduation-cap"></i></div>
                    <div class="title">Enrolment</div>
                    <div class="descr">Complete enrolment and start your programme.</div>
                </li>
            </ol>

            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Fees Structure</span>
                <h2 class="rgu-title">Tuition &amp; <span class="rgu-title-gradient">Admission Fees</span></h2>
            </div>

            <div class="rgu-table-wrap rgu-reveal">
                <table class="rgu-table">
                    <thead><tr><th>Category</th><th>Course</th><th class="c">Tuition fee / year</th><th class="c">Admission fee</th></tr></thead>
                    <tbody>
                        <tr><td rowspan="4"><strong>R-Smart Pro</strong><br><span style="font-size:12px;color:var(--rgu-muted);">Affiliated to Bharathiar University</span></td><td>B.Sc Computer Science</td><td rowspan="4" class="c num">₹1,50,000</td><td rowspan="4" class="c">₹15,000 + ₹15,000<br><span style="font-size:12px;color:var(--rgu-muted);">One-time registration fee</span></td></tr>
                        <tr><td>B.Sc Information Technology</td></tr>
                        <tr><td>B.Sc Computer Science with Cyber Security</td></tr>
                        <tr><td>B.Sc Computer Science (AI&amp;DS)</td></tr>
                        <tr><td rowspan="7"><strong>R-Smart Intellect</strong><br><span style="font-size:12px;color:var(--rgu-muted);">Affiliated to Bharathiar University</span></td><td>B.Sc Computer Science</td><td rowspan="7" class="c num">₹2,25,000</td><td rowspan="7" class="c">₹50,000 + ₹20,000<br><span style="font-size:12px;color:var(--rgu-muted);">One-time registration fee</span></td></tr>
                        <tr><td>B.Sc Information Technology</td></tr>
                        <tr><td>B.Sc Computer Science with Cyber Security</td></tr>
                        <tr><td>B.Sc Computer Science (AI&amp;DS)</td></tr>
                        <tr><td>B.Sc Computer Science (Artificial Intelligence)</td></tr>
                        <tr><td>B.Sc Data Science and Analytics</td></tr>
                        <tr><td>B.Sc Computer Science (Data Science)</td></tr>
                        <tr><td rowspan="4"><strong>R-Smart Intellect</strong><br><span style="font-size:12px;color:var(--rgu-muted);">Affiliated to Anna University</span></td><td>B.E Computer Science &amp; Engineering</td><td rowspan="4" class="c num">₹4,50,000</td><td rowspan="4" class="c">₹1,00,000<br><span style="font-size:12px;color:var(--rgu-muted);">Minimum token fee to confirm admission</span></td></tr>
                        <tr><td>B.Tech Artificial Intelligence &amp; Data Science</td></tr>
                        <tr><td>B.E Computer Science &amp; Engineering (AI &amp; ML)</td></tr>
                        <tr><td>B.E Computer Science &amp; Engineering (Cyber Security)</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- 4. ADMISSION CENTRE --}}
    <section class="rgu-panel rgu-panel--plum rgu-spotlight rgu-section">
        <div class="rgu-container" style="text-align: center;">
            <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Admission Centre</span>
            <h2 class="rgu-title">Rathinam <span class="rgu-title-gradient">Admission Centre</span></h2>
            <p class="rgu-subtitle" style="margin: 0 auto 24px;">
                Rathinam Techzone Campus, Pollachi Road, Eachanari, Coimbatore, Tamil Nadu 641021 · Call +91 766 910 9660
            </p>
            <div style="display:flex; flex-wrap:wrap; gap:12px; justify-content:center;">
                <button type="button" class="rgu-btn rgu-btn--accent" onclick="openEnquiry()">Secure Your Spot Now <i class="fas fa-arrow-right"></i></button>
                <a href="{{ route('contact') }}" class="rgu-btn rgu-btn--glass">Contact Us</a>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <script src="{{ versioned_asset('js/home-modern.js') }}"></script>
@endpush
