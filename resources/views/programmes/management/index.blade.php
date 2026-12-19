@extends('layouts.app')

@section('title', 'Management | Raise Smart Intellect')

@push('styles')
    <link rel="stylesheet" href="{{ versioned_asset('css/programmes/programme.css') }}" media="all" />
    <link rel="stylesheet" href="{{ asset('css/essential-addons/eael-1724.css') }}" media="all" />
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-5.15.4/css/all.css') }}" />
    <link rel="stylesheet" href="{{ versioned_asset('css/home-modern.css') }}" media="all" />
    <link rel="stylesheet" href="{{ versioned_asset('css/arts-science-modern.css') }}" media="all" />
    <link rel="stylesheet" href="{{ versioned_asset('css/pages-modern.css') }}" media="all" />
@endpush

@php
    $focusAreas = [
        ['img' => 'assets/images/2024/01/icons8-global-64-1.png', 'title' => 'Global Business Management', 'desc' => 'Modern management practice for international markets.'],
        ['img' => 'assets/images/2024/01/icons8-global-64.png', 'title' => 'Global Brand Building', 'desc' => 'Creating and growing brands across global audiences.'],
        ['img' => 'assets/images/2024/01/icons8-marketing-64.png', 'title' => 'Advanced Marketing Strategies', 'desc' => 'Data-driven marketing approaches.'],
        ['img' => 'assets/images/2024/01/icons8-management-64.png', 'title' => 'Change Management', 'desc' => 'Leading teams and organisations through transitions.'],
        ['img' => 'assets/images/2024/01/icons8-money-64.png', 'title' => 'Modern Finance Management', 'desc' => 'Contemporary financial planning and control.'],
        ['img' => 'assets/images/2024/01/icons8-data-analytics-64.png', 'title' => 'Advanced Data Analytics', 'desc' => 'Turning data into business decisions.'],
        ['img' => 'assets/images/2024/01/icons8-business-growth-64.png', 'title' => 'Business Intelligence', 'desc' => 'Dashboards and insight for management decisions.'],
        ['img' => 'assets/images/2024/01/icons8-global-64-1-1.png', 'title' => 'Business in Geopolitics', 'desc' => 'How global events shape markets and strategy.'],
        ['img' => 'assets/images/2024/01/icons8-supply-chain-management-64.png', 'title' => 'Global Supply Chain Management', 'desc' => 'Designing and running supply networks across borders.'],
    ];
@endphp

