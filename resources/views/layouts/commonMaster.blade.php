<!DOCTYPE html>

<html lang="{{ session()->get('locale') ?? app()->getLocale() }}" class="{{ $configData['style'] }}-style {{ $navbarFixed ?? '' }} {{ $menuFixed ?? '' }} {{ $menuCollapsed ?? '' }} {{ $footerFixed ?? '' }} {{ $customizerHidden ?? '' }}" dir="{{ $configData['textDirection'] }}" data-theme="{{ (($configData['theme'] === 'theme-semi-dark') ? (($configData['layout'] !== 'horizontal') ? $configData['theme'] : 'theme-default') :  $configData['theme']) }}" data-assets-path="{{ asset('/assets') . '/' }}" data-base-url="{{url('/')}}" {!! session('token') ? 'data-api-url="'. config('setting.api_url_js') .'"' : '' !!} {!! session('token') ? 'data-api-key="'. config('setting.api_key') .'"' : '' !!} data-csrf-token="{{ csrf_token() }}" data-framework="laravel" data-template="{{ $configData['layout'] . '-menu-' . $configData['theme'] . '-' . $configData['style'] }}">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>@yield('title') |
    {{ config('variables.templateName') ? config('variables.templateName') : 'TemplateName' }} -
    {{ config('variables.templateSuffix') ? config('variables.templateSuffix') : 'TemplateSuffix' }}</title>
  <meta name="description" content="{{ config('variables.templateDescription') ? config('variables.templateDescription') : '' }}" />
  <meta name="keywords" content="{{ config('variables.templateKeyword') ? config('variables.templateKeyword') : '' }}">
  <meta name="author" content="Nur Alief Gagah Wicaksono" />
  <meta name="theme-color" content="#283144" />
  <!-- Mendeklarasikan ikon untuk iOS -->
  <meta name="apple-mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-status-bar-style" content="default" />
  <meta name="apple-mobile-web-app-title" content="{{ config('variables.templateName') }}" />
  <link rel="apple-touch-icon" href="{{ asset('assets/img/logo/128x128.png') }}" />
  <!-- Mendeklarasikan ikon untuk Windows -->
  <meta name="msapplication-TileImage" content="{{ asset('assets/img/logo/128x128.png') }}" />
  <meta name="msapplication-TileColor" content="#ffffff" />
  <meta name="current-url" content="{{ url()->current() }}"/>
  <meta name="base-url" content="{{ url('') }}"/>
  <meta name="csrf-token" content="{{ csrf_token() }}"/>
  <link rel="manifest" href="{{ asset('/manifest.json')}}">

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('/favicon.ico') }}" />

  <!-- Include Styles -->
  @include('layouts/sections/styles')

  <!-- Include Scripts for customizer, helper, analytics, config -->
  @include('layouts/sections/scriptsIncludes')
</head>

<body>
  <!-- Layout Content -->
  @yield('layoutContent')
  <!--/ Layout Content -->

  <!-- Include Scripts -->
  @include('layouts/sections/scripts')
</body>

<!-- Loading overlay -->
<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="Loading UIII" width="200">
  </div>
</div>

</html>
