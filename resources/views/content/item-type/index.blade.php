@extends('layouts/layoutMaster')

@section('title', 'Type Item Management')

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
                $("#type-create").click(function() {
                $("#type_code").val('');
                $("#type_name").val('');
                $("#id").val('');
                $("#title-modal").html('Tambah Tipe Barang');
                $("#ket-modal").html('Penambahan data Tipe Barang');
                $('#button').addClass('btn btn-primary');
                $('#button').html('Save')
            });

            $('.edit').click(function() {
                    $("#title-modal").html('Ubah Tipe Barang');
                    $("#ket-modal").html('Pengubahan data Tipe Barang');
                    $("#id").val($(this).data('id'));
                    $("#type_name").val($(this).data('name'));
                    $("#type_code").val($(this).data('code'));
                    $('#button').addClass('btn btn-warning');
                    $('#button').html('Update')
                });

            ajax_submit('#type', function(response) {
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
                    Kelola Tipe Barang
                </h5>
            </div>
            <div class="">
                <form>
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Cari kode/nama tipe barang"
                            value="{{ request()->q }}">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            @permission('tipeitem-create')
                            <button
                                type="button" class="btn btn-primary" id="type-create" data-bs-toggle="modal" data-bs-target="#typeModal">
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
                            <th>Kode Jenis Barang</th>
                            <th>Jenis Barang</th>
                            <th>Action</ths>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                        <tr>
                            <td>{{ $item->type_code }}</td>
                            <td>{{ $item->type_name }}</td>
                            <td>
                                @permission('tipeitem-edit')
                                <button
                                    type="button" class="btn edit"
                                    data-id="{{ $item->type_code }}"
                                    data-name="{{ $item->type_name }}"
                                    data-code="{{ $item->type_code }}" 
                                    data-bs-toggle="modal" data-bs-target="#typeModal">
                                    <i class="text-warning fas fa-pen"></i>
                                </button>
                                @endpermission
                                @permission('tipeitem-delete')
                                    <button type="button" class="mb-1 btn btn-icon remove" title="Delete"
                                        data-url="{{ route('item-type.destroy',$item->type_code) }}">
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

@include('content.item-type.modal')

@endsection
