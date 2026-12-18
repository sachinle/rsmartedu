@php
    $engSems = [
        'sem1' => [
            ['title' => 'Academic Mandates', 'cls' => '', 'items' => ['Google Colab for Cloud Coding', 'Pointers & Memory Management', 'Professional Networking on LinkedIn', 'HackerRank: C Intermediate', 'Excel and Analytics', 'Mastering Java Fundamentals', 'Git and Version Controlling', 'Soft Skills – I', 'Java Full Stack']],
            ['title' => 'Skill Expansion', 'cls' => 'rgu-dash-card--sky', 'items' => ['Technical Blogging', 'CCNA: Module 1', 'Python Programming', 'IoT Specialization']],
            ['title' => 'Domain Excellence (CSE)', 'cls' => 'rgu-dash-card--lime', 'items' => ['Business Intelligence – Visualization', 'IBM Full Stack Software / Web Developer Professional', 'Meta Front-End Developer Professional']],
            ['title' => 'Cross Campus Challenges', 'cls' => '', 'items' => ['Competitive Hackathon (HackerEarth)', 'Coding Competitions & Open Source', 'Poster / Project / Idea / Conference']],
        ],
        'sem2' => [
            ['title' => 'Academic Mandates', 'cls' => '', 'items' => ['Excel and Analytics', 'Data Manipulation: NumPy, Pandas, Scikit-learn', 'Java Fundamentals (Scaler)', 'Git & Version Controlling', 'Java Full Stack']],
            ['title' => 'Skill Expansion', 'cls' => 'rgu-dash-card--sky', 'items' => ['Technical Blogging', 'CCNA: Module 1']],
            ['title' => 'Domain Excellence', 'cls' => 'rgu-dash-card--lime', 'items' => ['IBM Data Science Professional Certificate (Coursera)']],
            ['title' => 'Cross Campus Challenges', 'cls' => '', 'items' => ['Competitive Hackathon (HackerEarth)', 'IIT/NIT Poster & Project Presentations', 'Conferences']],
        ],
        'sem3' => [
            ['title' => 'Academic Mandates', 'cls' => '', 'items' => ['HackerRank: SQL Certification', 'HackerEarth: Data Structures (Until Tree)', 'HTML, CSS, Bootstrap (Udemy)', 'Java Full Stack']],
            ['title' => 'Skill Expansion', 'cls' => 'rgu-dash-card--sky', 'items' => ['Power BI / Tableau', 'Basic JavaScript & NoSQL', 'Bits & Bytes of Computer Networking', 'AI/ML Mobile Apps (Flutter / Android Studio)']],
            ['title' => 'Domain Excellence', 'cls' => 'rgu-dash-card--lime', 'items' => ['IBM Data Science Professional Certificate', 'TensorFlow', 'R Language']],
            ['title' => 'Cross Campus Challenges', 'cls' => '', 'items' => ['Competitive Hackathon (HackerEarth)']],
        ],
        'sem4' => [
            ['title' => 'Academic Mandates', 'cls' => '', 'items' => ['Prompt Engineering (Coursera)', 'Algorithms Specialization', 'HackerEarth: Algorithms', 'Java Full Stack']],
            ['title' => 'Skill Expansion', 'cls' => 'rgu-dash-card--sky', 'items' => ['Advanced JS (Vue / React / Angular)', 'CCNA: Module 2', 'Agile Methodology & DevOps']],
            ['title' => 'Domain Excellence', 'cls' => 'rgu-dash-card--lime', 'items' => ['Natural Language Processing on Google Cloud', "Google's Data Analytics / IBM AI Developer"]],
            ['title' => 'Cross Campus Challenges', 'cls' => '', 'items' => ['Competitive Hackathon (HackerEarth)', 'IIT/NIT Presentations & Conferences']],
        ],
        'sem5' => [
            ['title' => 'Academic Mandates', 'cls' => '', 'items' => ['Meta Back-End Developer Professional (Coursera)', 'Reinforcement Learning & Multi-Agent Systems', 'Java Full Stack']],
            ['title' => 'Skill Expansion', 'cls' => 'rgu-dash-card--sky', 'items' => ['CCNA: Module 3', 'Google Cybersecurity Professional', 'Spring Boot (Scaler)']],
            ['title' => 'Domain Excellence', 'cls' => 'rgu-dash-card--lime', 'items' => ['NLP on Google Cloud', "Google's Data Analytics / IBM AI Developer"]],
            ['title' => 'Cross Campus Challenges', 'cls' => '', 'items' => ['Competitive Hackathon (HackerEarth)']],
        ],
        'sem6' => [
            ['title' => 'Placement & Training', 'cls' => 'rgu-dash-card--lime', 'items' => ['Mock Technical Interviews', 'System Design & DSA Bootcamps', 'Company-Specific Hiring Sprints']],
            ['title' => 'Domain Capstone', 'cls' => 'rgu-dash-card--sky', 'items' => ['Industry Pilot Project Delivery', 'Cloud Deployment & Portfolio']],
        ],
        'sem78' => [
            ['title' => 'Final Year Launch', 'cls' => 'rgu-dash-card--lime', 'items' => ['Full-Time Industry Internship', 'AWS Cloud Essentials', 'YES Programme: Entrepreneurship', 'Placement & Career Readiness Programme', 'Capstone Engineering Thesis']],
        ],
    ];
