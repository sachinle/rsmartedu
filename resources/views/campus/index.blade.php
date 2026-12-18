@extends('layouts.app')

@section('title', 'Campus & Toolkits | Raise Smart Intellect')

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
            <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Campus &amp; Toolkits</span>
            <h1 class="rgu-hero__heading">
                Built around the tools
                <span class="rgu-kinetic-wrap"><span id="rgu-kinetic-word" class="rgu-kinetic-word">THE INDUSTRY USES</span></span>
            </h1>
            <p class="rgu-hero__lead">
                Your toolkit depends on your programme. Explore what each route includes, along with corporate certifications, the SEZ ecosystem, AIC RAISE, startups, and campus life.
            </p>
            <div class="rgu-hero__actions">
                <button type="button" class="rgu-btn rgu-btn--accent" onclick="openEnquiry()">Book a Campus Visit <i class="fas fa-arrow-right"></i></button>
                <a href="{{ route('admission') }}" class="rgu-btn rgu-btn--glass">Admissions 2026–27</a>
            </div>
        </div>
        <div class="rgu-hero-showcase">
            <div class="rgu-hero-video-card">
                <img src="{{ storage_asset('assets/images/2025/02/hub.jpg') }}" alt="RSmart Intellect Hub" style="width:100%; height:100%; object-fit:cover; display:block;">
            </div>
        </div>
    </section>

    {{-- 2. TOOLKITS TABLE --}}
    <section class="rgu-panel rgu-panel--warm rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Toolkits</span>
                <h2 class="rgu-title">What Each Programme <span class="rgu-title-gradient">Includes</span></h2>
            </div>
            <div class="rgu-table-wrap rgu-reveal">
                <table class="rgu-table">
                    <thead><tr><th>Toolkit</th><th class="c">Pro (B.Sc.)</th><th class="c">Intellect (B.Sc.)</th><th class="c">Intellect (B.E.)</th></tr></thead>
                    <tbody>
                        <tr><td>MacBook Air</td><td class="c">–</td><td class="c">–</td><td class="c"><strong>Yes</strong></td></tr>
                        <tr><td>Windows laptop</td><td class="c"><strong>Yes</strong></td><td class="c"><strong>Yes</strong></td><td class="c">–</td></tr>
                        <tr><td>Microsoft Workgroup Essentials</td><td class="c">Yes</td><td class="c">Yes</td><td class="c">Yes</td></tr>
                        <tr><td>Coursera Premium</td><td class="c">Yes</td><td class="c">Yes</td><td class="c">Yes</td></tr>
                        <tr><td>LinkedIn Learning</td><td class="c">–</td><td class="c">Yes</td><td class="c">Yes</td></tr>
                        <tr><td>Assessment Platform &amp; YES Programme</td><td class="c">Yes</td><td class="c">Yes</td><td class="c">Yes</td></tr>
                        <tr><td>Startup Toolkit</td><td class="c">–</td><td class="c">–</td><td class="c">Yes</td></tr>
                        <tr><td>College Essentials &amp; Udemy Pooled Access</td><td class="c">–</td><td class="c">Yes</td><td class="c">Yes</td></tr>
                        <tr><td>AWS / Google Cloud / Hostinger / GoDaddy Pooled Access</td><td class="c">–</td><td class="c">Yes</td><td class="c">Yes</td></tr>
                        <tr><td>MongoDB Database Pooled Access</td><td class="c">–</td><td class="c">Yes</td><td class="c">Yes</td></tr>
                        <tr><td>Global Immersion Internship</td><td class="c">–</td><td class="c">Yes</td><td class="c">Yes</td></tr>
                        <tr><td>Intensive Placement Training and Support</td><td class="c">Yes</td><td class="c">Yes</td><td class="c">Yes</td></tr>
                        <tr><td>Certifications Included</td><td class="c"><strong>6</strong></td><td class="c"><strong>12</strong></td><td class="c"><strong>16</strong></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- 3. EIGHT THINGS EVERY STUDENT GETS (STEP CARDS) --}}
    <section class="rgu-panel rgu-panel--tint rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> How the Model Works</span>
                <h2 class="rgu-title">Eight Things <span class="rgu-title-gradient">Every Student Gets</span></h2>
            </div>
            <div class="rgu-steps-grid rgu-reveal">
                <div class="rgu-step-card"><span class="rgu-step-num">1</span><div><strong>Monthly sessions with industry leaders</strong><span>Direct interaction with CEOs, CXOs and CTOs.</span></div></div>
                <div class="rgu-step-card"><span class="rgu-step-num">2</span><div><strong>Hybrid Learning Hub toolkits</strong><span>AWS, Hostinger, Google Cloud and more.</span></div></div>
                <div class="rgu-step-card"><span class="rgu-step-num">3</span><div><strong>Flipped classroom</strong><span>Shadow teaching methodology for active mastery.</span></div></div>
                <div class="rgu-step-card"><span class="rgu-step-num">4</span><div><strong>Periodic skill-defined classes</strong><span>Recurring competency learning every month.</span></div></div>
                <div class="rgu-step-card"><span class="rgu-step-num">5</span><div><strong>Placement training from Day 1</strong><span>Continuous interview and technical readiness.</span></div></div>
                <div class="rgu-step-card"><span class="rgu-step-num">6</span><div><strong>Super-dream recruiter eligibility</strong><span>Prepare for top-tier technology packages.</span></div></div>
                <div class="rgu-step-card"><span class="rgu-step-num">7</span><div><strong>Hand-holding by the Centre of Excellence</strong><span>Dedicated coaching across every track.</span></div></div>
                <div class="rgu-step-card"><span class="rgu-step-num">8</span><div><strong>Final-year global immersion internship</strong><span>Real-world industry deployment before graduation.</span></div></div>
            </div>
        </div>
    </section>

    {{-- 4. CERTIFICATIONS & SEZ ECOSYSTEM (DARK PLUM) --}}
    <section class="rgu-panel rgu-panel--plum rgu-spotlight rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Certifications &amp; SEZ Ecosystem</span>
                <h2 class="rgu-title">Certificates from <span class="rgu-title-gradient">Corporate Leaders</span></h2>
                <p class="rgu-subtitle">Inside a Special Economic Zone (SEZ) developed by Span Ventures (inc. 04.01.2005 under the SEZ Act, 2005) with 60+ IT companies and 4,000+ IT professionals.</p>
            </div>
            <div class="rgu-tech-grid">
                <div class="rgu-tech-card rgu-reveal"><div class="rgu-tech-card__head"><span class="rgu-tech-card__icon"><i class="fas fa-code"></i></span><h3>Full-Stack Development</h3></div><div class="rgu-tech-tags"><span class="rgu-tech-tag">IBM</span><span class="rgu-tech-tag">Meta</span></div></div>
                <div class="rgu-tech-card rgu-reveal"><div class="rgu-tech-card__head"><span class="rgu-tech-card__icon"><i class="fas fa-shield-alt"></i></span><h3>Cybersecurity</h3></div><div class="rgu-tech-tags"><span class="rgu-tech-tag">Google</span><span class="rgu-tech-tag">Palo Alto Networks</span></div></div>
                <div class="rgu-tech-card rgu-reveal"><div class="rgu-tech-card__head"><span class="rgu-tech-card__icon"><i class="fas fa-database"></i></span><h3>Data Engineering &amp; Science</h3></div><div class="rgu-tech-tags"><span class="rgu-tech-tag">IBM</span><span class="rgu-tech-tag">AWS</span></div></div>
                <div class="rgu-tech-card rgu-reveal"><div class="rgu-tech-card__head"><span class="rgu-tech-card__icon"><i class="fas fa-brain"></i></span><h3>Cloud, Deep Learning &amp; GenAI</h3></div><div class="rgu-tech-tags"><span class="rgu-tech-tag">Google Cloud</span><span class="rgu-tech-tag">DeepLearning.AI</span><span class="rgu-tech-tag">AWS</span></div></div>
            </div>
        </div>
    </section>

    {{-- 5. AIC RAISE, UNICORNS, STARTUPS & CAMPUS LIFE EXPANDING DECK --}}
    <section class="rgu-panel rgu-panel--sky rgu-section">
        <div class="rgu-container">
            <div class="rgu-why-grid" style="margin-bottom: 32px;">
                <div class="rgu-reveal">
                    <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Entrepreneurship</span>
                    <h2 class="rgu-title">AIC RAISE &amp; the <span class="rgu-title-gradient">YES Programme</span></h2>
                    <p class="rgu-subtitle" style="margin-bottom: 12px;">
                        Set up under the Atal Innovation Mission (AIM) of NITI Aayog, Government of India, AIC RAISE supports startups with physical infrastructure, mentoring, seed capital, and industry partners.
                    </p>
                    <p class="rgu-subtitle"><strong>YES Programme:</strong> <em>You’re the Boss 101: Master business through practice.</em></p>
                </div>
                <div class="rgu-hub-feature rgu-reveal">
                    <h3>75+ Incubated Startups</h3>
                    <p>Students collaborate directly with startups inside the campus ecosystem, gaining real venture-building experience.</p>
                </div>
            </div>

            <div class="rgu-discover-deck rgu-reveal" style="margin-bottom: 34px;">
                <div class="rgu-discover-card">
                    <img src="{{ storage_asset('assets/images/2024/01/IMG_3963-scaled.jpg') }}" alt="Sports" loading="lazy">
                    <span class="rgu-discover-card__num">01</span>
                    <div class="rgu-discover-card__body"><h3>Sports</h3><p>Football, basketball and badminton courts on campus.</p></div>
                </div>
                <div class="rgu-discover-card">
                    <img src="{{ storage_asset('assets/images/admission/about-img.jpg') }}" alt="Events &amp; Culture" loading="lazy">
                    <span class="rgu-discover-card__num">02</span>
                    <div class="rgu-discover-card__body"><h3>Events &amp; Culture</h3><p>Festivals, music nights, dance and cultural programmes.</p></div>
                </div>
                <div class="rgu-discover-card">
                    <img src="{{ storage_asset('assets/images/2025/02/experienical.jpg') }}" alt="Research Centre" loading="lazy">
                    <span class="rgu-discover-card__num">03</span>
                    <div class="rgu-discover-card__body"><h3>Research Centre</h3><p>Dedicated space for student research, labs &amp; NASA clubs.</p></div>
                </div>
            </div>

            @php
                $unicorns = [
                    ['Golden Feathers','₹15 Cr'],['Buyofuel','₹250 Cr'],['CercleX','₹60 Cr'],['Beyond Sustainability','₹9 Cr'],
                    ['KovaiBSF','₹6 Cr'],['Raheja Solar','₹26 Cr'],['E-Sandhai','₹21 Cr'],['Newboo','₹12 Cr'],
                    ['InSense','₹60 Cr'],['Yali Mobility','₹13 Cr'],['Chrissron','₹8 Cr'],['Solavio','₹8 Cr'],
                    ['Hiverick','₹12 Cr'],['HarioT','₹15 Cr'],['Grow Your Farms','₹5 Cr'],['Hyperstack','₹5 Cr'],
                    ['Ippo Pay','₹5 Cr'],['Invypro','₹5 Cr'],['Hulikkal','₹5 Cr'],['PattuThadam','₹5 Cr'],
                ];
                $startups = ['IppoPay','GradRaise','Pepaa','Solavio','RSR','Eyan','Good for All','Drona','99','Elders A2Z','Spotknack','arcRobotics','Rydo','Grow Your Farms','Climec Labs','Mahinsure','TGS The Green Store','WATTello','Terra','Envinova','Meal Zy','Copyva','The Moneybin','Unitrix','Papercraft','RankYouHigher'];
                $clubs = [
                    ['SDG Club', 'fa-globe-asia'],
                    ['NCC', 'fa-shield-alt'],
                    ['Youth Red Cross', 'fa-heartbeat'],
                    ['Femme', 'fa-venus'],
                    ['Sky Watching Club', 'fa-moon'],
                    ['RISE English Club', 'fa-book-open'],
                    ['Cultural Club', 'fa-theater-masks'],
                    ['Tamil Club', 'fa-feather-alt'],
                    ['Music Band', 'fa-music'],
                    ['Nature Club', 'fa-leaf'],
                ];
            @endphp

            <div class="rgu-eco-block rgu-reveal">
                <div class="rgu-eco-block__head">
                    <h3><i class="fas fa-crown"></i> Unicorns (Current Value)</h3>
                    <span class="rgu-eco-block__tag">20 Ventures</span>
                </div>
                <div class="rgu-unicorn-grid">
                    @foreach ($unicorns as $u)
                        @php $init = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $u[0]), 0, 2)); @endphp
                        <div class="rgu-unicorn-card">
                            <div class="rgu-unicorn-card__top">
                                <span class="rgu-eco-badge">{{ $init }}</span>
                                <span class="rgu-val-pill">{{ $u[1] }}</span>
                            </div>
                            <strong class="rgu-unicorn-card__name">{{ $u[0] }}</strong>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rgu-eco-block rgu-reveal">
                <div class="rgu-eco-block__head">
                    <h3><i class="fas fa-rocket"></i> Successful Startups</h3>
                    <span class="rgu-eco-block__tag">26 Startups</span>
                </div>
                <div class="rgu-startup-grid">
                    @foreach ($startups as $s)
                        @php $init = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $s), 0, 2)); @endphp
                        <div class="rgu-startup-card">
                            <span class="rgu-eco-badge rgu-eco-badge--sky">{{ $init }}</span>
                            <span class="rgu-startup-card__name">{{ $s }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rgu-eco-block rgu-reveal" style="margin-bottom: 0;">
                <div class="rgu-eco-block__head">
                    <h3><i class="fas fa-users"></i> NASA Clubs (1 Credit / Semester)</h3>
                    <span class="rgu-eco-block__tag">10 Student Clubs</span>
                </div>
                <div class="rgu-club-grid">
                    @foreach ($clubs as $c)
                        <div class="rgu-club-card">
                            <span class="rgu-club-card__icon"><i class="fas {{ $c[1] }}"></i></span>
                            <div>
                                <strong>{{ $c[0] }}</strong>
                                <small>1 Credit / Semester</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <script src="{{ versioned_asset('js/home-modern.js') }}"></script>
@endpush
