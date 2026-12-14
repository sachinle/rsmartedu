<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RAISE SMART')</title>
@hasSection('description')
    <meta name="description" content="@yield('description')">
@endif
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ storage_asset('assets/images/2024/01/cropped-Rsmart-Logo-ORG-01-32x32.png') }}" sizes="32x32">
    <link rel="icon" href="{{ storage_asset('assets/images/2024/01/cropped-Rsmart-Logo-ORG-01-192x192.png') }}" sizes="192x192">
    <link rel="apple-touch-icon" href="{{ storage_asset('assets/images/2024/01/cropped-Rsmart-Logo-ORG-01-180x180.png') }}">
@yield('head')
</head>
<body @yield('body-attributes')>
@yield('body')
</body>
</html>
