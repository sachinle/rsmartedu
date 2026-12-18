@extends('layouts.app')

@section('title', 'Our Team | Raise Smart Intellect')

@push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-5.15.4/css/all.css') }}" />
    <link rel="stylesheet" href="{{ versioned_asset('css/home-modern.css') }}" media="all" />
    <link rel="stylesheet" href="{{ versioned_asset('css/pages-modern.css') }}" media="all" />
@endpush

@php
    $coaches = [
        ['team' => 'java', 'init' => 'RA', 'name' => 'Ms. Ramya', 'role' => 'Java Full Stack Team'],
        ['team' => 'java', 'init' => 'SH', 'name' => 'Ms. Sharmila', 'role' => 'Java Full Stack Team'],
        ['team' => 'java', 'init' => 'BO', 'name' => 'Mr. Boopathy', 'role' => 'Java Full Stack Team'],
        ['team' => 'java', 'init' => 'MI', 'name' => 'Mr. Mohammed Imra', 'role' => 'Java Full Stack Team'],
        ['team' => 'java', 'init' => 'KA', 'name' => 'Ms. Kaviya', 'role' => 'Java Full Stack Team'],
        ['team' => 'data', 'init' => 'PR', 'name' => 'Ms. Priyadharshini', 'role' => 'Data Engineering Team'],
        ['team' => 'data', 'init' => 'PV', 'name' => 'Ms. Praveena', 'role' => 'Data Engineering Team'],
        ['team' => 'data', 'init' => 'JE', 'name' => 'Ms. Jency', 'role' => 'Data Engineering Team'],
        ['team' => 'data', 'init' => 'SW', 'name' => 'Ms. Sweetika', 'role' => 'Data Engineering Team'],
        ['team' => 'data', 'init' => 'SO', 'name' => 'Ms. Sowmiya', 'role' => 'Data Engineering Team'],
        ['team' => 'cloud', 'init' => 'NA', 'name' => 'Ms. Nandini', 'role' => 'Cloud Engineering Team'],
        ['team' => 'cloud', 'init' => 'AT', 'name' => 'Mr. Arun Thangaiah', 'role' => 'Cloud Engineering Team'],
        ['team' => 'cloud', 'init' => 'AR', 'name' => 'Mr. Aravind', 'role' => 'Cloud Engineering Team'],
        ['team' => 'web', 'init' => 'BH', 'name' => 'Ms. Bhuvaneshwari', 'role' => 'Web Development Team'],
        ['team' => 'web', 'init' => 'DE', 'name' => 'Mr. Deepika', 'role' => 'Web Development Team'],
        ['team' => 'web', 'init' => 'ST', 'name' => 'Ms. Sweetha', 'role' => 'Web Development Team'],
        ['team' => 'soft', 'init' => 'PD', 'name' => 'Ms. Priyadharshini', 'role' => 'Soft Skills & Aptitude'],
        ['team' => 'soft', 'init' => 'VI', 'name' => 'Ms. Vinusha', 'role' => 'Soft Skills & Aptitude'],
        ['team' => 'soft', 'init' => 'DD', 'name' => 'Ms. Dhivya Dharshini', 'role' => 'Soft Skills & Aptitude'],
        ['team' => 'soft', 'init' => 'DH', 'name' => 'Mr. Dhanuskodi', 'role' => 'Soft Skills & Aptitude'],
        ['team' => 'soft', 'init' => 'VA', 'name' => 'Mr. Vaishak', 'role' => 'Soft Skills & Aptitude'],
    ];
@endphp

@section('content')
<div class="rgu-home">
    <section class="rgu-panel rgu-panel--plum rgu-spotlight rgu-section" style="padding: 58px 0;">
        <div class="rgu-container" style="text-align: center;">
            <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Our Academic Coaches</span>
            <h1 class="rgu-hero__heading" style="margin: 0 auto 12px; max-width: 720px;">
                The People Who <span class="rgu-title-gradient">Train You</span>
            </h1>
            <p class="rgu-subtitle" style="margin: 0 auto 24px;">
                Experienced technical, cloud, data, training and soft-skills coaches guide every student through the programme.
            </p>
            <button type="button" class="rgu-btn rgu-btn--accent" onclick="openEnquiry()">Talk to an Advisor <i class="fas fa-arrow-right"></i></button>
        </div>
    </section>

    <section class="rgu-panel rgu-panel--warm rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Leadership</span>
                <h2 class="rgu-title">Centre of Excellence &amp; <span class="rgu-title-gradient">Training Heads</span></h2>
            </div>
            <div class="rgu-mentor-grid rgu-reveal" style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));">
                <article class="rgu-mentor-card" data-tilt><span class="rgu-avatar">AR</span><div><h4>Dr. Arunkumar R</h4><p>Associate Vice President, Centre of Excellence</p></div></article>
                <article class="rgu-mentor-card" data-tilt><span class="rgu-avatar">AP</span><div><h4>Ms. Ananthi P</h4><p>Head, Centre of Excellence</p></div></article>
                <article class="rgu-mentor-card" data-tilt><span class="rgu-avatar">MS</span><div><h4>Ms. Manju S</h4><p>Technical Head, Raise Smart Intellect</p></div></article>
                <article class="rgu-mentor-card" data-tilt><span class="rgu-avatar">AV</span><div><h4>Mr. Arun Vignesh S</h4><p>Head, Training</p></div></article>
            </div>
        </div>
    </section>

    <section class="rgu-panel rgu-panel--tint rgu-section">
        <div class="rgu-container">
            <div class="rgu-head-center rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Faculty &amp; Mentors</span>
                <h2 class="rgu-title">Meet Our <span class="rgu-title-gradient">Coaching Teams</span></h2>
                <div class="rgu-tabs" role="tablist" aria-label="Filter coaches" style="flex-wrap:wrap;justify-content:center;margin-top:16px;margin-bottom:0;">
                    <button type="button" class="rgu-tab-btn is-active" data-school-filter="all">All Teams</button>
                    <button type="button" class="rgu-tab-btn" data-school-filter="java">Java Full Stack</button>
                    <button type="button" class="rgu-tab-btn" data-school-filter="data">Data Engineering</button>
                    <button type="button" class="rgu-tab-btn" data-school-filter="cloud">Cloud Engineering</button>
                    <button type="button" class="rgu-tab-btn" data-school-filter="web">Web Development</button>
                    <button type="button" class="rgu-tab-btn" data-school-filter="soft">Soft Skills &amp; Aptitude</button>
                </div>
            </div>

            <div class="rgu-mentor-grid rgu-reveal" style="grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));">
                @foreach ($coaches as $c)
                    <article class="rgu-mentor-card" data-school="{{ $c['team'] }}">
                        <span class="rgu-avatar">{{ $c['init'] }}</span>
                        <div>
                            <h4>{{ $c['name'] }}</h4>
                            <p>{{ $c['role'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <script src="{{ versioned_asset('js/home-modern.js') }}"></script>
    <script src="{{ versioned_asset('js/pages-modern.js') }}"></script>
@endpush
