@extends('layouts/layoutMaster')

@section('title', 'Banner Management')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')
    <style>
        .pdf-body {
            background-image: url('/assets/img/loading.gif');
            background-repeat: no-repeat;
            background-position: center;
        }
    </style>
@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
            $("#banner-create").click(function() {
                $("#id").val('');
                $("#link").val('');
                $("#active").val('');
                $("#image").val('');
                $('.img-preview').attr('src', '');
                $("#title-modal").html('{{ lang("Tambah banner") }}');
                $("#ket-modal").html('{{ lang("Penambahan data banner") }}');
                $('#button').addClass('btn btn-primary');
                $('#button').html('{{ lang("Save") }}')
            });

            $('.edit').click(function() {
                $("#title-modal").html('{{ lang("Ubah Banner") }}');
                $("#ket-modal").html('{{ lang("Pengubahan data banner") }}');
                $("#id").val($(this).data('id'));
                $("#link").val($(this).data('link'));
                $('.img-preview').attr('src', $(this).data('image'));
                $('')
                $("#active").val($(this).data('status'));
                $('#button').addClass('btn btn-warning');
                $('#button').html('{{ lang("Update") }}');

            });

            ajax_submit('#banner', (response) => location.reload());

            ajax_remove(".remove", (response) => location.reload());
        });

        function previewImage() {
            const image = document.querySelector('#image');
            const imgPreview = document.querySelector('.img-preview');


            imgPreview.style.display = 'block';

            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    {{ lang('Banner Management') }}
                </h5>
            </div>
            <div class="">
                <form>
                    <div class="input-group">
                        <div class="input-group-append">
                            @permission('banner-create')
                                <button type="button" class="btn btn-primary" id="banner-create" data-bs-toggle="modal"
                                    data-bs-target="#bannerModal">
                                    <i class="fas fa-plus"></i>
                                </button>
                            @endpermission
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <div class="table-responsive">
                <table class="table table-striped table-hover border-top">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>{{ lang('Banner') }}</th>
                            <th>{{ lang('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                            <tr>
                                <td>{{ ($response->current_page - 1) * $response->per_page + $loop->index + 1 }}</td>
                                <td><img class="img-fluid" src="{{ $item->image }}" alt="{{ $item->image }}" style="max-width: 500px"></td>
                                <td>
                                @permission('banner-edit')
                                  <button class="btn edit"
                                  data-bs-toggle="modal"
                                  data-bs-target="#bannerModal"
                                  data-id="{{ $item->id }}"
                                  data-image="{{ $item->image }}"
                                  data-status="{{ $item->active }}">
                                    <i class="text-warning fas fa-pen"></i>
                                  </button>
                                @endpermission
                                @permission('banner-delete')
                                    <button type="button" class="mb-1 btn btn-icon remove" title="Delete"
                                        data-url="{{ api_url('lms','content-warehouse/' . $item->id) }}">
                                        <i class="text-danger fas fa-trash"></i>
                                    </button>
                                @endpermission
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">{{ lang('Data Not Found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer clearfix">
            @include('_partials.pagination', ['paginator' => $response])
        </div>
    </div>

    <div class="modal fade" id="bannerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-body">
                <div class="modal-body">
                    <div class="text-center mb-2">
                        <h3 id="title-modal"></h3>
                        <p id="ket-modal"></p>
                    </div>
                    <form id="banner" action="{{ api_url('lms','/content-warehouse') }}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        @method('post')
                        <input type="hidden" name="id" id="id">
                        <div class="mb-1">
                            <label class="form-label">{{ lang("Preview Banner") }}</label>
                            <img class="img-preview img-fluid">
                        </div>
                        <div class="mb-1">
                            <label class="form-label">{{ lang("Upload Banner") }}</label>
                            <input class="form-control" type="file" name="image" id="image" accept="image/jpeg, image/png, image/jpg" onchange="previewImage()">
                            <small class="text-danger">{{ lang("*banner must 1380x365 pixel") }}</small>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">{{ lang("Link (optional)") }}</label>
                            <input type="text" class="form-control" name="link" id="link">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ lang("Active") }}</label>
                            <select class="form-select" id="active" name="active">
                                <option value="">{{ lang("STATUS") }}</option>
                                <option value="0">{{ lang("ON") }}</option>
                                <option value="1">{{ lang("OFF") }}</option>
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="text-end">
                            <button class="btn" id="button" type="submit">{{ lang("Submit") }}</button>
                            <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal"
                                aria-label="Close">{{ lang("Close") }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


@endsection
