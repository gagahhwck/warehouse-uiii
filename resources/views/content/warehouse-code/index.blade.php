@extends('layouts/layoutMaster')

@section('title', 'Code Management')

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
            $("#code").val('');
            $("#name").val('');
            $("#status").val('');
            $("#id").val('');
            $("#title-modal").html('Tambah Kode barang');
            $('#button').addClass('btn btn-primary');
            $('#button').html('Save')
        });

            $('.edit').click(function() {
              $("#title-modal").html('Ubah Kode Barang');
                $("#id").val($(this).data('id'));
                $("#name").val($(this).data('name'));
                $("#code").val($(this).data('code'));
                $("#status").val($(this).data('status'));
                $('#button').addClass('btn btn-warning');
                $('#button').html('Update')
              });

            ajax_submit('#warehouse-code', function(response) {
              if (response.success) {
                  location.reload();
              }
            });

            ajax_remove('.remove', function(response){
              if (response.success) {
                  location.reload();
              }
            });
        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div>
                <h5>
                    Kelola Kode Barang
                </h5>
            </div>
            <div>
                <form>
                    <div class="input-group">
                      <input type="text" class="form-control" name="q" placeholder="Cari kode barang"
                          value="{{ request()->q }}">
                      <div class="input-group-append">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                        <button
                            type="button" class="btn btn-primary" id="type-create" data-bs-toggle="modal" data-bs-target="#codeModal">
                            <i class="fas fa-plus"></i>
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
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Status</th>
                            <th>Action</ths>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                        <tr>
                          <td>{{ $item->code }}</td>
                          <td>{{ $item->name }}</td>
                          <td>{{ $item->status_display }}</td>
                          <td>
                            <button
                                type="button" class="btn edit"
                                data-id="{{ $item->id }}"
                                data-name="{{ $item->name }}"
                                data-code="{{ $item->code }}"
                                data-status="{{ $item->status }}"
                                data-bs-toggle="modal" data-bs-target="#codeModal">
                                <i class="text-warning fas fa-pen"></i>
                            </button>
                            <button type="button" class="mb-1 btn btn-icon remove" title="Delete"
                                data-url="{{ route('warehouse-codes.destroy',$item->id) }}">
                                <i class="text-danger fas fa-trash"></i>
                            </button>
                          </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Data Not Found</td>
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

@include('content.warehouse-code.modal')

@endsection
