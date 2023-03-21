@extends('layouts/layoutMaster')

@section('title', 'Vendor')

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
                    Kelola Vendor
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
                            <th>Nama Vendor</th>
                            <th>Kategori Vendor</th>
                            <th>Telpon</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @forelse ($response->data as $item)
                        <tr>
                            <td>{{ $item->inventory_number }}</td>
                            <td>{{ $item->item_name }}</td>
                            <td>{{ isset($item->source_income) ? $item->source_income->sources_name : '' }}</td>
                            <td>{{ isset($item->location) ? $item->location->location_name : '' }}</td>
                            <td>{{ isset($item->sub_location) ? $item->sub_location->name_sublocation : '' }}</td>
                            <td>{{ $item->acquisition_date ? date('Y', strtotime($item->acquisition_date)) : ''  }}</td>
                            <td>{{ $item->status }}</td>
                            <td>
                                <a class="mb-1 btn btn-icon" title="QR Code"
                                    href="{{ route('inventory.print', $item->inventory_number) }}"><i
                                        class="text-primary fas fa-qrcode"></i></a>
                                @permission('asset-edit')
                                    <a class="mb-1 btn btn-icon" title="Edit"
                                            href="{{ route('inventory.edit', $item->inventory_number) }}"><i
                                                class="text-warning fas fa-pen"></i></a>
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
                        @endforelse --}}
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer clearfix">
            {{-- @include('_partials.pagination', ['paginator' => $response]) --}}
        </div>
    </div>
@endsection
