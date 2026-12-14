@extends('layouts.app')

@section('title', 'privacy policy – RAISE SMART')
@section('body-class', 'wp-singular page-template-default page page-id-2661 wp-theme-astra ast-desktop ast-page-builder-template ast-no-sidebar astra-4.9.0 ast-single-post ast-inherit-site-logo-transparent ast-theme-transparent-header ast-hfb-header elementor-default elementor-kit-7 elementor-page elementor-page-2661')
@section('post-id', '2661')

@push('styles')
    <link rel='stylesheet' id='elementor-post-2661-css' href='{{ asset('css/elementor/post-2661.css') }}' media='all' />
@endpush

@section('content')
<div data-elementor-type="wp-page" data-elementor-id="2661" class="elementor elementor-2661">
    @include('privacy-policy.partials.policy')
</div>
@endsection
