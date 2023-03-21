@extends('layouts/layoutMaster')

@section('title', 'Account settings - Account')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/animate-css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/cleavejs/cleave.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/cleavejs/cleave-phone.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-script')
    <script>
        var accountUserImage = document.getElementById('uploadedAvatar');
        var fileInput = document.querySelector('.account-file-input'),
            resetFileInput = document.querySelector('.account-image-reset');

        if (accountUserImage) {
            fileInput.onchange = function() {
                if (fileInput.files[0]) {
                    var formData = new FormData();
                    var oFReader = new FileReader();
                    formData.append("avatar", fileInput.files[0]);
                    formData.append("_token", csrfToken);
                    oFReader.readAsDataURL(fileInput.files[0]);
                    $.ajax({
                        url: baseUrl + '/profile/change-avatar',
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        cache: false,
                        processData: false,
                        beforeSend: function beforeSend() {
                            $('#uploadedAvatar').attr('src', baseUrl + "/storage/loading.gif");
                        },
                        success: function success(data) {
                            accountUserImage.src = window.URL.createObjectURL(fileInput.files[0]);
                            toastr.success(data.message);
                        },
                        error: function error(err) {
                            $('#uploadedAvatar').attr('src', $("#uploadedAvatar").data('old'));
                            toastr.error(err.responseJSON.message);
                        }
                    });
                }
            };

            resetFileInput.onclick = function() {
                fileInput.value = '';
                var formData = new FormData();
                formData.append("_token", csrfToken);
                formData.append("delete", true);
                $.ajax({
                    url: baseUrl + '/profile/change-avatar',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function beforeSend() {
                        $('#uploadedAvatar').attr('src', baseUrl + "/storage/loading.gif");
                    },
                    success: function success(data) {
                        accountUserImage.src = baseUrl + '/storage/noavatar.png';
                        toastr.success(data.message);
                    },
                    error: function error(err) {
                        $('#uploadedAvatar').attr('src', $("#uploadedAvatar").data('old'));
                        toastr.error(err.responseJSON.message);
                    }
                });
            };
        }
    </script>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-pills flex-column flex-md-row mb-3">
                <li class="nav-item"><a class="nav-link active" href="javascript:void(0);"><i
                            class="bx bx-user me-1"></i>Account</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('profile.security') }}"><i
                            class="bx bx-lock-alt me-1"></i> Security</a></li>
            </ul>
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-start align-items-sm-center gap-4">
                        <img src="{{ session('user')->avatar ?? asset(Storage::url('noavatar.png')) }}" data-old="{{ session('user')->avatar ?? asset(Storage::url('noavatar.png')) }}"
                            alt="user-avatar" class="d-block rounded" height="100" width="100" id="uploadedAvatar" />
                        <div class="button-wrapper">
                            <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                                <span class="d-none d-sm-block">Upload new photo</span>
                                <i class="bx bx-upload d-block d-sm-none"></i>
                                <input type="file" id="upload" class="account-file-input" hidden accept="image/*" />
                            </label>
                            <button type="button" class="btn btn-label-secondary account-image-reset mb-4">
                                <i class="bx bx-reset d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Reset</span>
                            </button>
                            <p class="mb-0">Allowed JPG, GIF or PNG. Max size of 2048K</p>
                        </div>
                    </div>
                </div>
                <hr class="my-0">
                <div class="card-body">
                    <form id="formAccountSettings" method="POST">
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label for="name" class="form-label">Full Name</label>
                                <input class="form-control" type="text" id="name" name="name"
                                    value="{{ session('user')->name }}" autofocus />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="email" class="form-label">E-mail</label>
                                <input class="form-control" disabled type="email" id="email" name="email" value="{{ session('user')->email }}" placeholder="john.doe@uiii.ac.id" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="email_personal">Email Personal</label>
                                <div class="input-group input-group-merge">
                                    <input type="text" id="email_personal" name="email_personal" class="form-control" placeholder="john.doe@example.com" value="{{ session('user')->email_personal }}" />
                                </div>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="phone_number">Phone Number</label>
                                <div class="input-group input-group-merge">
                                    <input type="text" id="phone_number" name="phone_number" class="form-control" placeholder="628xxxxxxxxxx" value="{{ session('user')->phone_number }}" />
                                </div>
                            </div>
                            <div class="mb-3 col-md-12">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control" id="address" name="address" placeholder="Address">{{ session('user')->address }}</textarea>
                            </div>

                        </div>
                        <div class="mt-2">
                            <button type="submit" disabled class="btn btn-primary me-2">Save</button>
                        </div>
                    </form>
                </div>
                <!-- /Account -->
            </div>
        </div>
    </div>
@endsection
