@extends('layouts.app')

@section('title', 'Contact Us – RAISE SMART')
@section('body-class', 'wp-singular page-template-default page page-id-4165 wp-theme-astra ast-desktop ast-page-builder-template ast-no-sidebar astra-4.9.0 ast-single-post ast-inherit-site-logo-transparent ast-theme-transparent-header ast-hfb-header elementor-default elementor-kit-7 elementor-page elementor-page-4165')
@section('post-id', '4165')

@push('styles')
    <link rel='stylesheet' id='wpforms-modern-full-css' href='{{ asset('vendor/wpforms/assets/css/frontend/modern/wpforms-full.min.css') }}' media='all' />
    <style id='wpforms-modern-full-inline-css'>
    :root {
    				--wpforms-field-border-radius: 3px;
    --wpforms-field-border-style: solid;
    --wpforms-field-border-size: 1px;
    --wpforms-field-background-color: #ffffff;
    --wpforms-field-border-color: rgba( 0, 0, 0, 0.25 );
    --wpforms-field-border-color-spare: rgba( 0, 0, 0, 0.25 );
    --wpforms-field-text-color: rgba( 0, 0, 0, 0.7 );
    --wpforms-field-menu-color: #ffffff;
    --wpforms-label-color: rgba( 0, 0, 0, 0.85 );
    --wpforms-label-sublabel-color: rgba( 0, 0, 0, 0.55 );
    --wpforms-label-error-color: #d63637;
    --wpforms-button-border-radius: 3px;
    --wpforms-button-border-style: none;
    --wpforms-button-border-size: 1px;
    --wpforms-button-background-color: #066aab;
    --wpforms-button-border-color: #066aab;
    --wpforms-button-text-color: #ffffff;
    --wpforms-page-break-color: #066aab;
    --wpforms-background-image: none;
    --wpforms-background-position: center center;
    --wpforms-background-repeat: no-repeat;
    --wpforms-background-size: cover;
    --wpforms-background-width: 100px;
    --wpforms-background-height: 100px;
    --wpforms-background-color: rgba( 0, 0, 0, 0 );
    --wpforms-background-url: none;
    --wpforms-container-padding: 0px;
    --wpforms-container-border-style: none;
    --wpforms-container-border-width: 1px;
    --wpforms-container-border-color: #000000;
    --wpforms-container-border-radius: 3px;
    --wpforms-field-size-input-height: 43px;
    --wpforms-field-size-input-spacing: 15px;
    --wpforms-field-size-font-size: 16px;
    --wpforms-field-size-line-height: 19px;
    --wpforms-field-size-padding-h: 14px;
    --wpforms-field-size-checkbox-size: 16px;
    --wpforms-field-size-sublabel-spacing: 5px;
    --wpforms-field-size-icon-size: 1;
    --wpforms-label-size-font-size: 16px;
    --wpforms-label-size-line-height: 19px;
    --wpforms-label-size-sublabel-font-size: 14px;
    --wpforms-label-size-sublabel-line-height: 17px;
    --wpforms-button-size-font-size: 17px;
    --wpforms-button-size-height: 41px;
    --wpforms-button-size-padding-h: 15px;
    --wpforms-button-size-margin-top: 10px;
    --wpforms-container-shadow-size-box-shadow: none;

    			}
    /*# sourceURL=wpforms-modern-full-inline-css */
    </style>
    <link rel='stylesheet' id='widget-google_maps-css' href='{{ asset('vendor/elementor/assets/css/widget-google_maps.min.css') }}' media='all' />
    <link rel='stylesheet' id='elementor-post-4165-css' href='{{ asset('css/elementor/post-4165.css') }}' media='all' />
    <link rel='stylesheet' id='elementor-gf-local-inter-css' href='{{ asset('fonts/google/css/inter.css') }}' media='all' />
@endpush

@section('content')
<div data-elementor-type="wp-page" data-elementor-id="4165" class="elementor elementor-4165">
    @include('contact.partials.contact-details')
    @include('contact.partials.map')
    @include('contact.partials.call-to-action')
</div>
@endsection

@push('scripts')
    <script src="{{ asset('vendor/wpforms/assets/lib/jquery.validate.min.js') }}" id="wpforms-validation-js"></script>
    <script src="{{ asset('vendor/wpforms/assets/lib/mailcheck.min.js') }}" id="wpforms-mailcheck-js"></script>
    <script src="{{ asset('vendor/wpforms/assets/lib/punycode.min.js') }}" id="wpforms-punycode-js"></script>
    <style>
      #dropdownLinks {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        background: #f9f9f9; /* Added for visibility */
      }

      #dropdownLinks.show {
        max-height: 500px; /* Increased to fit content */
        overflow-y: auto;
      }

      button.transparent-btn {
        background: transparent;
        border: 1px solid #ccc; /* Border helps user see the button */
        cursor: pointer;
        font-size: 16px;
        padding: 5px 10px;
      }
    </style>
    <script>
      function toggleDropdown() {
        const dropdown = document.getElementById('dropdownLinks');
        if (dropdown.classList.contains('show')) {
          dropdown.classList.remove('show');
        } else {
          dropdown.classList.add('show');
        }
      }
    </script>
@endpush
