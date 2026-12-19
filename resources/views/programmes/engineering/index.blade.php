@extends('layouts.app')

@section('title', 'Engineering | Raise Smart Intellect')

@push('styles')
    <link rel="stylesheet" href="{{ versioned_asset('css/programmes/programme.css') }}" media="all" />
    <link rel="stylesheet" href="{{ asset('css/essential-addons/eael-1652.css') }}" media="all" />
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-5.15.4/css/all.css') }}" />
    <link rel="stylesheet" href="{{ versioned_asset('css/home-modern.css') }}" media="all" />
    <link rel="stylesheet" href="{{ versioned_asset('css/arts-science-modern.css') }}" media="all" />
    <link rel="stylesheet" href="{{ versioned_asset('css/pages-modern.css') }}" media="all" />
@endpush

@php
    $engSems = [
        'sem1' => [
            'num' => '01',
            'label' => 'Semester I',
            'year' => 'Year 1',
            'theme' => 'Foundation & Cloud Coding',
            'items' => ['Google Colab for cloud coding', 'Pointers and memory management', 'Professional networking on LinkedIn', 'HackerRank: C intermediate'],
        ],
        'sem2' => [
            'num' => '02',
            'label' => 'Semester II',
            'year' => 'Year 1',
            'theme' => 'Core Engineering Stack',
            'items' => ['Excel and analytics', 'Mastering Java fundamentals', 'Git and version control', 'Soft skills I'],
        ],
        'sem3' => [
            'num' => '03',
            'label' => 'Semester III',
            'year' => 'Year 2',
            'theme' => 'Full-Stack & Data Structures',
            'items' => ['HackerRank: SQL certification', 'HackerEarth: data structures', 'HTML, CSS and Bootstrap', 'Soft skills II', 'Java full stack'],
        ],
        'sem4' => [
            'num' => '04',
            'label' => 'Semester IV',
            'year' => 'Year 2',
            'theme' => 'AI & Algorithms',
            'items' => ['Prompt engineering', 'Algorithms specialisation', 'HackerEarth: algorithms', 'Soft skills III'],
        ],
        'sem5' => [
            'num' => '05',
            'label' => 'Semester V',
            'year' => 'Year 3',
            'theme' => 'Enterprise Back-End',
            'items' => ['Meta Back-End Developer Professional', 'Soft skills IV'],
        ],
        'sem68' => [
            'num' => '06',
            'label' => 'Semesters VI–VIII',
            'year' => 'Years 3–4',
            'theme' => 'Career Training & Global Immersion',
            'items' => ['CCNA module 3', 'Google Cybersecurity Professional', 'Reinforcement Learning', 'DevOps & Spring Boot course', 'Agile methodology & AWS cloud essentials', 'YES programme: entrepreneurship skill development', 'HackerEarth hackathons, coding competitions & open-source contributions'],
        ],
    ];
@endphp

