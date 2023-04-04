@extends('layouts/layoutMaster')

@section('title', 'Quartal Management')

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
                $("#quartal-create").click(function() {
                $("#name").val('');
                $("#code").val('');
                $("#title-modal").html('Tambah quartal');
                $("#ket-modal").html('Penambahan data quartal');
                $('#button').addClass('btn btn-primary');
                $('#button').html('Save')
            });

            $('.edit').click(function() {
                    $("#title-modal").html('Ubah quartal');
                    $("#ket-modal").html('Pengubahan data quartal');
                    $("#name").val($(this).data('name'));
                    $("#code").val($(this).data('code'));
                    $('#button').addClass('btn btn-warning');
                    $('#button').html('Update')
                });

            ajax_submit('#quartal', function(response) {
                if (response.success) {
                    location.reload();
                }
            });

            ajax_remove(".remove");
        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    Kelola Quartal Semester
                </h5>
            </div>
            <div class="">
                <form>
                    <div class="input-group">
                        <div class="input-group-append">
                            @permission('quartal-create')
                            <button
                                type="button" class="btn btn-primary" id="quartal-create" data-bs-toggle="modal" data-bs-target="#quartalModal">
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
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Action</ths>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                        <tr>
                            <td>{{ ($response->current_page-1) * $response->per_page + $loop->index + 1 }}</td>
                            <td>{{ $item->quartal_code }}</td>
                            <td>{{ $item->quartal_name }}</td>
                            <td>
                                @permission('quartal-edit')
                                <button
                                    type="button" class="btn edit"
                                    data-name="{{ $item->quartal_name }}"
                                    data-code="{{ $item->quartal_code }}"
                                    data-bs-toggle="modal" data-bs-target="#quartalModal">
                                    <i class="text-warning fas fa-pen"></i>
                                </button>
                                @endpermission
                                @permission('quartal-delete')
                                    <button type="button" class="mb-1 btn btn-icon remove" title="Delete"
                                        data-url="{{ route('quartal.destroy', $item->quartal_code) }}">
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

@include('content.quartal.modal')

@endsection
