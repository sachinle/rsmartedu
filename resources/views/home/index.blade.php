@extends('layouts.app')

@section('title', 'Raise Smart Intellect | Competency-Based Tech Education, Coimbatore')
@section('description', 'Raise Smart Intellect Hub, Coimbatore: industrial immersion learning across Arts & Science, Engineering and Management, with competency-based training and industry mentors.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-5.15.4/css/all.css') }}" />
    <link rel="stylesheet" href="{{ versioned_asset('css/home-modern.css') }}" media="all" />
@endpush

@php
    $row1 = ['HCL.webp','nimble.png','chainsys.png','Qualitest.png','capgemini.webp','Wipro.webp','infosys.webp','Ibm.webp','tcs.webp','intellipaat.webp','paloalto.webp','zappy.webp'];
    $row2 = ['vivnovation.webp','ust.webp','tvs.webp','turing.webp','trustt.webp','tafe.webp','servicenow.webp','valuemomentum.webp','autodesk.webp','abluva.webp','zoho.webp','rently.webp'];
@endphp

@section('content')
<div class="rgu-home">
    {{-- 1. SPLIT HERO WITH KINETIC TEXT + AURORA + FULL-AREA VIDEO --}}
    <section class="rgu-hero rgu-spotlight">
        <div class="rgu-aurora rgu-aurora--1"></div>
        <div class="rgu-aurora rgu-aurora--2"></div>

        <div class="rgu-hero__content">
            <span class="rgu-eyebrow rgu-eyebrow--dark">
                <span class="rgu-eyebrow-dot"></span>
                RAISING YOU SMARTER FOR THE NEW GEN ERA
            </span>
            <h1 class="rgu-hero__heading">
                An institution built for
                <span class="rgu-kinetic-wrap">
                    <span id="rgu-kinetic-word" class="rgu-kinetic-word">EXPERIENTIAL LEARNING</span>
                </span>
            </h1>
            <p class="rgu-hero__lead">
                Raise Smart Intellect is a competency-based, industry-immersion technology institution inside Rathinam IT &amp; Technology Park, Coimbatore — affiliated to Anna &amp; Bharathiar Universities.
            </p>
            <div class="rgu-hero__actions">
                <button type="button" class="rgu-btn rgu-btn--accent" onclick="openEnquiry()">
                    Enquire About Admissions <i class="fas fa-arrow-right"></i>
                </button>
                <a href="{{ route('campus') }}" class="rgu-btn rgu-btn--glass">
                    Explore the Campus
                </a>
            </div>

            <div class="rgu-hero-chips">
                <div class="rgu-float-card">
                    <div class="rgu-float-card__val" data-count="60" data-suffix="+">60+</div>
                    <div class="rgu-float-card__label">IT Companies Within Campus</div>
                </div>
                <div class="rgu-float-card">
                    <div class="rgu-float-card__val" data-count="4000" data-suffix="+">4,000+</div>
                    <div class="rgu-float-card__label">IT Professionals in Community</div>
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

    {{-- LIVE ANNOUNCEMENT TICKER --}}
    <div class="rgu-ticker">
        <div class="rgu-ticker__track">
            @for ($i = 0; $i < 2; $i++)
                <span class="rgu-ticker__item"><span class="rgu-ticker__dot"></span> Admissions Open 2026–27</span>
                <span class="rgu-ticker__item"><span class="rgu-ticker__dot"></span> Highest Package: ₹58 LPA (Batch 2024)</span>
                <span class="rgu-ticker__item"><span class="rgu-ticker__dot"></span> Autodesk ₹41 LPA · ServiceNow ₹35 LPA</span>
                <span class="rgu-ticker__item"><span class="rgu-ticker__dot"></span> 75+ Startups Incubated · 100+ Recruiters</span>
                <span class="rgu-ticker__item"><span class="rgu-ticker__dot"></span> Affiliated to Anna &amp; Bharathiar Universities</span>
            @endfor
        </div>
    </div>

    {{-- 2. AT A GLANCE: UNIFIED SEZ ECOSYSTEM STRIP --}}
    <section class="rgu-panel rgu-panel--warm rgu-section">
        <div class="rgu-container">
            <div class="rgu-highlights-layout">
                <div class="rgu-hub-feature rgu-reveal">
                    <div>
                        <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> At a Glance</span>
                        <h3>A Campus Inside One of India's Working IT Ecosystems</h3>
                        <p>
                            The campus sits in a Special Economic Zone (SEZ) developed by Span Ventures, incorporated on 04.01.2005 under the SEZ Act, 2005.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('campus') }}" class="rgu-btn rgu-btn--accent">Explore Toolkits &amp; SEZ <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="rgu-strip-stack">
                    <article class="rgu-strip-row rgu-reveal">
                        <div class="rgu-strip-row__icon"><i class="fas fa-building"></i></div>
                        <div>
                            <h4><span data-count="60" data-suffix="+">60+</span> IT Companies Within Campus</h4>
                            <p>Surrounded by over 4,000 IT professionals working daily inside the park.</p>
                        </div>
                    </article>
                    <article class="rgu-strip-row rgu-reveal">
                        <div class="rgu-strip-row__icon"><i class="fas fa-rocket"></i></div>
                        <div>
                            <h4><span data-count="75" data-suffix="+">75+</span> Startups Incubated</h4>
                            <p>Direct venture exposure through AIC RAISE (NITI Aayog AIM) and the YES programme.</p>
                        </div>
                    </article>
                    <article class="rgu-strip-row rgu-reveal">
                        <div class="rgu-strip-row__icon"><i class="fas fa-network-wired"></i></div>
                        <div>
                            <h4><span data-count="100" data-suffix="+">100+</span> Recruiters in Networking Circle</h4>
                            <p>Placement training starts on Day 1 with eligibility for super-dream recruiters.</p>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. OUR PROGRAMMES: 3D TILT SHOWCASE CARDS --}}
    <section id="rgu-programmes" class="rgu-panel rgu-panel--tint rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Our Programmes</span>
                <h2 class="rgu-title">Three Programmes, <span class="rgu-title-gradient">One Standard of Excellence</span></h2>
                <p class="rgu-subtitle">Skill-based competency goals, live corporate leadership, and global immersion.</p>
            </div>

            <div class="rgu-prog-grid">
                <article class="rgu-prog-card rgu-reveal" data-tilt>
                    <div class="rgu-prog-card__media">
                        <img src="{{ storage_asset('assets/images/admission/arts.png') }}" alt="Arts &amp; Science">
                        <span class="rgu-prog-card__num">01</span>
                    </div>
                    <div class="rgu-prog-card__body">
                        <span class="rgu-prog-card__badge">Bharathiar University · 36 Months</span>
                        <h3 class="rgu-prog-card__title">Arts &amp; Science (B.Sc.)</h3>
                        <div class="rgu-prog-card__meta">
                            <span class="rgu-chip">3 Years</span>
                            <span class="rgu-chip">+2 Completed</span>
                            <span class="rgu-chip">Opt-in Residential</span>
                        </div>
                        <ul class="rgu-prog-card__list">
                            <li>Computer science &amp; IT tracks in AI, data science &amp; cybersecurity.</li>
                            <li>Leadership sessions from senior technology leaders.</li>
                        </ul>
                        <a href="{{ route('programmes.show', 'rsmart-intellect-arts-science') }}" class="rgu-btn rgu-btn--primary">
                            Explore Programme <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>

                <article class="rgu-prog-card rgu-reveal" data-tilt>
                    <div class="rgu-prog-card__media">
                        <img src="{{ storage_asset('assets/images/admission/engg.png') }}" alt="Engineering">
                        <span class="rgu-prog-card__num">02</span>
                    </div>
                    <div class="rgu-prog-card__body">
                        <span class="rgu-prog-card__badge">Anna University · 48 Months</span>
                        <h3 class="rgu-prog-card__title">Engineering (B.E. / B.Tech.)</h3>
                        <div class="rgu-prog-card__meta">
                            <span class="rgu-chip">4 Years</span>
                            <span class="rgu-chip">+2 Completed</span>
                            <span class="rgu-chip">16 Certifications</span>
                        </div>
                        <ul class="rgu-prog-card__list">
                            <li>Four engineering programmes in CSE, Cybersecurity, AI&amp;DS &amp; AI&amp;ML.</li>
                            <li>Global immersion internship in the final year.</li>
                        </ul>
                        <a href="{{ route('programmes.show', 'rsmart-intellect-engineering') }}" class="rgu-btn rgu-btn--primary">
                            Explore Programme <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>

                <article class="rgu-prog-card rgu-reveal" data-tilt>
                    <div class="rgu-prog-card__media">
                        <img src="{{ storage_asset('assets/images/admission/IT-park.png') }}" alt="Management">
                        <span class="rgu-prog-card__num">03</span>
                    </div>
                    <div class="rgu-prog-card__body">
                        <span class="rgu-prog-card__badge">Anna / Bharathiar Univ. · 24 Months</span>
                        <h3 class="rgu-prog-card__title">Management (MBA)</h3>
                        <div class="rgu-prog-card__meta">
                            <span class="rgu-chip">2 Years</span>
                            <span class="rgu-chip">UG Degree</span>
                            <span class="rgu-chip">Full / Part Time</span>
                        </div>
                        <ul class="rgu-prog-card__list">
                            <li>Business, analytics, marketing &amp; global supply chains.</li>
                            <li>Taught through live startup &amp; MNC projects.</li>
                        </ul>
                        <a href="{{ route('programmes.show', 'rsmart-intellect-management') }}" class="rgu-btn rgu-btn--primary">
                            Explore Programme <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- 4. OUR APPROACH: CONNECTED TIMELINE + MENTOR AVATAR CARDS --}}
    <section class="rgu-panel rgu-panel--sky rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Our Approach &amp; Mentorship</span>
                <h2 class="rgu-title">Four Ways of Learning, <span class="rgu-title-gradient">One Model of Growth</span></h2>
                <p class="rgu-subtitle">Corporate heads — including CEOs, CXOs and CTOs — deliver live sessions that show leadership in practice.</p>
            </div>

            <div class="rgu-timeline" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 34px;">
                <div class="rgu-step-node rgu-reveal">
                    <div class="rgu-step-node__medal">
                        <img src="{{ storage_asset('assets/images/2025/02/Screenshot-2025-02-03-165044-150x150.png') }}" alt="Experiential">
                        <span class="rgu-step-node__badge">01</span>
                    </div>
                    <h3>Experiential Learning</h3>
                    <p>Learning through real work and practical application.</p>
                </div>
                <div class="rgu-step-node rgu-reveal">
                    <div class="rgu-step-node__medal">
                        <img src="{{ storage_asset('assets/images/2025/02/Screenshot-2025-02-03-165410-150x150.png') }}" alt="Peer">
                        <span class="rgu-step-node__badge">02</span>
                    </div>
                    <h3>Peer Learning</h3>
                    <p>Collaborative problem-solving with peers.</p>
                </div>
                <div class="rgu-step-node rgu-reveal">
                    <div class="rgu-step-node__medal">
                        <img src="{{ storage_asset('assets/images/2025/02/Screenshot-2025-02-03-165044-150x150.png') }}" alt="Self">
                        <span class="rgu-step-node__badge">03</span>
                    </div>
                    <h3>Self Learning</h3>
                    <p>Ownership of progress and personal interests.</p>
                </div>
                <div class="rgu-step-node rgu-reveal">
                    <div class="rgu-step-node__medal">
                        <img src="{{ storage_asset('assets/images/2025/02/Screenshot-2025-02-03-165410-150x150.png') }}" alt="Collaborative">
                        <span class="rgu-step-node__badge">04</span>
                    </div>
                    <h3>Collaborative Learning</h3>
                    <p>Shared projects that build teamwork.</p>
                </div>
            </div>

            <div class="rgu-arc-wrap rgu-reveal" style="text-align: center;">
                <span class="rgu-arc-header-pill">Three Dedicated Competency Mentors</span>
                <div class="rgu-arc-grid">
                    <div class="rgu-arc-step">
                        <div class="rgu-arc-glow"></div>
                        <svg class="rgu-arc-svg" viewBox="0 0 280 290" fill="none" aria-hidden="true">
                            <path d="M 140 26 A 120 120 0 0 1 140 266" stroke="#1a93d6" stroke-width="6" stroke-linecap="round"/>
                        </svg>
                        <div class="rgu-arc-top"><i class="fas fa-briefcase"></i></div>
                        <div class="rgu-arc-pill"><b>01</b> Portfolio Building</div>
                        <p class="rgu-arc-desc">Professional portfolio, personal brand and leadership qualities.</p>
                        <div class="rgu-arc-dot"></div>
                    </div>
                    <div class="rgu-arc-step">
                        <div class="rgu-arc-glow"></div>
                        <svg class="rgu-arc-svg" viewBox="0 0 280 290" fill="none" aria-hidden="true">
                            <path d="M 140 26 A 120 120 0 0 1 140 266" stroke="#912a8f" stroke-width="6" stroke-linecap="round"/>
                        </svg>
                        <div class="rgu-arc-top"><i class="fas fa-comments"></i></div>
                        <div class="rgu-arc-pill"><b>02</b> Life Skills</div>
                        <p class="rgu-arc-desc">Communication and essential professional capabilities.</p>
                        <div class="rgu-arc-dot"></div>
                    </div>
                    <div class="rgu-arc-step">
                        <div class="rgu-arc-glow"></div>
                        <svg class="rgu-arc-svg" viewBox="0 0 280 290" fill="none" aria-hidden="true">
                            <path d="M 140 26 A 120 120 0 0 1 140 266" stroke="#1a93d6" stroke-width="6" stroke-linecap="round"/>
                        </svg>
                        <div class="rgu-arc-top"><i class="fas fa-chart-line"></i></div>
                        <div class="rgu-arc-pill"><b>03</b> Expertise Elevation</div>
                        <p class="rgu-arc-desc">Technical expertise in the evolving world of technology.</p>
                        <div class="rgu-arc-dot"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. PLACEMENT OUTCOMES: DARK PLUM KPI STRIP + COHORT LADDER + MARQUEE --}}
    <section class="rgu-panel rgu-panel--plum rgu-spotlight rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Placement</span>
                <h2 class="rgu-title">Placement Training <span class="rgu-title-gradient">From the First Day</span></h2>
                <p class="rgu-subtitle">Eligibility for super-dream recruiters backed by our Centre of Excellence.</p>
            </div>

            <div class="rgu-kpi-strip rgu-reveal">
                <div class="rgu-kpi-box">
                    <div class="rgu-kpi-box__num" data-count="58" data-prefix="₹" data-suffix=" LPA">₹58 LPA</div>
                    <div class="rgu-kpi-box__label">Highest Package (2024 Batch · Avg 5.5 LPA)</div>
                </div>
                <div class="rgu-kpi-box">
                    <div class="rgu-kpi-box__num" data-count="41" data-prefix="₹" data-suffix=" LPA">₹41 LPA</div>
                    <div class="rgu-kpi-box__label">Autodesk · Highest CSE Offer</div>
                </div>
                <div class="rgu-kpi-box">
                    <div class="rgu-kpi-box__num" data-count="35" data-prefix="₹" data-suffix=" LPA">₹35 LPA</div>
                    <div class="rgu-kpi-box__label">ServiceNow · AI &amp; DS Offer</div>
                </div>
            </div>

            <div class="rgu-cohort-ladder rgu-reveal" style="margin-bottom: 30px;">
                <div class="rgu-cohort-row-card">
                    <div class="rgu-cohort-name">Batch 2024</div>
                    <div class="rgu-cohort-metric">Avg. CTC <strong>5.5 LPA</strong></div>
                    <div class="rgu-cohort-metric">Median CTC <strong>3.75 LPA</strong></div>
                    <div class="rgu-cohort-metric">Highest CTC <strong>58 LPA</strong></div>
                    <div class="rgu-bar-track"><div class="rgu-bar-fill" data-width="100%"></div></div>
                </div>
            </div>
        </div>

        <div class="rgu-marquee">
            <div class="rgu-marquee__track">
                @foreach (array_merge($row1, $row1) as $logo)
                    <div class="rgu-logo-pill"><img src="{{ storage_asset('assets/images/2025/02/' . $logo) }}" alt="Recruiter" loading="lazy"></div>
                @endforeach
            </div>
        </div>
        <div class="rgu-marquee rgu-marquee--reverse" style="margin-top: 12px;">
            <div class="rgu-marquee__track">
                @foreach (array_merge($row2, $row2) as $logo)
                    <div class="rgu-logo-pill"><img src="{{ storage_asset('assets/images/2025/02/' . $logo) }}" alt="Recruiter" loading="lazy"></div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. COMPETENCY SKILL BOARD: PINNED STICKY NOTES ON DARK GRID WALL --}}
    <section class="rgu-panel rgu-pinboard rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Specialisation</span>
                <h2 class="rgu-title">Competency <span class="rgu-title-gradient">Skill Mapping</span></h2>
                <p class="rgu-subtitle">Six technical competencies pinned into every programme track.</p>
            </div>

            <div class="rgu-notes-grid rgu-reveal">
                <div class="rgu-sticky-note">
                    <span class="rgu-pin"></span>
                    <div class="rgu-sticky-note__icon"><i class="fas fa-lightbulb"></i></div>
                    <h4>Critical Thinking</h4>
                    <p>Analysis, decision-making and debugging in technical contexts.</p>
                </div>
                <div class="rgu-sticky-note rgu-sticky-note--plum">
                    <span class="rgu-pin"></span>
                    <div class="rgu-sticky-note__icon"><i class="fas fa-microchip"></i></div>
                    <h4>Tech Aptitude</h4>
                    <p>Adapting quickly to new tools and technologies.</p>
                </div>
                <div class="rgu-sticky-note rgu-sticky-note--sky">
                    <span class="rgu-pin"></span>
                    <div class="rgu-sticky-note__icon"><i class="fas fa-code"></i></div>
                    <h4>Developer Stack</h4>
                    <p>Front end, back end, databases, DevOps and mobile.</p>
                </div>
                <div class="rgu-sticky-note rgu-sticky-note--sky">
                    <span class="rgu-pin"></span>
                    <div class="rgu-sticky-note__icon"><i class="fas fa-database"></i></div>
                    <h4>Data Engineering</h4>
                    <p>Data preparation, analytics, classification and evaluation.</p>
                </div>
                <div class="rgu-sticky-note">
                    <span class="rgu-pin"></span>
                    <div class="rgu-sticky-note__icon"><i class="fas fa-shield-alt"></i></div>
                    <h4>Cybersecurity</h4>
                    <p>IoT, cloud, zero trust, blockchain and legal frameworks.</p>
                </div>
                <div class="rgu-sticky-note rgu-sticky-note--plum">
                    <span class="rgu-pin"></span>
                    <div class="rgu-sticky-note__icon"><i class="fas fa-robot"></i></div>
                    <h4>Prompt Engineering</h4>
                    <p>Role assignment, output styling and zero-shot &amp; few-shot prompting.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. DISTINCTIVE FEATURES: INTERACTIVE SWITCHER + CAMPUS STAGE --}}
    <section class="rgu-panel rgu-panel--warm rgu-section">
        <div class="rgu-container">
            <div class="rgu-why-grid">
                <div>
                    <div class="rgu-reveal" style="margin-bottom: 20px;">
                        <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> What Sets Us Apart</span>
                        <h2 class="rgu-title">Distinctive <span class="rgu-title-gradient">Features</span></h2>
                    </div>
                    <div class="rgu-way-list rgu-reveal">
                        <div class="rgu-way-item is-active" data-img="{{ storage_asset('assets/images/2024/01/IMG_3963-scaled.jpg') }}" data-title="Live Sessions from CEOs, CXOs & CTOs" data-desc="Corporate leaders teach live, showing leadership in practice inside our working IT park with 60+ companies and 4,000+ professionals.">
                            <img src="{{ storage_asset('assets/images/2025/02/Screenshot-2025-02-03-165213.png') }}" alt="Live Sessions">
                            <div><h4>Live Sessions from CEOs, CXOs &amp; CTOs</h4><p>Working IT park with 60+ companies &amp; 4,000+ pros.</p></div>
                        </div>
                        <div class="rgu-way-item" data-img="{{ storage_asset('assets/images/2025/02/experienical.jpg') }}" data-title="16 Certifications & Pooled Cloud Toolkits" data-desc="IBM, Meta, Google, AWS, Palo Alto Networks & DeepLearning.AI certifications, plus pooled AWS, Google Cloud, Hostinger, MongoDB, Udemy & Coursera Premium.">
                            <img src="{{ storage_asset('assets/images/2025/02/Screenshot-2025-02-03-165354.png') }}" alt="Certifications">
                            <div><h4>16 Certifications &amp; Pooled Cloud Tools</h4><p>AWS, Google Cloud, MongoDB, Udemy &amp; Coursera Premium.</p></div>
                        </div>
                        <div class="rgu-way-item" data-img="{{ storage_asset('assets/images/2025/02/hub.jpg') }}" data-title="Monthly Skill Challenges & Entrepreneurship" data-desc="A new practical challenge every month, plus the YES programme and access to 75+ incubated startups through AIC RAISE.">
                            <img src="{{ storage_asset('assets/images/2025/02/Screenshot-2025-02-03-165044.png') }}" alt="Monthly Challenges">
                            <div><h4>Monthly Challenges &amp; YES Entrepreneurship</h4><p>Access to 75+ incubated startups through AIC RAISE.</p></div>
                        </div>
                    </div>
                </div>
                <div class="rgu-way-stage rgu-reveal">
                    <img id="rgu-way-img" src="{{ storage_asset('assets/images/2024/01/IMG_3963-scaled.jpg') }}" alt="Campus Advantage">
                    <div class="rgu-way-stage__caption">
                        <strong id="rgu-way-title">Live Sessions from CEOs, CXOs &amp; CTOs</strong>
                        <span id="rgu-way-desc">Corporate leaders teach live, showing leadership in practice inside our working IT park with 60+ companies and 4,000+ professionals.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 8. STUDENT VOICES (MIDNIGHT SPOTLIGHT) + PLACEMENT POSTERS MOSAIC --}}
    <section class="rgu-panel rgu-panel--night rgu-spotlight rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Student Voices</span>
                <h2 class="rgu-title">Our <span class="rgu-title-gradient">Testimonials</span></h2>
            </div>

            <div class="rgu-testi-grid" style="margin-bottom: 42px;">
                <article class="rgu-testi-card rgu-reveal">
                    <img src="{{ storage_asset('assets/images/2025/02/Henry_1_2_11zon.png') }}" alt="Henry Testimonial" loading="lazy">
                    <div class="rgu-testi-card__name">Henry</div>
                    <div class="rgu-testi-card__role">R-Smart Student</div>
                </article>
                <article class="rgu-testi-card rgu-testi-card--featured rgu-reveal">
                    <img src="{{ storage_asset('assets/images/2025/02/Adhithya_1_1_11zon.png') }}" alt="Adhithya Testimonial" loading="lazy">
                    <div class="rgu-testi-card__name">Adhithya</div>
                    <div class="rgu-testi-card__role">R-Smart Student • Spotlight</div>
                </article>
                <article class="rgu-testi-card rgu-reveal">
                    <img src="{{ storage_asset('assets/images/2025/02/Devi_Shree_1_3_11zon.png') }}" alt="Devi Shree Testimonial" loading="lazy">
                    <div class="rgu-testi-card__name">Devi Shree</div>
                    <div class="rgu-testi-card__role">R-Smart Student</div>
                </article>
            </div>

            <div class="rgu-stack-stage rgu-reveal">
                <div id="rgu-stack-deck" class="rgu-stack-cards">
                    <div class="rgu-stack-card" data-pos="0" data-title="Super-Dream Placements" data-sub="Batch 2024 · ₹58 LPA Highest CTC">
                        <img src="{{ storage_asset('assets/images/2025/07/WhatsApp-Image-2025-07-08-at-10.41.30-AM-768x768.jpeg') }}" alt="Placement Highlight 1" loading="lazy">
                    </div>
                    <div class="rgu-stack-card" data-pos="1" data-title="Top Tech Recruiters" data-sub="Autodesk ₹41 LPA · ServiceNow ₹35 LPA">
                        <img src="{{ storage_asset('assets/images/2025/07/WhatsApp-Image-2025-07-08-at-10.41.36-AM-768x768.jpeg') }}" alt="Placement Highlight 2" loading="lazy">
                    </div>
                    <div class="rgu-stack-card" data-pos="2" data-title="Day-1 Placement Training" data-sub="Centre of Excellence Coaching">
                        <img src="{{ storage_asset('assets/images/2025/07/WhatsApp-Image-2025-07-08-at-3.01.02-PM-768x768.jpeg') }}" alt="Placement Highlight 3" loading="lazy">
                    </div>
                    <div class="rgu-stack-card" data-pos="3" data-title="Campus Achievers" data-sub="100+ Global Recruiting Partners">
                        <img src="{{ storage_asset('assets/images/2025/06/WhatsApp-Image-2025-06-07-at-10.40.10-AM-768x1086.jpeg') }}" alt="Placement Highlight 4" loading="lazy">
                    </div>
                </div>

                <div>
                    <div id="rgu-stack-count" class="rgu-stack-count">1/4</div>
                    <h3 id="rgu-stack-title" class="rgu-stack-title">Super-Dream Placements</h3>
                    <p id="rgu-stack-sub" class="rgu-stack-sub">Batch 2024 · ₹58 LPA Highest CTC</p>
                    <div class="rgu-stack-nav">
                        <button id="rgu-stack-prev" class="rgu-stack-btn" type="button" aria-label="Previous highlight"><i class="fas fa-chevron-left"></i></button>
                        <button id="rgu-stack-next" class="rgu-stack-btn" type="button" aria-label="Next highlight"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 9. DISCOVER THE INSTITUTION + FAQ ACCORDION --}}
    <section class="rgu-panel rgu-panel--tint rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Explore</span>
                <h2 class="rgu-title">Discover the <span class="rgu-title-gradient">Institution</span></h2>
            </div>

            <div class="rgu-discover-deck rgu-reveal">
                <a href="{{ route('campus') }}" class="rgu-discover-card">
                    <img src="{{ storage_asset('assets/images/2025/02/hub.jpg') }}" alt="Campus &amp; Toolkits" loading="lazy">
                    <span class="rgu-discover-card__num">01</span>
                    <div class="rgu-discover-card__body">
                        <h3>Campus &amp; Toolkits</h3>
                        <p>Hubs, toolkits, 16 certifications &amp; campus life.</p>
                        <span class="rgu-discover-card__cta">Explore <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
                <a href="{{ route('team') }}" class="rgu-discover-card">
                    <img src="{{ storage_asset('assets/images/2024/01/IMG_3963-scaled.jpg') }}" alt="Our Team" loading="lazy">
                    <span class="rgu-discover-card__num">02</span>
                    <div class="rgu-discover-card__body">
                        <h3>Our Team</h3>
                        <p>Coaches and mentors across the institution.</p>
                        <span class="rgu-discover-card__cta">Meet Coaches <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
                <a href="{{ route('placements') }}" class="rgu-discover-card">
                    <img src="{{ storage_asset('assets/images/2025/02/experienical.jpg') }}" alt="Placements" loading="lazy">
                    <span class="rgu-discover-card__num">03</span>
                    <div class="rgu-discover-card__body">
                        <h3>Placements</h3>
                        <p>Top packages, recruiters and batch outcomes.</p>
                        <span class="rgu-discover-card__cta">View Outcomes <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
                <a href="{{ route('admission') }}" class="rgu-discover-card">
                    <img src="{{ storage_asset('assets/images/admission/about-img.jpg') }}" alt="Admissions &amp; Fees" loading="lazy">
                    <span class="rgu-discover-card__num">04</span>
                    <div class="rgu-discover-card__body">
                        <h3>Admissions &amp; Fees</h3>
                        <p>Fee structure and the 8-step admission process.</p>
                        <span class="rgu-discover-card__cta">Apply Now <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
            </div>

            <div class="rgu-faq-grid">
                <div class="rgu-faq-cta rgu-reveal">
                    <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Admissions 2026–27</span>
                    <h3>Begin Your Association With Raise Smart Intellect</h3>
                    <p>Admissions are open for 2026–27. Speak with our admissions team today.</p>
                    <div style="display:flex; flex-wrap:wrap; gap:12px;">
                        <button type="button" class="rgu-btn rgu-btn--accent" onclick="openEnquiry()">Enquire Now</button>
                        <a href="{{ route('admission') }}" class="rgu-btn rgu-btn--glass">Fees &amp; Steps</a>
                    </div>
                </div>

                <div class="rgu-faq-list rgu-reveal">
                    <div class="rgu-faq-item is-open">
                        <button type="button" class="rgu-faq-q" aria-expanded="true">
                            <span>Which universities are the programmes affiliated to?</span>
                            <span class="rgu-faq-icon">+</span>
                        </button>
                        <div class="rgu-faq-a">
                            Arts &amp; Science (B.Sc.) programmes are affiliated to Bharathiar University. Engineering programmes are affiliated to Anna University, and Management is linked to both Anna and Bharathiar Universities.
                        </div>
                    </div>
                    <div class="rgu-faq-item">
                        <button type="button" class="rgu-faq-q" aria-expanded="false">
                            <span>What are the fees?</span>
                            <span class="rgu-faq-icon">+</span>
                        </button>
                        <div class="rgu-faq-a">
                            Tuition is ₹1,50,000 per year for R-Smart Pro (B.Sc.), ₹2,25,000 per year for R-Smart Intellect (B.Sc.), and ₹4,50,000 per year for R-Smart Intellect (B.E. / B.Tech.), plus one-time admission/registration fees.
                        </div>
                    </div>
                    <div class="rgu-faq-item">
                        <button type="button" class="rgu-faq-q" aria-expanded="false">
                            <span>What is the eligibility?</span>
                            <span class="rgu-faq-icon">+</span>
                        </button>
                        <div class="rgu-faq-a">
                            Arts &amp; Science and Engineering require +2 completion. Management requires a UG degree.
                        </div>
                    </div>
                    <div class="rgu-faq-item">
                        <button type="button" class="rgu-faq-q" aria-expanded="false">
                            <span>How does placement support work?</span>
                            <span class="rgu-faq-icon">+</span>
                        </button>
                        <div class="rgu-faq-a">
                            Placement training starts on Day 1. Students are eligible to face super-dream category recruiters, and a dedicated Centre of Excellence provides hands-on support.
                        </div>
                    </div>
                    <div class="rgu-faq-item">
                        <button type="button" class="rgu-faq-q" aria-expanded="false">
                            <span>Is a residential option available?</span>
                            <span class="rgu-faq-icon">+</span>
                        </button>
                        <div class="rgu-faq-a">
                            Yes. The programmes are regular, with an opt-in residential option. Details are available from the admissions team.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <script src="{{ versioned_asset('js/home-modern.js') }}"></script>
@endpush
