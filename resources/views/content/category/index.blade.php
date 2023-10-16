@extends('layouts/layoutMaster')

@section('title', 'Detail Management')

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
                $("#detail-create").click(function() {
                $("#category_name").val('');
                $("#category_code").val('');
                $("#id").val('');
                $("#title-modal").html('Tambah kategori');
                $("#ket-modal").html('Penambahan data kategori');
                $('#button').addClass('btn btn-primary');
                $('#button').html('Save')
            });

            $('.edit').click(function() {
                    $("#title-modal").html('Ubah kategori');
                    $("#ket-modal").html('Pengubahan data kategori');
                    $("#id").val($(this).data('id'));
                    $("#category_name").val($(this).data('name'));
                    $("#category_code").val($(this).data('code'));
                    $('#button').addClass('btn btn-warning');
                    $('#button').html('Update')
                });

            ajax_submit('#detail', function(response) {
                if (response.success) {
                    location.reload();
                }
            });

            ajax_remove('.remove', (response) => location.reload());
        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    Kelola Kategori
                </h5>
            </div>
            <div class="">
                <form>
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Cari kode/nama categori"
                            value="{{ request()->q }}">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            @permission('kategori-barang-create')
                            <button
                                type="button" class="btn btn-primary" id="detail-create" data-bs-toggle="modal" data-bs-target="#detailModal">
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
                            <th>Kode Kategori</th>
                            <th>Nama Kategori</th>
                            <th>Action</ths>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                        <tr>
                            <td>{{ $item->category_code }}</td>
                            <td>{{ $item->category_name }}</td>
                            <td>
                                @permission('kategori-barang-edit')
                                <button
                                    type="button" class="btn edit"
                                    data-id="{{ $item->category_code }}"
                                    data-name="{{ $item->category_name }}"
                                    data-code="{{ $item->category_code }}"
                                    data-bs-toggle="modal" data-bs-target="#detailModal">
                                    <i class="text-warning fas fa-pen"></i>
                                </button>
                                @endpermission
                                @permission('kategori-barang-delete')
                                    <button type="button" class="mb-1 btn btn-icon remove" title="Delete"
                                        data-url="{{ route('category.destroy', $item->category_code) }}">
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

@include('content.item-detail.modal')

@endsection
