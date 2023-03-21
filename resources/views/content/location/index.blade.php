@extends('layouts/layoutMaster')

@section('title', 'Kelola Lokasi')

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
                $("#location-create").click(function() {
                $("#location_name").val('');
                $("#location_code").val('');
                $("#id").val('');
                $("#title-modal").html('Tambah Lokasi');
                $("#ket-modal").html('Penambahan data lokasi');
                $('#button').addClass('btn btn-primary');
                $('#button').html('Save')
            });

            $('.edit').click(function() {
                    $("#title-modal").html('Ubah Lokasi');
                    $("#ket-modal").html('Pengubahan data lokasi');
                    $("#id").val($(this).data('id'));
                    $("#location_name").val($(this).data('name'));
                    $("#location_code").val($(this).data('code'));
                    $('#button').addClass('btn btn-warning');
                    $('#button').html('Update')
                });

            ajax_submit('#location', function(response) {
                if (response.success) {
                    location.reload();
                }
            });

            ajax_remove('.remove');
        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    Kelola Lokasi
                </h5>
            </div>
            <div class="">
                <form>
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Cari kode/nama lokasi"
                            value="{{ request()->q }}">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            @permission('location-create')
                            <button
                                type="button" class="btn btn-primary" id="location-create" data-bs-toggle="modal" data-bs-target="#locationModal">
                                <i class="fas fa-plus"></i>
                            </button>
                            @endpermission
                            <button
                                type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
                                <i class="fas fa-file-excel"></i>
                            </button>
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
                            <th>Kode Lokasi</th>
                            <th>Nama Lokasi</th>
                            <th>Action</ths>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                        <tr>
                            <td>{{ $item->location_code }}</td>
                            <td>{{ $item->location_name }}</td>
                            <td>
                                @permission('location-edit')
                                <button
                                    type="button" class="btn edit"
                                    data-id="{{ $item->location_code }}"
                                    data-name="{{ $item->location_name }}"
                                    data-code="{{ $item->location_code }}" 
                                    data-bs-toggle="modal" data-bs-target="#locationModal">
                                    <i class="text-warning fas fa-pen"></i>
                                </button>
                                @endpermission
                                @permission('location-delete')
                                    <button type="button" class="mb-1 btn btn-icon remove" title="Delete"
                                        data-url="{{ route('location.destroy', $item->location_code) }}">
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

@include('content.location.modal')

@endsection
