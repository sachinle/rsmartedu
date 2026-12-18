<div class="topbar">
  <div class="wrap topbar__inner">
    <div class="topbar__links">
      <a href="https://www.rathinamglobal.edu.in/blog" target="_blank" rel="noopener">Blog</a>
      <a href="https://www.rathinamglobal.edu.in/contact-us" target="_blank" rel="noopener">Contact</a>
      <a href="https://www.rathinamglobal.edu.in/storage/assets/rgu-brochure-2027-28.pdf" target="_blank" rel="noopener"><i class="fas fa-download"></i> Brochure</a>
      <a href="tel:+918448448909" class="topbar__phone"><i class="fas fa-phone-alt"></i> +91 844 844 8909</a>
      <a href="https://www.rathinamglobal.edu.in/" target="_blank" rel="noopener" class="topbar__search" aria-label="Search Rathinam Global University"><i class="fas fa-search"></i></a>
    </div>
    <div class="topbar__actions">
      <button type="button" class="topbar__pill" onclick="openEnquiry()">Enquire Now</button>
      <a href="https://www.rathinamglobal.edu.in/rgusat?utm_source=website&utm_medium=rgusat&utm_campaign=online" target="_blank" rel="noopener" class="topbar__pill">Register - RGUSAT</a>
      <a href="https://rgpuedu.in/" target="_blank" rel="noopener" class="topbar__pill">Bangalore Off Campus ↗</a>
      <a href="https://www.rathinamglobal.edu.in/admission?utm_source=website&utm_medium=rgi&utm_campaign=online" target="_blank" rel="noopener" class="topbar__pill topbar__pill--solid">Apply Now →</a>
    </div>
  </div>
</div>

<header class="site">
  <div class="wrap">
    <button type="button" class="nav-toggle" id="rsmartNavToggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="rsmartMainNav">
      <i class="fas fa-bars" aria-hidden="true"></i>
    </button>
    <a href="{{ route('home') }}" class="brand">
      <img src="{{ storage_asset('assets/images/admission/logo.png') }}" alt="Raise Smart Intellect Logo">
    </a>
    <nav id="rsmartMainNav" aria-label="Main">
      <ul>
        @include('partials.site-menu')
      </ul>
    </nav>
  </div>
</header>

<script>
  (function () {
    var btn = document.getElementById('rsmartNavToggle');
    var nav = document.getElementById('rsmartMainNav');
    if (!btn || !nav) return;
    btn.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      var icon = btn.querySelector('i');
      if (icon) {
        icon.className = open ? 'fas fa-times' : 'fas fa-bars';
      }
    });
    nav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        nav.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
        var icon = btn.querySelector('i');
        if (icon) icon.className = 'fas fa-bars';
      });
    });
  })();
</script>
