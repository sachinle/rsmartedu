@extends('layouts.app')

@section('title', 'RSmart Intellect Management – RAISE SMART')
@section('body-class', 'wp-singular page-template-default page page-id-1724 wp-theme-astra ast-desktop ast-page-builder-template ast-no-sidebar astra-4.9.0 ast-single-post ast-inherit-site-logo-transparent ast-theme-transparent-header ast-hfb-header elementor-default elementor-kit-7 elementor-page elementor-page-1724')
@section('post-id', '1724')

@push('styles')
    <link rel='stylesheet' id='rs-programme-css' href='{{ versioned_asset('css/programmes/programme.css') }}' media='all' />
    <link rel='stylesheet' id='eael-1724-css' href='{{ asset('css/essential-addons/eael-1724.css') }}' media='all' />
    <link rel='stylesheet' id='widget-video-css' href='{{ asset('vendor/elementor/assets/css/widget-video.min.css') }}' media='all' />
@endpush

@section('content')
<div data-elementor-type="wp-page" data-elementor-id="1724" class="elementor elementor-1724">
    @include('programmes.management.partials.hero')
    @include('programmes.management.partials.introduction')
    @include('programmes.management.partials.programme-overview')
    @include('programmes.management.partials.programme-overview-mobile')
    @include('programmes.management.partials.business-focus')
    @include('programmes.management.partials.learning-beyond-classroom')
    @include('programmes.management.partials.instagram-feed')
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/essential-addons/eael-1724.js') }}" id="eael-1724-js"></script>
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
