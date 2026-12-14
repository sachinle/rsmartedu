{{--
    Pages of the main site, rebuilt from the original Elementor + Astra markup.

    Each page sets 'title', 'body-class' (the original <body> classes) and
    'post-id' (the original Elementor page id, used by its stylesheet), pushes its
    own stylesheets to "styles" and its own widget scripts to "scripts", and puts
    its Elementor sections in 'content'.
--}}
@extends('layouts.base')

@section('head')
    @include('partials.site-assets')
    @stack('styles')
    <link rel="stylesheet" href="{{ versioned_asset('css/enquiry/enquiry.css') }}">
@endsection

@section('body-attributes')
itemtype="https://schema.org/WebPage" itemscope="itemscope" class="@yield('body-class')"
@endsection

@section('body')
<a class="skip-link screen-reader-text" href="#content" title="Skip to content">Skip to content</a>

<div class="hfeed site" id="page">
    @include('partials.site-header')

    @include('partials.content-open')
    @yield('content')
    @include('partials.content-close')

    @include('partials.site-footer')
</div><!-- #page -->

@include('partials.scroll-top')
@include('partials.enquiry-widget')
@include('partials.site-scripts')
@stack('scripts')
<script src="{{ versioned_asset('js/enquiry/enquiry.js') }}"></script>
@endsection
