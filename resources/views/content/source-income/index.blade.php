@extends('layouts/layoutMaster')

@section('title', 'Sumber Perolehan Management')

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
                $("#source-create").click(function() {
                $("#sources_code").val('');
                $("#sources_name").val('');
                $("#id").val('');
                $("#title-modal").html('Tambah Sumber perolehan');
                $("#ket-modal").html('Penambahan data Sumber perolehan');
                $('#button').addClass('btn btn-primary');
                $('#button').html('Save')
            });

            $('.edit').click(function() {
                    $("#title-modal").html('Ubah Sumber perolehan');
                    $("#ket-modal").html('Pengubahan data Sumber perolehan');
                    $("#id").val($(this).data('id'));
                    $("#sources_name").val($(this).data('name'));
                    $("#sources_code").val($(this).data('code'));
                    $('#button').addClass('btn btn-warning');
                    $('#button').html('Update')
                });

            ajax_submit('#source', function(response) {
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
                    Kelola Sumber Perolehan
                </h5>
            </div>
            <div class="">
                <form>
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Cari kode/nama sumber"
                            value="{{ request()->q }}">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            @permission('sumber-create')
                            <button
                                type="button" class="btn btn-primary" id="source-create" data-bs-toggle="modal" data-bs-target="#sourceModel">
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
                            <th>Kode Sumber Perolehan</th>
                            <th>Nama Sumber Perolehan</th>
                            <th>Action</ths>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                        <tr>
                            <td>{{ $item->sources_code }}</td>
                            <td>{{ $item->sources_name }}</td>
                            <td>
                                @permission('sumber-edit')
                                <button
                                    type="button" class="btn edit"
                                    data-id="{{ $item->sources_code }}"
                                    data-name="{{ $item->sources_name }}"
                                    data-code="{{ $item->sources_code }}" 
                                    data-bs-toggle="modal" data-bs-target="#sourceModel">
                                    <i class="text-warning fas fa-pen"></i>
                                </button>
                                @endpermission
                                @permission('sumber-delete')
                                    <button type="button" class="mb-1 btn btn-icon remove" title="Delete"
                                        data-url="{{ route('source.destroy', $item->sources_code) }}">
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

@include('content.source-income.modal')

@endsection
