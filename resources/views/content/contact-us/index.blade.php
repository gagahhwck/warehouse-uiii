@extends('layouts/layoutMaster')
@section('title', 'Contact Us')

@section('vendor-style')
@endsection

@section('page-script')
    <script>
        ajax_submit('#form-contact', function (response) {

        });
    </script>
@endsection

@section('content')
    <!-- Default box -->
<div class="card">
    <div class="card-body row">
        <div class="col-5 text-center d-flex align-items-center justify-content-center">
            <div class="">
                <img src="{{ asset('logo/logo-uiii.png') }}" class="img-fluid mb-2" style="max-width: 300px">
                <p class="lead mb-5">Jl. Raya Bogor, Cisalak  <br> Kec. Sukmajaya, Kota Depok, Jawa Barat 16416
                </p>
            </div>
        </div>
            <div class="col-7">
                <form id="form-contact" action="{{ route('send.email') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="name">{{ __('contact.name') }}</label>
                        <input type="text" id="name" name="name" value="{{ session('user')->name }}" class="form-control" readonly/>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label for="email">{{ __('contact.E-Mail') }}</label>
                        <input type="email" id="email" name="email" value="{{ session('user')->email }}" class="form-control" readonly/>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label for="subject">{{ __('contact.Subject') }}</label>
                        <input type="text" id="subject" name="subject" class="form-control" />
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label for="message">{{ __('contact.Message') }}</label>
                        <textarea id="message" name="message" class="form-control" rows="4"></textarea>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-primary" type="submit">{{ __('contact.btn Message') }}</button>
                    </div>
                </form>
            </div>
    </div>
</div>
@endsection
