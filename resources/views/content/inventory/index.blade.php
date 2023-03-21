@extends('layouts/layoutMaster')

@section('title', 'Assets')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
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
                $("#asset-create").click(function() {
                $("#inventory_id").val('');
                $("#title-modal").html('Tambah Inventory');
                $("#ket-modal").html('Penambahan data inventory');
                $('#button').addClass('btn btn-primary');
                $('#button').html('Save')
            });

            ajax_submit('#inventory', function(response) {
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
            <div>
                <h5>
                    Kelola Inventaris
                </h5>
            </div>
            <div>
                <form>
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Search"
                            value="{{ request()->q }}">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            @permission('asset-create')
                            <a class="btn btn-primary" href="{{ route('inventory.create') }}">
                                <i class="fas fa-plus"></i>
                            </a>
                            @endpermission
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#pricingModal">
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
                            <th>No Inventaris</th>
                            <th>Nama Barang</th>
                            <th>Sumber Perolehan</th>
                            <th>Lokasi</th>
                            <th>Sub Lokasi</th>
                            <th>Tahun Perolehan</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                        <tr>
                            <td>{{ $item->inventory_number }}</td>
                            <td>{{ $item->item_name }}</td>
                            <td>{{ isset($item->source_income) ? $item->source_income->sources_name : '' }}</td>
                            <td>{{ isset($item->location) ? $item->location->location_name : '' }}</td>
                            <td>{{ isset($item->sub_location) ? $item->sub_location->name_sublocation : '' }}</td>
                            <td>{{ $item->acquisition_date ? date('Y', strtotime($item->acquisition_date)) : ''  }}</td>
                            <td>{{ $item->status }}</td>
                            <td>
                                <a class="mb-1 btn btn-icon" title="QR Code" target="_blank"
                                    href="{{ route('inventory.print', $item->inventory_number) }}">
                                    <i class="text-primary fas fa-qrcode"></i>
                                </a>
                                @permission('asset-edit')
                                    <a class="mb-1 btn btn-icon" title="Edit"
                                        href="{{ route('inventory.edit', $item->inventory_number) }}">
                                        <i class="text-warning fas fa-pen"></i>
                                    </a>
                                @endpermission
                                @permission('asset-delete')
                                    <button type="button" class="mb-1 btn btn-icon remove" title="Delete"
                                        data-url="{{ route('inventory.destroy', $item->id) }}">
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

    <div class="modal fade" id="pricingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="pricing-plans">
                        <div class="text-center">
                            <h3>Import file excel</h3>
                        </div>
                    </div>
                    <form action="{{ route('inventory.import') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Unggah file</label>
                            <input class="form-control" type="file" name="file" id="file" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">Close</button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
