@php
    $row1 = [
        'assets/images/2025/02/HCL.webp',
        'assets/images/2025/02/nimble.png',
        'assets/images/2025/02/chainsys.png',
        'assets/images/2025/02/Qualitest.png',
        'assets/images/2025/02/capgemini.webp',
        'assets/images/2025/02/Wipro.webp',
        'assets/images/2025/02/infosys.webp',
        'assets/images/2025/02/Ibm.webp',
        'assets/images/2025/02/tcs.webp',
        'assets/images/2025/02/intellipaat.webp',
        'assets/images/2025/02/paloalto.webp',
        'assets/images/2025/02/zappy.webp',
    ];
    $row2 = [
        'assets/images/2025/02/vivnovation.webp',
        'assets/images/2025/02/ust.webp',
        'assets/images/2025/02/tvs.webp',
        'assets/images/2025/02/turing.webp',
        'assets/images/2025/02/trustt.webp',
        'assets/images/2025/02/tafe.webp',
        'assets/images/2025/02/servicenow.webp',
        'assets/images/2025/02/valuemomentum.webp',
        'assets/images/2025/02/autodesk.webp',
        'assets/images/2025/02/abluva.webp',
        'assets/images/2025/02/zoho.webp',
        'assets/images/2025/02/rently.webp',
    ];
@endphp

<section class="rgu-section rgu-section--surface">
    <div class="rgu-container">
        <div class="rgu-head-center rgu-reveal">
            <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Industry Network</span>
            <h2 class="rgu-title">
                Our Top <span class="rgu-title-gradient">Recruiters</span>
            </h2>
            <p class="rgu-subtitle">
                100+ global technology leaders, enterprise innovators, and high-growth product companies hiring from our campus.
            </p>
        </div>
    </div>

    <div class="rgu-marquee">
        <div class="rgu-marquee__track">
            @foreach (array_merge($row1, $row1) as $logo)
                <div class="rgu-logo-pill">
                    <img src="{{ storage_asset($logo) }}" alt="Recruiter Logo" loading="lazy">
                </div>
            @endforeach
        </div>
    </div>

    <div class="rgu-marquee rgu-marquee--reverse" style="margin-top: 14px;">
        <div class="rgu-marquee__track">
            @foreach (array_merge($row2, $row2) as $logo)
                <div class="rgu-logo-pill">
                    <img src="{{ storage_asset($logo) }}" alt="Recruiter Logo" loading="lazy">
                </div>
            @endforeach
        </div>
    </div>
</section>