@endphp

<section class="rgu-panel rgu-panel--sky rgu-section">
    <div class="rgu-container">
        <div class="rgu-head-center rgu-reveal">
            <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> 8-Semester Engineering Roadmap</span>
            <h2 class="rgu-title">Learning Beyond <span class="rgu-title-gradient">Classroom</span></h2>
            <p class="rgu-subtitle" style="margin-bottom: 24px;">
                Select any semester to inspect the academic mandates, industry certifications, and hackathons.
            </p>

            <div class="rgu-tabs" role="tablist" aria-label="Engineering Semesters" style="flex-wrap: wrap; justify-content: center;">
                <button type="button" class="rgu-tab-btn is-active" data-dash-tab="sem1">Semester 1</button>
                <button type="button" class="rgu-tab-btn" data-dash-tab="sem2">Semester 2</button>
                <button type="button" class="rgu-tab-btn" data-dash-tab="sem3">Semester 3</button>
                <button type="button" class="rgu-tab-btn" data-dash-tab="sem4">Semester 4</button>
                <button type="button" class="rgu-tab-btn" data-dash-tab="sem5">Semester 5</button>
                <button type="button" class="rgu-tab-btn" data-dash-tab="sem6">Semester 6</button>
                <button type="button" class="rgu-tab-btn" data-dash-tab="sem78">Semester 7 &amp; 8</button>
            </div>
        </div>

        @foreach ($engSems as $key => $cards)
            <div class="rgu-dash-panel {{ $key === 'sem1' ? 'is-active' : '' }}" data-dash-panel="{{ $key }}">
                @foreach ($cards as $card)
                    <div class="rgu-dash-card {{ $card['cls'] }}">
                        <h4>{{ $card['title'] }}</h4>
                        <div class="rgu-sem-tags">
                            @foreach ($card['items'] as $item)
                                <span class="rgu-sem-tag">{{ $item }}</span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach

        <div class="rgu-bento-3 rgu-reveal" style="margin-top: 28px;">
            <article class="rgu-highlight-card">
                <span class="rgu-prog-card__badge">Track 01</span>
                <h3>Computer Science</h3>
                <p>Business intelligence &amp; visualisation, IBM Full Stack Software or Web Developer Professional, advanced JS &amp; frameworks, NoSQL, Meta Front-End Developer Professional.</p>
            </article>
            <article class="rgu-highlight-card">
                <span class="rgu-prog-card__badge">Track 02</span>
                <h3>Cybersecurity</h3>
                <p>Ethical hacking essentials, attacks &amp; defence specialisation, penetration testing, blockchain, Google Cybersecurity or IBM Cybersecurity Analyst Professional.</p>
            </article>
            <article class="rgu-highlight-card">
                <span class="rgu-prog-card__badge">Track 03</span>
                <h3>Data &amp; AI</h3>
                <p>Google Data Analytics or IBM AI Developer Professional, R programming, TensorFlow, and NLP on Google Cloud.</p>
            </article>
        </div>
    </div>
</section>