@section('content')
<div class="rgu-home">
    {{-- 1. SPLIT HERO --}}
    <section class="rgu-hero rgu-spotlight">
        <div class="rgu-aurora rgu-aurora--1"></div>
        <div class="rgu-aurora rgu-aurora--2"></div>

        <div class="rgu-hero__content">
            <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> MANAGEMENT PROGRAMME · 24 MONTHS</span>
            <h1 class="rgu-hero__heading">
                Management for a
                <span class="rgu-kinetic-wrap"><span id="rgu-kinetic-word" class="rgu-kinetic-word">TECH-DRIVEN ECONOMY</span></span>
            </h1>
            <p class="rgu-hero__lead">
                A two-year programme that builds business and career skills through live projects with startups and multinational companies inside Rathinam IT Park.
            </p>
            <div class="rgu-hero__actions">
                <button type="button" class="rgu-btn rgu-btn--accent" onclick="openEnquiry()">Secure Your Spot <i class="fas fa-arrow-right"></i></button>
                <a href="{{ route('admission') }}" class="rgu-btn rgu-btn--glass">Admissions &amp; Fees</a>
            </div>
            <div class="rgu-hero-chips">
                <div class="rgu-float-card"><div class="rgu-float-card__val">24 Months</div><div class="rgu-float-card__label">Full Time or Part Time</div></div>
                <div class="rgu-float-card"><div class="rgu-float-card__val">Live Labs</div><div class="rgu-float-card__label">Startup &amp; MNC Immersion</div></div>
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
                <div class="rgu-ov-item"><span class="rgu-ov-label">Duration</span><span class="rgu-ov-val">24 Months (2 Years)</span></div>
                <div class="rgu-ov-item"><span class="rgu-ov-label">Mode</span><span class="rgu-ov-val">Full Time or Part Time</span></div>
                <div class="rgu-ov-item"><span class="rgu-ov-label">Campus</span><span class="rgu-ov-val">Rathinam IT Park, Eachanari</span></div>
                <div class="rgu-ov-item"><span class="rgu-ov-label">Affiliation</span><span class="rgu-ov-val" style="color:var(--rgu-primary);">Anna / Bharathiar Univ.</span></div>
                <div><button type="button" class="rgu-btn rgu-btn--primary" onclick="openEnquiry()">Secure Spot <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </section>

    {{-- 3. 9 FOCUS AREAS: 3D TILT BUSINESS GRID --}}
    <section class="rgu-panel rgu-panel--warm rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Focus Areas</span>
                <h2 class="rgu-title">Build Your <span class="rgu-title-gradient">Business and Career</span></h2>
            </div>

            <div class="rgu-mentor-grid rgu-reveal">
                @foreach ($focusAreas as $area)
                    <article class="rgu-mentor-card" data-tilt>
                        <img src="{{ storage_asset($area['img']) }}" alt="{{ $area['title'] }}" style="width:48px;height:48px;object-fit:contain;flex-shrink:0;">
                        <div>
                            <h4>{{ $area['title'] }}</h4>
                            <p>{{ $area['desc'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. SEMESTER BY SEMESTER: DARK PLUM EXECUTIVE ROADMAP --}}
    <section class="rgu-panel rgu-panel--plum rgu-spotlight rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Semester by Semester</span>
                <h2 class="rgu-title">Learning Beyond <span class="rgu-title-gradient">The Classroom</span></h2>
            </div>

            <div class="rgu-exec-roadmap">
                <article class="rgu-exec-step rgu-reveal">
                    <span class="rgu-exec-step__num">Semester 1</span>
                    <h4>Problem Solving &amp; Decision Making</h4>
                    <p>Live projects with a real startup, plus international courses and certifications.</p>
                </article>
                <article class="rgu-exec-step rgu-reveal">
                    <span class="rgu-exec-step__num">Semester 2</span>
                    <h4>Strategy Creation &amp; Execution</h4>
                    <p>A Business Bay drop-shipping challenge, plus international courses and certifications.</p>
                </article>
                <article class="rgu-exec-step rgu-reveal">
                    <span class="rgu-exec-step__num">Semester 3</span>
                    <h4>Smart Manager of the Smarter Future</h4>
                    <p>Living Labs: work with a startup for a full semester, plus international certifications.</p>
                </article>
                <article class="rgu-exec-step rgu-reveal">
                    <span class="rgu-exec-step__num">Semester 4</span>
                    <h4>Business Administration</h4>
                    <p>Work on a real-world problem statement set by a multinational company to shape your major.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- 5. HOW WE TRAIN: 4-STEP CONNECTED TIMELINE + CTA --}}
    <section class="rgu-panel rgu-panel--sky rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> How We Train</span>
                <h2 class="rgu-title">Executive <span class="rgu-title-gradient">Learning Model</span></h2>
            </div>

            <div class="rgu-timeline" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 34px;">
                <div class="rgu-step-node rgu-reveal">
                    <div class="rgu-step-node__medal"><img src="{{ storage_asset('assets/images/2025/02/Screenshot-2025-02-03-165044-150x150.png') }}" alt="Journey"><span class="rgu-step-node__badge">01</span></div>
                    <h3>Pre-Defined Journey</h3>
                    <p>Structured curriculum with clear milestones, sequential skill path &amp; assessments.</p>
                </div>
                <div class="rgu-step-node rgu-reveal">
                    <div class="rgu-step-node__medal"><img src="{{ storage_asset('assets/images/2025/02/Screenshot-2025-02-03-165410-150x150.png') }}" alt="Activities"><span class="rgu-step-node__badge">02</span></div>
                    <h3>Student-Led Activities</h3>
                    <p>Projects driven by student interests building leadership &amp; problem-solving.</p>
                </div>
                <div class="rgu-step-node rgu-reveal">
                    <div class="rgu-step-node__medal"><img src="{{ storage_asset('assets/images/2025/02/Screenshot-2025-02-03-165044-150x150.png') }}" alt="Challenges"><span class="rgu-step-node__badge">03</span></div>
                    <h3>Monthly Challenge</h3>
                    <p>Targeted skill challenges in a competitive yet collaborative setting.</p>
                </div>
                <div class="rgu-step-node rgu-reveal">
                    <div class="rgu-step-node__medal"><img src="{{ storage_asset('assets/images/2025/02/Screenshot-2025-02-03-165410-150x150.png') }}" alt="Pilot"><span class="rgu-step-node__badge">04</span></div>
                    <h3>Industrial Pilot Projects</h3>
                    <p>Real-world industry scenarios guided by corporate experts.</p>
                </div>
            </div>

            <div class="rgu-hub-feature rgu-reveal" style="flex-direction: row; align-items: center; flex-wrap: wrap;">
                <div style="flex:1; min-width:260px;">
                    <h3>Ready to Lead?</h3>
                    <p>Speak to our team about the management programme and your career goals.</p>
                </div>
                <button type="button" class="rgu-btn rgu-btn--accent" onclick="openEnquiry()">Secure Your Spot <i class="fas fa-arrow-right"></i></button>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/essential-addons/eael-1724.js') }}" id="eael-1724-js"></script>
    <script src="{{ versioned_asset('js/home-modern.js') }}"></script>
    <script src="{{ versioned_asset('js/pages-modern.js') }}"></script>
@endpush
