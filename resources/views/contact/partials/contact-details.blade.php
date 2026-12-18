<section class="rgu-section">
    <div class="rgu-container">
        <div class="rgu-contact-grid">
            <div class="rgu-concierge-card rgu-reveal">
                <div>
                    <span class="rgu-eyebrow rgu-eyebrow--dark"><span class="rgu-eyebrow-dot"></span> Campus Concierge</span>
                    <h2>Contact Us</h2>
                    <p>We’re here to help! If you have any questions, suggestions, or need assistance, feel free to reach out to us.</p>

                    <div class="rgu-contact-item">
                        <span class="rgu-contact-item__icon"><i class="fas fa-envelope"></i></span>
                        <div>
                            <strong>Mail Id</strong>
                            <a href="mailto:admissions@rsmartedu.in">admissions@rsmartedu.in</a>
                        </div>
                    </div>

                    <div class="rgu-contact-item">
                        <span class="rgu-contact-item__icon"><i class="fas fa-phone-alt"></i></span>
                        <div>
                            <strong>Phone No</strong>
                            <a href="tel:+917669109660">+91 766 910 9660</a>
                        </div>
                    </div>

                    <div class="rgu-contact-item">
                        <span class="rgu-contact-item__icon"><i class="fas fa-map-marker-alt"></i></span>
                        <div>
                            <strong>Campus</strong>
                            <span>Rathinam IT Park, Eachanari, Coimbatore – 641021</span>
                        </div>
                    </div>

                    <div class="rgu-contact-item">
                        <span class="rgu-contact-item__icon"><i class="fas fa-building"></i></span>
                        <div>
                            <strong>Admission Centre</strong>
                            <span>Rathinam Techzone Campus, Pollachi Road, Eachanari, Coimbatore, Tamil Nadu 641021</span>
                        </div>
                    </div>

                    <div class="rgu-contact-item">
                        <span class="rgu-contact-item__icon"><i class="fas fa-globe"></i></span>
                        <div>
                            <strong>Website</strong>
                            <a href="{{ route('home') }}">www.rsmartedu.in</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rgu-form-card rgu-reveal">
                <span class="rgu-eyebrow"><span class="rgu-eyebrow-dot"></span> Send a Message</span>
                <h3 style="margin: 0 0 18px; color: var(--rgu-ink);">Get in Touch</h3>

                <form id="wpforms-form-4178" class="wpforms-validate wpforms-form" data-formid="4178" method="post" enctype="multipart/form-data" action="{{ route('contact.store') }}">
                    @csrf
                    @if (session('contact.status'))
                        <div class="rs-form-status" role="status">{{ session('contact.status') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="rs-form-status rs-form-status--error" role="alert">@foreach ($errors->all() as $error){{ $error }}<br>@endforeach</div>
                    @endif

                    <div style="position:absolute; left:-9999px; width:1px; height:1px; overflow:hidden;" aria-hidden="true">
                        <label for="wpforms-4178-field_4">No Email Mobile</label>
                        <input type="text" id="wpforms-4178-field_4" name="wpforms[fields][4]" tabindex="-1">
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label for="wpforms-4178-field_1">First Name *</label>
                            <input type="text" id="wpforms-4178-field_1" name="wpforms[fields][1][first]" value="{{ old('wpforms.fields.1.first') }}" required>
                        </div>
                        <div>
                            <label for="wpforms-4178-field_1-last">Last Name *</label>
                            <input type="text" id="wpforms-4178-field_1-last" name="wpforms[fields][1][last]" value="{{ old('wpforms.fields.1.last') }}" required>
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label for="wpforms-4178-field_5">Mobile No *</label>
                            <input type="number" id="wpforms-4178-field_5" name="wpforms[fields][5]" value="{{ old('wpforms.fields.5') }}" step="any" required>
                        </div>
                        <div>
                            <label for="wpforms-4178-field_2">Email *</label>
                            <input type="email" id="wpforms-4178-field_2" name="wpforms[fields][2]" value="{{ old('wpforms.fields.2') }}" required>
                        </div>
                    </div>

                    <div style="margin-bottom: 18px;">
                        <label for="wpforms-4178-field_3">Message</label>
                        <textarea id="wpforms-4178-field_3" name="wpforms[fields][3]" rows="4">{{ old('wpforms.fields.3') }}</textarea>
                    </div>

                    <input type="hidden" name="wpforms[id]" value="4178">
                    <input type="hidden" name="page_title" value="Contact Us">
                    <input type="hidden" name="page_url" value="{{ route('contact') }}">
                    <input type="hidden" name="url_referer" value="">
                    <input type="hidden" name="page_id" value="4165">
                    <input type="hidden" name="wpforms[post_id]" value="4165">

                    <button type="submit" name="wpforms[submit]" id="wpforms-submit-4178" class="rgu-btn rgu-btn--primary" style="width:100%;">
                        Submit Message <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
