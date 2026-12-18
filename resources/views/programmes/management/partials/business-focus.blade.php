@php
    $focusAreas = [
        ['img' => 'assets/images/2024/01/icons8-global-64-1.png', 'title' => 'Modern Global Business Management'],
        ['img' => 'assets/images/2024/01/icons8-global-64.png', 'title' => 'Global Brand Building'],
        ['img' => 'assets/images/2024/01/icons8-marketing-64.png', 'title' => 'Advanced Marketing Strategies'],
        ['img' => 'assets/images/2024/01/icons8-management-64.png', 'title' => 'Change Management'],
        ['img' => 'assets/images/2024/01/icons8-money-64.png', 'title' => 'Modern Finance Management'],
        ['img' => 'assets/images/2024/01/icons8-data-analytics-64.png', 'title' => 'Advanced Data Analytics'],
        ['img' => 'assets/images/2024/01/icons8-business-growth-64.png', 'title' => 'Business Intelligence'],
        ['img' => 'assets/images/2024/01/icons8-global-64-1-1.png', 'title' => 'Business in GeoPolitics'],
        ['img' => 'assets/images/2024/01/icons8-supply-chain-management-64.png', 'title' => 'Global Supply Chain Management'],
        ['img' => 'assets/images/2024/01/icons8-money-management-64.png', 'title' => 'Strategic Financial Leadership'],
    ];
@endphp

<section id="rgu-mgmt-focus" class="rgu-panel rgu-panel--tint rgu-section">
    <div class="rgu-container">
        <div class="rgu-head-center rgu-reveal">
            <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Intense Focus On</span>
            <h2 class="rgu-title">BUSINESS BUILDING <span class="rgu-title-gradient">&amp; CAREER</span></h2>
            <p class="rgu-subtitle">Ten core strategic disciplines bridging global geopolitics, finance, analytics, and brand leadership.</p>
        </div>

        <div class="rgu-biz-grid">
            @foreach ($focusAreas as $area)
                <article class="rgu-biz-card rgu-reveal">
                    <img src="{{ storage_asset($area['img']) }}" alt="{{ $area['title'] }}" loading="lazy">
                    <h4>{{ $area['title'] }}</h4>
                </article>
            @endforeach
        </div>
    </div>
</section>
