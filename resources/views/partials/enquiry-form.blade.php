{{--
    Enquiry form fields, posted to EnquiryController. Used by the "Enquire Now!"
    pop-up and the Admission 2026-27 page. $idPrefix keeps field ids unique;
    $variant 'dark' switches to light text for dark backgrounds.
--}}
@php($enquiry = app(\App\Support\ContentRepository::class)->get('site')['enquiry'])

@if (session('enquiry.status'))
    <p class="rs-enquiry__success{{ ($variant ?? null) === 'dark' ? ' rs-enquiry__success--dark' : '' }}" role="status">{{ session('enquiry.status') }}</p>
@else
    <form method="POST" action="{{ route('enquiries.store') }}" class="rs-enquiry__form{{ ($variant ?? null) === 'dark' ? ' rs-enquiry__form--dark' : '' }}" novalidate>
        @csrf
        <input type="hidden" name="page_url" value="{{ url()->current() }}">

        <label for="{{ $idPrefix }}-name">Full Name <span aria-hidden="true">*</span></label>
        <input type="text" id="{{ $idPrefix }}-name" name="name" value="{{ old('name') }}" required autocomplete="name">
        @error('name', 'enquiry') <span class="rs-enquiry__error">{{ $message }}</span> @enderror

        <label for="{{ $idPrefix }}-email">Email <span aria-hidden="true">*</span></label>
        <input type="email" id="{{ $idPrefix }}-email" name="email" value="{{ old('email') }}" required autocomplete="email">
        @error('email', 'enquiry') <span class="rs-enquiry__error">{{ $message }}</span> @enderror

        <label for="{{ $idPrefix }}-phone">Mobile Number <span aria-hidden="true">*</span></label>
        <input type="tel" id="{{ $idPrefix }}-phone" name="phone" value="{{ old('phone') }}" required autocomplete="tel" inputmode="tel">
        @error('phone', 'enquiry') <span class="rs-enquiry__error">{{ $message }}</span> @enderror

        <label for="{{ $idPrefix }}-programme">Programme <span aria-hidden="true">*</span></label>
        <select id="{{ $idPrefix }}-programme" name="programme" required>
            <option value="">Select Programme</option>
            @foreach ($enquiry['programmes'] as $programme)
                <option value="{{ $programme }}" @selected(old('programme') === $programme)>{{ $programme }}</option>
            @endforeach
        </select>
        @error('programme', 'enquiry') <span class="rs-enquiry__error">{{ $message }}</span> @enderror

        <label for="{{ $idPrefix }}-city">City</label>
        <input type="text" id="{{ $idPrefix }}-city" name="city" value="{{ old('city') }}" autocomplete="address-level2">

        <button type="submit" class="rs-enquiry__submit">Submit</button>
    </form>
@endif
