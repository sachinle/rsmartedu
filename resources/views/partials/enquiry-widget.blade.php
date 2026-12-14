{{--
    "Enquire Now!" side button and pop-up form. Takes the place of the hosted
    enquiry widget the WordPress site used. Text: resources/data/site.php.
--}}
@php($enquiry = app(\App\Support\ContentRepository::class)->get('site')['enquiry'])

<button type="button" class="rs-enquiry-button" data-enquiry-open aria-haspopup="dialog" aria-controls="rs-enquiry">{{ $enquiry['button'] }}</button>

<div class="rs-enquiry" id="rs-enquiry" role="dialog" aria-modal="true" aria-labelledby="rs-enquiry-title" @unless (session('enquiry.status') || $errors->enquiry->any()) hidden @endunless>
    <div class="rs-enquiry__backdrop" data-enquiry-close></div>
    <div class="rs-enquiry__panel">
        <button type="button" class="rs-enquiry__close" data-enquiry-close aria-label="Close">&times;</button>
        <h2 class="rs-enquiry__title" id="rs-enquiry-title" style="color: {{ $enquiry['title_color'] }}">{{ $enquiry['title'] }}</h2>
        @include('partials.enquiry-form', ['idPrefix' => 'enquiry'])
    </div>
</div>
