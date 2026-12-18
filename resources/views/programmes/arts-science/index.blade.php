@extends('layouts.app')

@section('title', 'Arts & Science | Raise Smart Intellect')

@push('styles')
    <link rel="stylesheet" href="{{ versioned_asset('css/programmes/programme.css') }}" media="all" />
    <link rel="stylesheet" href="{{ asset('css/essential-addons/eael-1217.css') }}" media="all" />
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-5.15.4/css/all.css') }}" />
    <link rel="stylesheet" href="{{ versioned_asset('css/home-modern.css') }}" media="all" />
    <link rel="stylesheet" href="{{ versioned_asset('css/arts-science-modern.css') }}" media="all" />
@endpush

@php
    $leftWing = [
        ['img' => 'assets/images/admission/CSE-sample.jpg', 'title' => 'B.Sc. Computer Science (AI Cert.)'],
        ['img' => 'assets/images/admission/IT-Sample.jpg', 'title' => 'B.Sc. Information Technology (DS)'],
        ['img' => 'assets/images/admission/AI-Sample.jpg', 'title' => 'B.Sc. Computer Science (AI)'],
        ['img' => 'assets/images/admission/CyberSecurity-Sample.jpg', 'title' => 'B.Sc. CS with Cybersecurity'],
    ];
    $rightWing = [
        ['img' => 'assets/images/admission/AIDS-Sample.jpg', 'title' => 'B.Sc. Computer Science (AIDS)'],
        ['img' => 'assets/images/admission/DS&A-sample.jpg', 'title' => 'B.Sc. Data Science & Analytics'],
        ['img' => 'assets/images/admission/DS-Sample.jpg', 'title' => 'B.Sc. Computer Science (Data Science)'],
        ['img' => 'assets/images/admission/BC-Sample.jpg', 'title' => 'B.Sc. CT (Blockchain & Cloud)'],
    ];

    $dataAiSems = [
        ['cat' => 'Semester I', 'icon' => 'fa-lightbulb', 'title' => 'Design Thinking · Logic Building · Python Intermediate · SQL Developer', 'tone' => ''],
        ['cat' => 'Semester II', 'icon' => 'fa-code', 'title' => 'HTML, CSS, Bootstrap · Learn JS · Excel & Analytics · Data Structures · Java / Python Stack', 'tone' => 'rgu-sticky-note--sky'],
        ['cat' => 'Semester III', 'icon' => 'fa-code-branch', 'title' => 'HackerRank Algorithms · Advanced JS (React, Vue) · Git · Data Manipulation', 'tone' => 'rgu-sticky-note--plum'],
        ['cat' => 'Semester IV', 'icon' => 'fa-robot', 'title' => 'Prompt Engineering · Algorithms Specialisation · TensorFlow', 'tone' => ''],
        ['cat' => 'Semesters V & VI', 'icon' => 'fa-award', 'title' => 'Career Training & Internship · IBM Data Science / Full Stack · Google Data Analytics / IBM AI Dev', 'tone' => 'rgu-sticky-note--plum'],
    ];

    $cyberSems = [
        ['cat' => 'Semester I', 'icon' => 'fa-lightbulb', 'title' => 'Design Thinking · Logic Building · Python Intermediate · SQL Developer', 'tone' => ''],
        ['cat' => 'Semester II', 'icon' => 'fa-code', 'title' => 'HTML, CSS, Bootstrap · Learn JS · Excel & Analytics · Data Structures', 'tone' => 'rgu-sticky-note--sky'],
        ['cat' => 'Semester III', 'icon' => 'fa-code-branch', 'title' => 'HackerRank Algorithms · Advanced JS (React, Vue) · Git · Data Manipulation', 'tone' => 'rgu-sticky-note--plum'],
        ['cat' => 'Semester IV', 'icon' => 'fa-cubes', 'title' => 'Prompt Engineering · Algorithms Specialisation · Blockchain & Cryptocurrency', 'tone' => ''],
        ['cat' => 'Semesters V & VI', 'icon' => 'fa-shield-alt', 'title' => 'Career Readiness & Internship · Ethical Hacking · Attack & Defence · Pen Testing · Google Cybersecurity', 'tone' => 'rgu-sticky-note--sky'],
    ];

    $skillNotes = [
        ['cat' => 'Skill Expansion', 'icon' => 'fa-compass', 'title' => 'Diverse Career Paths · LinkedIn Networking · IDE Versatility', 'tone' => ''],
        ['cat' => 'Skill Expansion', 'icon' => 'fa-chart-pie', 'title' => 'BI & Visualisation · Mastering Java · IoT Specialisation', 'tone' => 'rgu-sticky-note--plum'],
        ['cat' => 'Networking & Mobile', 'icon' => 'fa-mobile-alt', 'title' => 'CCNA Modules 1 & 2 · Computer Networking · Mobile Dev with Flutter', 'tone' => 'rgu-sticky-note--sky'],
        ['cat' => 'Entrepreneurship', 'icon' => 'fa-rocket', 'title' => 'YES Programme (Entrepreneurship Skill Development)', 'tone' => ''],
        ['cat' => 'Cross-Campus', 'icon' => 'fa-trophy', 'title' => 'HackerEarth Hackathons · Coding Competitions · Open-Source & Conferences', 'tone' => 'rgu-sticky-note--plum'],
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
                B.SC. PROGRAMMES · 36 MONTHS · BHARATHIAR UNIVERSITY
            </span>
            <h1 class="rgu-hero__heading">
                Arts &amp; Science with
                <span class="rgu-kinetic-wrap">
                    <span id="rgu-kinetic-word" class="rgu-kinetic-word">EXPERIENTIAL LEARNING</span>
                </span>
            </h1>
            <p class="rgu-hero__lead">
                Industry-aligned specialisations in computing, data and AI, with hands-on skill work, certifications and leadership sessions every semester.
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
                    <div class="rgu-float-card__val">36 Months</div>
                    <div class="rgu-float-card__label">Full Time · Regular · Opt-in Residential</div>
                </div>
                <div class="rgu-float-card">
                    <div class="rgu-float-card__val" data-count="8" data-suffix="+ Tracks">8+ Tracks</div>
                    <div class="rgu-float-card__label">AI, Data Science, Cyber &amp; Blockchain</div>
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
                    <span class="rgu-ov-val">36 Months (3 Years)</span>
                </div>
                <div class="rgu-ov-item">
                    <span class="rgu-ov-label">Campus</span>
                    <span class="rgu-ov-val">Rathinam IT Park, Eachanari</span>
                </div>
                <div class="rgu-ov-item">
                    <span class="rgu-ov-label">Mode</span>
                    <span class="rgu-ov-val">Regular · Opt-in Residential</span>
                </div>
                <div class="rgu-ov-item">
                    <span class="rgu-ov-label">Affiliation</span>
                    <span class="rgu-ov-val" style="color: var(--rgu-primary);">Bharathiar University</span>
                </div>
                <div>
                    <button type="button" class="rgu-btn rgu-btn--primary" onclick="openEnquiry()">Secure Spot <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. HORUS-INSPIRED "IMAGINE!" RADIAL FAN SPECIALIZATIONS --}}
    <section id="rgu-as-specializations" class="rgu-panel rgu-panel--plum rgu-spotlight rgu-section">
        <div class="rgu-container">
            <div class="rgu-imagine-head rgu-reveal">
                <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Specialisations</span>
                <div class="rgu-imagine-kicker">IMAGINE!</div>
                <div class="rgu-imagine-sub">Choose the track that fits your ambition</div>
                <div class="rgu-imagine-accent">And you will be</div>
            </div>

            <div class="rgu-imagine-stage rgu-reveal">
                <div class="rgu-beam rgu-beam--left"></div>
                <div class="rgu-beam rgu-beam--right"></div>

                <div class="rgu-imagine-wing rgu-imagine-wing--left">
                    @foreach ($leftWing as $card)
                        <div class="rgu-holo-card">
                            <img src="{{ storage_asset($card['img']) }}" alt="{{ $card['title'] }}" loading="lazy">
                            <div class="rgu-holo-card__label">{{ $card['title'] }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="rgu-imagine-center">
                    <div class="rgu-imagine-center__glow"></div>
                    <div class="rgu-imagine-center__frame">
                        <img src="{{ storage_asset('assets/images/2025/02/experienical.jpg') }}" alt="RSmart Arts &amp; Science">
                    </div>
                    <div class="rgu-imagine-center__pill">
                        <i class="fas fa-cloud"></i>
                        B.Sc. Computer Technology &amp; Cloud Security
                    </div>
                </div>

                <div class="rgu-imagine-wing rgu-imagine-wing--right">
                    @foreach ($rightWing as $card)
                        <div class="rgu-holo-card">
                            <img src="{{ storage_asset($card['img']) }}" alt="{{ $card['title'] }}" loading="lazy">
                            <div class="rgu-holo-card__label">{{ $card['title'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 4. INTERACTIVE EXPANDING GALLERY DECK --}}
    <section class="rgu-panel rgu-panel--warm rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Campus &amp; Tech Tracks</span>
                <h2 class="rgu-title">Life at <span class="rgu-title-gradient">RSmart Arts &amp; Science</span></h2>
            </div>

            <div class="rgu-discover-deck rgu-reveal" style="margin-bottom: 0;">
                <div class="rgu-discover-card">
                    <img src="{{ storage_asset('assets/images/2025/02/Frame-2.png') }}" alt="Arts and Science Hub" loading="lazy">
                    <span class="rgu-discover-card__num">01</span>
                    <div class="rgu-discover-card__body">
                        <h3>B.Sc. Computer Science</h3>
                        <p>Software development, systems management, DB administration &amp; AI certification.</p>
                    </div>
                </div>
                <div class="rgu-discover-card">
                    <img src="{{ storage_asset('assets/images/2025/02/bscit.png') }}" alt="B.Sc. IT" loading="lazy">
                    <span class="rgu-discover-card__num">02</span>
                    <div class="rgu-discover-card__body">
                        <h3>B.Sc. Information Technology</h3>
                        <p>Cloud architecture, IT security &amp; infrastructure management with Data Science.</p>
                    </div>
                </div>
                <div class="rgu-discover-card">
                    <img src="{{ storage_asset('assets/images/2025/02/bscaids.png') }}" alt="B.Sc. AIDS" loading="lazy">
                    <span class="rgu-discover-card__num">03</span>
                    <div class="rgu-discover-card__body">
                        <h3>B.Sc. AI &amp; Data Science</h3>
                        <p>Machine learning engineering, data analytics &amp; predictive AI roles.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. SEMESTER PLANS ON PINNED STICKY-NOTE GRID BOARD --}}
    <section class="rgu-panel rgu-pinboard rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> 3-Year Semester Plans</span>
                <h2 class="rgu-title">Curriculum <span class="rgu-title-gradient">Beyond Classroom</span></h2>
                <p class="rgu-subtitle" style="margin-bottom: 24px;">
                    Switch between the Data &amp; AI track, the Cybersecurity track, and Skill Expansion mandates.
                </p>

                <div class="rgu-tabs" role="tablist" aria-label="Arts & Science Tracks">
                    <button type="button" class="rgu-tab-btn is-active" data-sem-tab="data-ai">Computer Science (Data &amp; AI)</button>
                    <button type="button" class="rgu-tab-btn" data-sem-tab="cyber">CS with Cybersecurity</button>
                    <button type="button" class="rgu-tab-btn" data-sem-tab="skills">Skill Expansion &amp; Hackathons</button>
                </div>
            </div>

            <div class="rgu-sem-panel is-active" data-sem-panel="data-ai">
                @foreach ($dataAiSems as $note)
                    <div class="rgu-sticky-note {{ $note['tone'] }}">
                        <span class="rgu-pin"></span>
                        <div class="rgu-sticky-note__icon"><i class="fas {{ $note['icon'] }}"></i></div>
                        <div class="rgu-sticky-note__cat">{{ $note['cat'] }}</div>
                        <div class="rgu-sticky-note__title">{{ $note['title'] }}</div>
                    </div>
                @endforeach
            </div>

            <div class="rgu-sem-panel" data-sem-panel="cyber">
                @foreach ($cyberSems as $note)
                    <div class="rgu-sticky-note {{ $note['tone'] }}">
                        <span class="rgu-pin"></span>
                        <div class="rgu-sticky-note__icon"><i class="fas {{ $note['icon'] }}"></i></div>
                        <div class="rgu-sticky-note__cat">{{ $note['cat'] }}</div>
                        <div class="rgu-sticky-note__title">{{ $note['title'] }}</div>
                    </div>
                @endforeach
            </div>

            <div class="rgu-sem-panel" data-sem-panel="skills">
                @foreach ($skillNotes as $note)
                    <div class="rgu-sticky-note {{ $note['tone'] }}">
                        <span class="rgu-pin"></span>
                        <div class="rgu-sticky-note__icon"><i class="fas {{ $note['icon'] }}"></i></div>
                        <div class="rgu-sticky-note__cat">{{ $note['cat'] }}</div>
                        <div class="rgu-sticky-note__title">{{ $note['title'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. AVATAR CAREER PATHWAYS + CTA --}}
    <section class="rgu-panel rgu-panel--tint rgu-section">
        <div class="rgu-container">
            <div class="rgu-mentor-grid rgu-reveal" style="margin-bottom: 32px;">
                <article class="rgu-mentor-card">
                    <span class="rgu-avatar">AI</span>
                    <div>
                        <h4>AI &amp; Data Science</h4>
                        <p>ML engineer, data architect, business analyst &amp; big data engineering careers.</p>
                    </div>
                </article>
                <article class="rgu-mentor-card">
                    <span class="rgu-avatar">CS</span>
                    <div>
                        <h4>Cybersecurity</h4>
                        <p>Security analyst, ethical hacker, penetration tester &amp; InfoSec manager.</p>
                    </div>
                </article>
                <article class="rgu-mentor-card">
                    <span class="rgu-avatar">FS</span>
                    <div>
                        <h4>Full Stack &amp; Cloud</h4>
                        <p>Cloud architect, React/Vue &amp; Python/Java full-stack software developer.</p>
                    </div>
                </article>
            </div>

            <div class="rgu-hub-feature rgu-reveal" style="flex-direction: row; align-items: center; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 260px;">
                    <h3>Start Your Tech Journey</h3>
                    <p>Tell us your goals and we will walk you through the Arts &amp; Science programme.</p>
                </div>
                <button type="button" class="rgu-btn rgu-btn--accent" onclick="openEnquiry()">
                    Secure Your Spot <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/essential-addons/eael-1217.js') }}" id="eael-1217-js"></script>
    <script src="{{ versioned_asset('js/home-modern.js') }}"></script>
    <script src="{{ versioned_asset('js/arts-science-modern.js') }}"></script>
@endpush
