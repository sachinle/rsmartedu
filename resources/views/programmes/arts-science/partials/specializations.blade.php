@php
    $leftWing = [
        ['img' => 'assets/images/admission/CSE-sample.jpg', 'title' => 'B.Sc Computer Science'],
        ['img' => 'assets/images/admission/IT-Sample.jpg', 'title' => 'B.Sc Information Technology'],
        ['img' => 'assets/images/admission/AI-Sample.jpg', 'title' => 'B.Sc Computer Science (Artificial Intelligence)'],
        ['img' => 'assets/images/admission/CyberSecurity-Sample.jpg', 'title' => 'B.Sc Computer Science With Cybersecurity'],
    ];
    $rightWing = [
        ['img' => 'assets/images/admission/AIDS-Sample.jpg', 'title' => 'B.Sc Computer Science (AIDS)'],
        ['img' => 'assets/images/admission/DS&A-sample.jpg', 'title' => 'B.Sc Data Science & Analytics'],
        ['img' => 'assets/images/admission/DS-Sample.jpg', 'title' => 'B.Sc Computer Science (Data Science)'],
        ['img' => 'assets/images/admission/BC-Sample.jpg', 'title' => 'B.Sc CT (Blockchain & Distributed Computing)'],
    ];
@endphp

<section id="rgu-as-specializations" class="rgu-panel rgu-panel--plum rgu-spotlight rgu-section">
    <div class="rgu-container">
        <div class="rgu-imagine-head rgu-reveal">
            <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> 9 Career-Ready Specializations</span>
            <div class="rgu-imagine-kicker">IMAGINE!</div>
            <div class="rgu-imagine-sub">What you want to be?</div>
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
                    <img src="{{ storage_asset('assets/images/2025/02/experienical.jpg') }}" alt="RSmart Intellect Student">
                </div>
                <div class="rgu-imagine-center__pill">
                    <i class="fas fa-cloud"></i>
                    B.Sc Computer Science (Cloud Technology &amp; Information Security)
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

        <div class="rgu-spec-banner rgu-reveal">
            <strong>RSmart Intellect Hub</strong> has emerged as the pinnacle of tech-focused education, offering an outcome-based space and methodology tailored for aspiring tech professionals.
        </div>
    </div>
</section>
