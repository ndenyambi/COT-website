<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<meta http-equiv="X-UA-Compatible" content="IE=edge">

<?php

$route = Route::currentRouteName() ?? 'Not Found';

$desc =
    config('app.name') .
    ' 
    Train locally, qualify globally. We nurture, train, and bring up engineers 
    and experts that are skilled and ready for the global workspace.
';

if ($route === 'index') {
    $route = 'Home';
} elseif ($route === 'home') {
    $route = 'Dashboard';
}

$route = ucfirst($route);

?>

<title>COT | {{ $route }}</title>

<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="canonical" href="{{ url()->current() }}" />

<meta name="description" content="{{ $desc }}">
{{-- <meta name="keywords" content="{{ config('app.name') }}, Money Adds, Ads, Money, Investment"> --}}
<meta name="author" content="{{ config('app.name') }}">

<meta property="og:title" content="{{ config('app.name') }}" />
<meta property="og:site_name" content="{{ config('app.name') }}" />
<meta property="og:url" content="{{ config('app.url') }}" />
<meta property="og:type" content="website" />
<meta property="og:description" content="{{ $desc }}" />
<meta property="og:image" content="{{ config('app.url') }}/storage/img/cot.png" />
<meta property="og:image:width" content="1200" />
<meta property="og:image:height" content="630" />

{{-- Twitter meta tags --}}
<meta name=”twitter:card” content=”summary” />
<meta property="twitter:title" content="{{ config('app.name') }}" />
<meta property="twitter:description" content="{{ $desc }}" />
<meta property="twitter:url" content="{{ config('app.url') }}" />
<meta property="twitter:image" content="{{ config('app.url') }}/storage/img/cot.png" />
