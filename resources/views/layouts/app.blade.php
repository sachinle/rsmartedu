@extends('layouts.base')

@section('head')
    @stack('styles')
    <link rel="stylesheet" href="{{ versioned_asset('css/site-clean.css') }}">
@endsection

@section('body-attributes')
class="@yield('body-class')"
@endsection

@section('body')
<a class="skip" href="#main">Skip to content</a>

@include('partials.site-header')

<main id="main">
    @yield('content')
</main>

@include('partials.site-footer')
@include('partials.enquiry-widget')

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
@stack('scripts')
<script>
function openEnquiry(){ document.getElementById('enquiryModal').classList.add('open'); }
function closeEnquiry(){ document.getElementById('enquiryModal').classList.remove('open'); }
document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeEnquiry(); });
document.addEventListener('DOMContentLoaded', function(){
  var modal = document.getElementById('enquiryModal');
  if (modal) modal.addEventListener('click', function(e){ if (e.target === modal) closeEnquiry(); });
  document.querySelectorAll('[data-rs-enquiry-open]').forEach(function(btn){
    btn.addEventListener('click', openEnquiry);
  });
});
</script>
<script src="{{ versioned_asset('js/enquiry/enquiry.js') }}"></script>
@endsection