@section('content')
<div class="rgu-home">
    {{-- 1. SPLIT HERO WITH KINETIC TEXT + FULL VIDEO --}}
    <section class="rgu-hero rgu-spotlight">
        <div class="rgu-aurora rgu-aurora--1"></div>
        <div class="rgu-aurora rgu-aurora--2"></div>

        <div class="rgu-hero__content">
            <span class="rgu-eyebrow rgu-eyebrow--dark">
                <span class="rgu-eyebrow-dot"></span>
                B.E. &amp; B.TECH PROGRAMMES · 48 MONTHS · ANNA UNIVERSITY
            </span>
            <h1 class="rgu-hero__heading">
                Engineering that starts with
                <span class="rgu-kinetic-wrap">
                    <span id="rgu-kinetic-word" class="rgu-kinetic-word">EXPERIENTIAL LEARNING</span>
                </span>
            </h1>
            <p class="rgu-hero__lead">
                Four undergraduate engineering programmes built on skill-based competency goals, industry immersion and a global internship in the final year.
            </p>
            <div class="rgu-hero__actions">
                <button type="button" class="rgu-btn rgu-btn--accent" onclick="openEnquiry()">
                    Secure Your Spot <i class="fas fa-arrow-right"></i>
                </button>
                <a href="{{ route('admission') }}" class="rgu-btn rgu-btn--glass">
                    Admissions &amp; Fees
                </a>
            </div>

            <div class="rgu-hero-chips">
                <div class="rgu-float-card">
                    <div class="rgu-float-card__val">48 Months</div>
                    <div class="rgu-float-card__label">8-Semester Full-Time Engineering</div>
                </div>
                <div class="rgu-float-card">
                    <div class="rgu-float-card__val" data-count="16" data-suffix=" Certs">16 Certs</div>
                    <div class="rgu-float-card__label">IBM, Meta, Google, AWS &amp; Palo Alto</div>
                </div>
            </div>
        </div>

        <div class="rgu-hero-showcase">
            <div class="rgu-hero-video-card">
                <video class="rgu-hero-video-card__player" autoplay muted loop playsinline controls>
                    <source src="{{ storage_asset('assets/videos/Rsmart-vd-.mp4') }}" type="video/mp4">
                </video>
            </div>
        </div>
    </section>

    {{-- 2. OVERVIEW RIBBON --}}
    <section class="rgu-section" style="padding: 24px 0;">
        <div class="rgu-container">
            <div class="rgu-overview-ribbon rgu-reveal">
                <div class="rgu-ov-item">
                    <span class="rgu-ov-label">Duration</span>
                    <span class="rgu-ov-val">48 Months (4 Years)</span>
                </div>
                <div class="rgu-ov-item">
                    <span class="rgu-ov-label">Affiliation</span>
                    <span class="rgu-ov-val">Anna University</span>
                </div>
                <div class="rgu-ov-item">
                    <span class="rgu-ov-label">Format</span>
                    <span class="rgu-ov-val">Hybrid: In Person &amp; Online</span>
                </div>
                <div class="rgu-ov-item">
                    <span class="rgu-ov-label">Final Year</span>
                    <span class="rgu-ov-val" style="color: var(--rgu-primary);">Global Immersion Internship</span>
                </div>
                <div>
                    <button type="button" class="rgu-btn rgu-btn--primary" onclick="openEnquiry()">Secure Spot <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. FOUR ROUTES INTO ENGINEERING: INTERACTIVE EXPANDING DECK --}}
    <section class="rgu-panel rgu-panel--warm rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Programmes</span>
                <h2 class="rgu-title">Four Routes Into <span class="rgu-title-gradient">Engineering &amp; AI</span></h2>
            </div>

            <div class="rgu-discover-deck rgu-reveal" style="margin-bottom: 0;">
                <div class="rgu-discover-card">
                    <img src="{{ storage_asset('assets/images/admission/CSE-sample.jpg') }}" alt="B.E. CSE" loading="lazy">
                    <span class="rgu-discover-card__num">01</span>
                    <div class="rgu-discover-card__body">
                        <h3>B.E. Computer Science &amp; Engineering</h3>
                        <p>Software developer, system architect and IT consultant roles.</p>
                    </div>
                </div>
                <div class="rgu-discover-card">
                    <img src="{{ storage_asset('assets/images/admission/CyberSecurity-Sample.jpg') }}" alt="B.E. CSE Cybersecurity" loading="lazy">
                    <span class="rgu-discover-card__num">02</span>
                    <div class="rgu-discover-card__body">
                        <h3>B.E. CSE (Cybersecurity)</h3>
                        <p>Cybersecurity analyst, ethical hacker and incident responder roles.</p>
                    </div>
                </div>
                <div class="rgu-discover-card">
                    <img src="{{ storage_asset('assets/images/admission/AIDS-Sample.jpg') }}" alt="B.Tech. AI and DS" loading="lazy">
                    <span class="rgu-discover-card__num">03</span>
                    <div class="rgu-discover-card__body">
                        <h3>B.Tech. Artificial Intelligence &amp; Data Science</h3>
                        <p>AI development, analytics and ML engineering.</p>
                    </div>
                </div>
                <div class="rgu-discover-card">
                    <img src="{{ storage_asset('assets/images/admission/AI-Sample.jpg') }}" alt="B.E. CSE AI and ML" loading="lazy">
                    <span class="rgu-discover-card__num">04</span>
                    <div class="rgu-discover-card__body">
                        <h3>B.E. CSE (AI &amp; ML)</h3>
                        <p>ML engineer, AI specialist and algorithm designer roles.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. SEMESTER PLAN (I TO VIII): SPLIT TIMELINE + CURRICULUM STAGE --}}
    <section class="rgu-panel rgu-panel--plum rgu-spotlight rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Semester Plan · 4 Years</span>
                <h2 class="rgu-title">Academic Mandates, <span class="rgu-title-gradient">Semesters I to VIII</span></h2>
                <p class="rgu-subtitle" style="margin-bottom: 32px;">
                    Shared across the Computer Science, Cybersecurity and Data &amp; AI tracks. Each track then adds its own domain excellence.
                </p>
            </div>

            <div class="rgu-sem-explorer rgu-reveal">
                <div class="rgu-sem-rail" role="tablist" aria-label="Engineering Semesters">
                    @foreach ($engSems as $key => $sem)
                        <button type="button" class="rgu-sem-nav {{ $key === 'sem1' ? 'is-active' : '' }}" data-dash-tab="{{ $key }}">
                            <span class="rgu-sem-nav__num">{{ $sem['num'] }}</span>
                            <span class="rgu-sem-nav__text">
                                <strong>{{ $sem['label'] }}</strong>
                                <small>{{ $sem['theme'] }}</small>
                            </span>
                            <span class="rgu-sem-nav__count">{{ count($sem['items']) }}</span>
                        </button>
                    @endforeach
                </div>

                <div class="rgu-sem-stage">
                    @foreach ($engSems as $key => $sem)
                        <div class="rgu-sem-panel-view {{ $key === 'sem1' ? 'is-active' : '' }}" data-dash-panel="{{ $key }}">
                            <div class="rgu-sem-stage__head">
                                <div>
                                    <span class="rgu-sem-stage__badge">{{ $sem['year'] }} · {{ $sem['label'] }}</span>
                                    <h3>{{ $sem['theme'] }}</h3>
                                </div>
                                <span class="rgu-sem-stage__pill"><i class="fas fa-layer-group"></i> {{ count($sem['items']) }} Core Mandates</span>
                            </div>

                            <div class="rgu-sem-modules">
                                @foreach ($sem['items'] as $idx => $item)
                                    <div class="rgu-sem-mod">
                                        <span class="rgu-sem-mod__idx">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="rgu-sem-mod__name">{{ $item }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="rgu-sem-stage__foot">
                                <span><i class="fas fa-check-circle"></i> Shared across Computer Science, Cybersecurity &amp; Data &amp; AI</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 5. TRACK DETAILS: AVATAR DOMAIN EXCELLENCE CARDS --}}
    <section class="rgu-panel rgu-panel--sky rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Track Details</span>
                <h2 class="rgu-title">What Each Track <span class="rgu-title-gradient">Adds</span></h2>
            </div>

            <div class="rgu-mentor-grid rgu-reveal">
                <article class="rgu-mentor-card">
                    <span class="rgu-avatar">CS</span>
                    <div>
                        <h4>Computer Science</h4>
                        <p>Business intelligence &amp; visualisation, IBM Full Stack Software / Web Developer Professional, advanced JS &amp; frameworks, NoSQL, Meta Front-End Developer Professional.</p>
                    </div>
                </article>
                <article class="rgu-mentor-card">
                    <span class="rgu-avatar">CY</span>
                    <div>
                        <h4>Cybersecurity</h4>
                        <p>Ethical hacking essentials, attacks &amp; defence specialisation, penetration testing, blockchain, Google Cybersecurity or IBM Cybersecurity Analyst Professional.</p>
                    </div>
                </article>
                <article class="rgu-mentor-card">
                    <span class="rgu-avatar">AI</span>
                    <div>
                        <h4>Data &amp; AI</h4>
                        <p>Google Data Analytics or IBM AI Developer Professional, R programming, TensorFlow, and NLP on Google Cloud.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- 6. SPLIT LAB STAGE + ANIMATED ENGINEERING FAQ ACCORDION --}}
    <section class="rgu-panel rgu-panel--tint rgu-section">
        <div class="rgu-container">
            <div class="rgu-faq-grid">
                <div class="rgu-way-stage rgu-reveal">
                    <img src="{{ storage_asset('assets/images/2025/02/experienical.jpg') }}" alt="Engineering Labs &amp; Innovation">
                    <div class="rgu-way-stage__caption">
                        <strong>Engineering Labs &amp; Innovation</strong>
                        <span>Hybrid learning combining in-person labs, industry partners, and national/international competitions.</span>
                    </div>
                </div>

                <div>
                    <div class="rgu-reveal" style="margin-bottom: 20px;">
                        <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Common Questions</span>
                        <h2 class="rgu-title">Engineering <span class="rgu-title-gradient">FAQs</span></h2>
                    </div>

                    <div class="rgu-faq-list rgu-reveal">
                        <div class="rgu-faq-item is-open">
                            <button type="button" class="rgu-faq-q" aria-expanded="true">
                                <span>Do you offer online programmes?</span>
                                <span class="rgu-faq-icon">+</span>
                            </button>
                            <div class="rgu-faq-a">
                                Yes. We run online certifications and short courses in AI, machine learning, data science, cybersecurity and digital marketing alongside the degree.
                            </div>
                        </div>
                        <div class="rgu-faq-item">
                            <button type="button" class="rgu-faq-q" aria-expanded="false">
                                <span>Will I have a mentor?</span>
                                <span class="rgu-faq-icon">+</span>
                            </button>
                            <div class="rgu-faq-a">
                                Yes. Faculty mentors support your academic progress, career planning and research.
                            </div>
                        </div>
                        <div class="rgu-faq-item">
                            <button type="button" class="rgu-faq-q" aria-expanded="false">
                                <span>How is quality maintained?</span>
                                <span class="rgu-faq-icon">+</span>
                            </button>
                            <div class="rgu-faq-a">
                                The curriculum follows industry standards, learning is evaluated regularly, and faculty receive ongoing development.
                            </div>
                        </div>
                        <div class="rgu-faq-item">
                            <button type="button" class="rgu-faq-q" aria-expanded="false">
                                <span>What about labs and innovation?</span>
                                <span class="rgu-faq-icon">+</span>
                            </button>
                            <div class="rgu-faq-a">
                                Students use labs, work with industry partners and take part in national and international competitions.
                            </div>
                        </div>
                        <div class="rgu-faq-item">
                            <button type="button" class="rgu-faq-q" aria-expanded="false">
                                <span>What is the class format?</span>
                                <span class="rgu-faq-icon">+</span>
                            </button>
                            <div class="rgu-faq-a">
                                A hybrid model combining in-person sessions with online learning.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/essential-addons/eael-1652.js') }}" id="eael-1652-js"></script>
    <script src="{{ versioned_asset('js/home-modern.js') }}"></script>
    <script src="{{ versioned_asset('js/pages-modern.js') }}"></script>
@endpush
