<section id="rgu-programmes" class="rgu-panel rgu-panel--tint rgu-section">
    <div class="rgu-container">
        <div class="rgu-head-center rgu-reveal">
            <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Explore. Learn. Transform. Lead</span>
            <h2 class="rgu-title">
                PLACEMENT-CENTRIC <span class="rgu-title-gradient">Experiential Learning Programs</span>
            </h2>
            <p class="rgu-subtitle" style="margin-bottom: 24px;">
                Choose from university-affiliated degree programmes engineered around live industry projects, global immersion, and career readiness.
            </p>

            <div class="rgu-tabs" role="tablist" aria-label="Programme level filter">
                <button type="button" class="rgu-tab-btn is-active" data-filter="all">All Programmes</button>
                <button type="button" class="rgu-tab-btn" data-filter="ug">Undergraduate (+2)</button>
                <button type="button" class="rgu-tab-btn" data-filter="pg">Postgraduate (UG)</button>
            </div>
        </div>

        <div class="rgu-prog-grid">
            <article class="rgu-prog-card rgu-reveal" data-tilt data-level="ug">
                <div class="rgu-prog-card__media">
                    <img src="{{ storage_asset('assets/images/admission/arts.png') }}" alt="Arts and Science">
                    <span class="rgu-prog-card__num">01</span>
                </div>
                <div class="rgu-prog-card__body">
                    <span class="rgu-prog-card__badge">Affiliated to Bharathiar University</span>
                    <h3 class="rgu-prog-card__title">R-Smart Intellect (Arts &amp; Science)</h3>
                    <div class="rgu-prog-card__meta">
                        <span class="rgu-chip"><i class="far fa-clock"></i> 36 Months</span>
                        <span class="rgu-chip">Full Time</span>
                        <span class="rgu-chip">Eligibility: +2</span>
                    </div>
                    <ul class="rgu-prog-card__list">
                        <li>Learn New-Age Specializations beyond the classroom.</li>
                        <li>Industry-aligned Skill Development from semester one.</li>
                        <li>Leadership Live: learn directly from CEOs, CXOs, CTOs.</li>
                    </ul>
                    <a href="{{ route('programmes.show', 'rsmart-intellect-arts-science') }}" class="rgu-btn rgu-btn--primary">
                        Know More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>

            <article class="rgu-prog-card rgu-reveal" data-tilt data-level="ug">
                <div class="rgu-prog-card__media">
                    <img src="{{ storage_asset('assets/images/admission/engg.png') }}" alt="Engineering">
                    <span class="rgu-prog-card__num">02</span>
                </div>
                <div class="rgu-prog-card__body">
                    <span class="rgu-prog-card__badge">Affiliated to Anna University</span>
                    <h3 class="rgu-prog-card__title">R-Smart Intellect (Engineering)</h3>
                    <div class="rgu-prog-card__meta">
                        <span class="rgu-chip"><i class="far fa-clock"></i> 48 Months</span>
                        <span class="rgu-chip">Full Time</span>
                        <span class="rgu-chip">Eligibility: +2</span>
                    </div>
                    <ul class="rgu-prog-card__list">
                        <li>Achieve Mastery with Skill-based Competency Goals.</li>
                        <li>Global Immersion &amp; structured industry internships.</li>
                        <li>Leadership Live: learn directly from CEOs, CXOs, CTOs.</li>
                    </ul>
                    <a href="{{ route('programmes.show', 'rsmart-intellect-engineering') }}" class="rgu-btn rgu-btn--primary">
                        Know More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>

            <article class="rgu-prog-card rgu-reveal" data-tilt data-level="pg">
                <div class="rgu-prog-card__media">
                    <img src="{{ storage_asset('assets/images/admission/IT-park.png') }}" alt="Management">
                    <span class="rgu-prog-card__num">03</span>
                </div>
                <div class="rgu-prog-card__body">
                    <span class="rgu-prog-card__badge">Anna Univ. / Bharathiar Univ.</span>
                    <h3 class="rgu-prog-card__title">R-Smart Intellect (Management)</h3>
                    <div class="rgu-prog-card__meta">
                        <span class="rgu-chip"><i class="far fa-clock"></i> 24 Months</span>
                        <span class="rgu-chip">Full / Part Time</span>
                        <span class="rgu-chip">Eligibility: UG</span>
                    </div>
                    <ul class="rgu-prog-card__list">
                        <li>Say goodbye to traditional classrooms and hello to expertise.</li>
                        <li>Global Immersion &amp; real-world corporate internships.</li>
                        <li>Work &amp; Learn with Industry Leaders from Day One.</li>
                    </ul>
                    <a href="{{ route('programmes.show', 'rsmart-intellect-management') }}" class="rgu-btn rgu-btn--primary">
                        Know More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>
