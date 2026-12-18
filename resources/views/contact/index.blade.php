@extends('layouts.app')

@section('title', 'Contact | Raise Smart Intellect')

@push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-5.15.4/css/all.css') }}" />
    <link rel="stylesheet" href="{{ versioned_asset('css/home-modern.css') }}" media="all" />
    <link rel="stylesheet" href="{{ versioned_asset('css/pages-modern.css') }}" media="all" />
@endpush

@section('content')
<div class="rgu-home">
    {{-- 1. HUBSPOT-STYLE SPLIT BANNER --}}
    <section class="rgu-hs-hero">
        <div class="rgu-hs-hero__left">
            <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Contact Us</span>
            <h1>Get in touch</h1>
            <p>
                Want to get in touch? Questions about programmes, admissions or your application? We'd love to hear from you. Here's how you can reach us...
            </p>
        </div>
        <div class="rgu-hs-hero__right">
            <span class="rgu-hs-hero__blob"></span>
            <img src="{{ storage_asset('assets/images/2024/01/IMG_3963-scaled.jpg') }}" alt="Raise Smart Campus Support">
        </div>
    </section>

    {{-- 2. TWO OVERLAPPING WHITE CONTACT CARDS --}}
    <div class="rgu-container">
        <div class="rgu-hs-cards rgu-reveal">
            <div class="rgu-hs-card">
                <div class="rgu-hs-card__icon"><i class="fas fa-phone-alt"></i></div>
                <h3>Talk to Admissions</h3>
                <p>Interested in Raise Smart programmes? Just pick up the phone to chat with our admissions team.</p>
                <a class="rgu-hs-card__link" href="tel:+917669109660">+91 766 910 9660</a>
                <a class="rgu-hs-card__link" href="mailto:admissions@rsmartedu.in" style="font-size:14px;color:var(--rgu-secondary-deep);">admissions@rsmartedu.in</a>
            </div>

            <div class="rgu-hs-card">
                <div class="rgu-hs-card__icon"><i class="fas fa-comments"></i></div>
                <h3>Contact Campus Support</h3>
                <p>Sometimes you need a little help from our team. Send us a message or submit an enquiry anytime.</p>
                <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
                    <a href="#rgu-contact-form" class="rgu-btn rgu-btn--primary" style="padding:11px 22px;font-size:14px;">Send a Message</a>
                    <button type="button" class="rgu-btn rgu-btn--accent" style="padding:11px 22px;font-size:14px;" onclick="openEnquiry()">Enquire Now</button>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. CAMPUS DETAILS + MESSAGE FORM (ALL CONTENT PRESERVED) --}}
    <section id="rgu-contact-form" class="rgu-section" style="padding-top: 10px;">
        <div class="rgu-container">
            <div class="rgu-contact-grid">
                <div class="rgu-concierge-card rgu-reveal">
                    <div>
                        <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Campus &amp; Centre</span>
                        <h2>Visit Our Campus</h2>
                        <p>Reach out to our Coimbatore campus or Rathinam Admission Centre anytime.</p>

                        <div class="rgu-contact-item"><span class="rgu-contact-item__icon"><i class="fas fa-phone-alt"></i></span><div><strong>Phone</strong><a href="tel:+917669109660">+91 766 910 9660</a></div></div>
                        <div class="rgu-contact-item"><span class="rgu-contact-item__icon"><i class="fas fa-envelope"></i></span><div><strong>Email</strong><a href="mailto:admissions@rsmartedu.in">admissions@rsmartedu.in</a></div></div>
                        <div class="rgu-contact-item"><span class="rgu-contact-item__icon"><i class="fas fa-map-marker-alt"></i></span><div><strong>Campus</strong><span>Rathinam IT Park, Eachanari, Coimbatore – 641021</span></div></div>
                        <div class="rgu-contact-item"><span class="rgu-contact-item__icon"><i class="fas fa-building"></i></span><div><strong>Admission Centre</strong><span>Rathinam Techzone Campus, Pollachi Road, Eachanari, Coimbatore, Tamil Nadu 641021</span></div></div>
                        <div class="rgu-contact-item"><span class="rgu-contact-item__icon"><i class="fas fa-globe"></i></span><div><strong>Website</strong><a href="{{ route('home') }}">www.rsmartedu.in</a></div></div>
                    </div>
                </div>

                <div class="rgu-form-card rgu-reveal">
                    <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Send a Message</span>
                    <h3 style="margin: 0 0 18px; color: var(--rgu-ink);">Send Us a Message</h3>

                    <form id="wpforms-form-4178" class="contact wpforms-validate wpforms-form" method="post" action="{{ route('contact.store') }}">
                        @csrf
                        @if (session('contact.status'))
                            <div class="rs-form-status" role="status">{{ session('contact.status') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="rs-form-status rs-form-status--error" role="alert">@foreach ($errors->all() as $error){{ $error }}<br>@endforeach</div>
                        @endif
                        <div style="position:absolute; left:-9999px; width:1px; height:1px; overflow:hidden;" aria-hidden="true">
                            <input type="text" name="wpforms[fields][4]" tabindex="-1">
                        </div>
                        <div class="row2">
                            <label>First name <input required name="wpforms[fields][1][first]" value="{{ old('wpforms.fields.1.first') }}"></label>
                            <label>Last name <input required name="wpforms[fields][1][last]" value="{{ old('wpforms.fields.1.last') }}"></label>
                        </div>
                        <label>Mobile number <input required type="number" name="wpforms[fields][5]" value="{{ old('wpforms.fields.5') }}"></label>
                        <label>Email <input required type="email" name="wpforms[fields][2]" value="{{ old('wpforms.fields.2') }}"></label>
                        <label>Message <textarea rows="5" name="wpforms[fields][3]">{{ old('wpforms.fields.3') }}</textarea></label>
                        <input type="hidden" name="wpforms[id]" value="4178">
                        <input type="hidden" name="page_title" value="Contact Us">
                        <input type="hidden" name="page_url" value="{{ route('contact') }}">
                        <input type="hidden" name="page_id" value="4165">
                        <input type="hidden" name="wpforms[post_id]" value="4165">
                        <button class="rgu-btn rgu-btn--primary" type="submit" style="width:100%;">Send Message <i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="rgu-section" style="padding-top: 0;">
        <div class="rgu-container">
            <div class="rgu-map-frame rgu-reveal">
                <iframe loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        src="https://maps.google.com/maps?q=Rathinam+IT+%26+Technology+Park+Eachanari+Coimbatore&output=embed"
                        title="Map of Rathinam IT and Technology Park, Coimbatore"></iframe>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <script src="{{ versioned_asset('js/home-modern.js') }}"></script>
@endpush
