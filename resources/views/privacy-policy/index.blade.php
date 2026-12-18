@extends('layouts.app')

@section('title', 'Privacy Policy | Raise Smart Intellect')

@push('styles')
    <link rel="stylesheet" href="{{ versioned_asset('css/home-modern.css') }}" media="all" />
    <link rel="stylesheet" href="{{ versioned_asset('css/pages-modern.css') }}" media="all" />
@endpush

@section('content')
<div class="rgu-home">
    <section class="rgu-panel rgu-panel--warm rgu-section">
        <div class="rgu-container" style="max-width: 860px;">
            <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Legal</span>
            <h1 class="rgu-title">Privacy <span class="rgu-title-gradient">Policy</span></h1>
            <p class="rgu-subtitle" style="margin-bottom: 24px;">
                This privacy policy explains how Raise Smart Intellect (also known as RAISE SMART), Coimbatore, collects, uses and protects the personal information you share with us through this website.
            </p>

            <div class="rgu-form-card" style="line-height: 1.75; color: var(--rgu-ink-soft);">
                <h3>1. Information we collect</h3>
                <p>We may collect details you give us, such as your name, email address, phone number and educational background. We also collect technical data such as IP address, browser type, device information and pages visited. Cookies may be used, and you can disable them in your browser settings.</p>

                <h3>2. How we use your information</h3>
                <ul>
                    <li>To provide our services and improve the website</li>
                    <li>To understand how the website is used through analytics</li>
                    <li>To send updates or promotional material, only where you have agreed</li>
                </ul>

                <h3>3. Sharing your information</h3>
                <p>We may share data with trusted service providers who run the website or support our services for us. We do not otherwise disclose personal information, except where required by law or needed to protect rights, property or safety.</p>

                <h3>4. Data security</h3>
                <p>We apply reasonable security measures, including industry-standard encryption. No online system is completely secure.</p>

                <h3>5. Your choices</h3>
                <p>You can update your account details, change your communication preferences, or opt out of promotional emails at any time.</p>

                <h3>6. Children’s privacy</h3>
                <p>Our services are not intended for anyone under 19, and we do not knowingly collect information from children.</p>

                <h3>7. Changes to this policy</h3>
                <p>We may update this policy from time to time. Changes will be posted on this page with a new effective date.</p>

                <h3>8. Contact us</h3>
                <ul>
                    <li>Phone: <a href="tel:+917669109660">+91 766 910 9660</a></li>
                    <li>Email: <a href="mailto:admissions@rsmartedu.in">admissions@rsmartedu.in</a></li>
                    <li>Address: Rathinam IT &amp; Technology Park, Eachanari, Coimbatore – 641021</li>
                </ul>
                <p>By using this website, you agree to this policy.</p>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <script src="{{ versioned_asset('js/home-modern.js') }}"></script>
@endpush
