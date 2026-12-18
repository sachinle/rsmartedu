@php
    $skills = [
        ['icon' => 'fa-lightbulb', 'title' => 'CRITICAL THINKING', 'items' => ['Analyzing and Decision Making Skills', 'Problem-solving and Debugging', 'Foreseeing Potential Issues']],
        ['icon' => 'fa-microchip', 'title' => 'TECH APTITUDE', 'items' => ['Adapting to New Technologies', 'Staying Updated with Latest Trends & Tools', 'Learning New Skills in Dynamic Tech Environments']],
        ['icon' => 'fa-code', 'title' => 'DEVELOPER-STACK', 'items' => ['Front-End Dev', 'Back-End Dev', 'Mobile App Dev', 'Databases', 'DevOps']],
        ['icon' => 'fa-chart-area', 'title' => 'DATA ENGINEERING', 'items' => ['Pre-processing', 'Database Analytics', 'Classification', 'DevOps Datasets', 'Evaluation']],
        ['icon' => 'fa-lock', 'title' => 'CYBERSECURITY', 'items' => ['IoT', 'Cloud Computing', 'Zero Trust Model', '5G Legal Frameworks', 'Blockchain']],
        ['icon' => 'fa-robot', 'title' => 'PROMPT ENGINEERING', 'items' => ['Assign Roles', 'Be Specific', 'Styling Output', 'Zero-Shot', 'Few-Shot']],
    ];
@endphp

<section class="rgu-panel rgu-panel--night rgu-spotlight rgu-section">
    <div class="rgu-container">
        <div class="rgu-head-center rgu-reveal">
            <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Competency Matrix</span>
            <h2 class="rgu-title">Core Engineering <span class="rgu-title-gradient">Skills</span></h2>
            <p class="rgu-subtitle">Six technical pillars mastered through hands-on labs, sprints, and production projects.</p>
        </div>

        <div class="rgu-tech-grid">
            @foreach ($skills as $skill)
                <div class="rgu-tech-card rgu-reveal">
                    <div class="rgu-tech-card__head">
                        <span class="rgu-tech-card__icon"><i class="fas {{ $skill['icon'] }}"></i></span>
                        <h3>{{ $skill['title'] }}</h3>
                    </div>
                    <div class="rgu-tech-tags">
                        @foreach ($skill['items'] as $item)
                            <span class="rgu-tech-tag">{{ $item }}</span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
