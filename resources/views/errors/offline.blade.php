@php
$configData = appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Offline')

@section('page-style')
<!-- Page -->
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-misc.css')}}">
@endsection

@section('content')
<!--Offline -->
<div class="container-xxl container-p-y">
  <div class="misc-wrapper">
    <h1 class="mb-2 mx-2">Offline!</h1>
    <p class="mb-4 mx-2">
      Sorry for the inconvenience but please check your internet connection
    </p>
    <a href="{{url('/')}}" class="btn btn-primary">Back to home</a>
    <div class="mt-4">
      <img src="{{ asset('assets/img/illustrations/boy-working-'.$configData['style'].'.png')}}" alt="girl-doing-yoga-light" width="500" class="img-fluid" data-app-light-img="illustrations/boy-working-light.png" data-app-dark-img="illustrations/boy-working-dark.png">
    </div>
  </div>
</div>
<!-- /Offline -->
@endsection
