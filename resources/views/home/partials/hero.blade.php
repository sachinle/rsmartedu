<section class="rgu-hero rgu-spotlight">
    <div class="rgu-aurora rgu-aurora--1"></div>
    <div class="rgu-aurora rgu-aurora--2"></div>

    <div class="rgu-hero__content">
        <span class="rgu-eyebrow rgu-eyebrow--dark">
            <span class="rgu-eyebrow-dot"></span>
            RAISING YOU SMARTER FOR THE NEW GEN ERA
        </span>
        <h1 class="rgu-hero__heading">
            Experience the New Era of
            <span class="rgu-kinetic-wrap">
                <span id="rgu-kinetic-word" class="rgu-kinetic-word">EXPERIENTIAL LEARNING</span>
            </span>
        </h1>
        <p class="rgu-hero__lead">
            Raise Smart Intellect is a competency-based, industry-immersion technology institution inside Rathinam IT &amp; Technology Park, Coimbatore — affiliated to Anna &amp; Bharathiar Universities.
        </p>
        <div class="rgu-hero__actions">
            <a href="#rgu-programmes" class="rgu-btn rgu-btn--accent">
                Explore Programmes <i class="fas fa-arrow-right"></i>
            </a>
            <a href="{{ route('campus') }}" class="rgu-btn rgu-btn--glass">
                Explore the Campus
            </a>
        </div>

        <div class="rgu-hero-chips">
            <div class="rgu-float-card">
                <div class="rgu-float-card__val" data-count="60" data-suffix="+">60+</div>
                <div class="rgu-float-card__label">IT Companies Within Campus (SEZ)</div>
            </div>
            <div class="rgu-float-card">
                <div class="rgu-float-card__val" data-count="4000" data-suffix="+">4,000+</div>
                <div class="rgu-float-card__label">IT Professionals in Community</div>
            </div>
            <div class="rgu-float-card">
                <div class="rgu-float-card__val" data-count="75" data-suffix="+">75+</div>
                <div class="rgu-float-card__label">Startups Incubated (AIC RAISE)</div>
            </div>
            <div class="rgu-float-card">
                <div class="rgu-float-card__val" data-count="100" data-suffix="+">100+</div>
                <div class="rgu-float-card__label">Recruiters in Networking Circle</div>
            </div>
        </div>
    </div>

    <div class="rgu-hero-showcase">
        <div class="rgu-hero-video-card">
            <video class="rgu-hero-video-card__player" autoplay muted loop playsinline>
                <source src="{{ storage_asset('assets/videos/Rsmart-vd-.mp4') }}" type="video/mp4">
            </video>
        </div>
    </div>
</section>

<div class="rgu-ticker">
    <div class="rgu-ticker__track">
        @for ($i = 0; $i < 2; $i++)
            <span class="rgu-ticker__item"><span class="rgu-ticker__dot"></span> Admissions Open for 2026–27</span>
            <span class="rgu-ticker__item"><span class="rgu-ticker__dot"></span> Highest Package: ₹58 LPA (Batch 2024)</span>
            <span class="rgu-ticker__item"><span class="rgu-ticker__dot"></span> Autodesk ₹41 LPA · ServiceNow ₹35 LPA</span>
            <span class="rgu-ticker__item"><span class="rgu-ticker__dot"></span> 60+ IT Companies &amp; 4,000+ Professionals in Campus SEZ</span>
            <span class="rgu-ticker__item"><span class="rgu-ticker__dot"></span> Affiliated to Anna &amp; Bharathiar Universities</span>
        @endfor
    </div>
</div>
