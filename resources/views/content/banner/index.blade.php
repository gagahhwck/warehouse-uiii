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
                $("#title-modal").html('Tambah banner');
                $("#ket-modal").html('Penambahan data banner');
                $('#button').addClass('btn btn-primary');
                $('#button').html('Save')
            });

            $('.edit').click(function() {
                $("#title-modal").html('Ubah Banner');
                $("#ket-modal").html('Pengubahan data banner');
                $("#id").val($(this).data('id'));
                $("#image").val($(this).data('image'));
                $("#link").val($(this).data('link'));
                $("#active").val($(this).data('status'));
                $('#button').addClass('btn btn-warning');
                $('#button').html('Update')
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
                    Kelola Banner WSC
                </h5>
            </div>
            <div class="">
                <form>
                    <div class="input-group">
                        <div class="input-group-append">
                            @permission('content-warehouse-create')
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
                            <th>Banner</th>
                            <th>Action</ths>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                            <tr>
                                <td>{{ ($response->current_page - 1) * $response->per_page + $loop->index + 1 }}</td>
                                <td><img class="img-fluid" src="{{ minio_url($item->image) }}" alt="{{ $item->image }}"
                                        style="max-width: 500px"></td>
                                <td>
                                    {{-- <button
                                    type="button" class="btn edit"
                                    data-id="{{ $item->id }}"
                                    data-link="{{ $item->link }}"
                                    data-image="{{ $item->image }}"
                                    data-status="{{ $item->active }}"
                                    data-bs-toggle="modal" data-bs-target="#bannerModal">
                                    <i class="text-warning fas fa-pen"></i>
                                </button> --}}
                                    @permission('content-warehouse-delete')
                                        <button type="button" class="mb-1 btn btn-icon remove" title="Delete"
                                            data-url="{{ api_url('/content-warehouse/' . $item->id) }}">
                                            <i class="text-danger fas fa-trash"></i>
                                        </button>
                                    @endpermission
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">Data Not Found</td>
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

    @include('content.banner.modal')

@endsection
