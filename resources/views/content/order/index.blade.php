@extends('layouts/layoutMaster')

@section('title', 'Warehouse Management')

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
                    Pesanan Masuk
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
                            {{-- <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#pricingModal">
                                <i class="fas fa-file-excel"></i>
                            </button> --}}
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
                            <th>nomor faktur</th>
                            <th>Nama Pembuat</th>
                            <th>Unit Pembuat</th>
                            <th>Jumlah item</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>INV/20220321/2134232134</td>
                            <td>Nur Alif Gagah Wicaksono</td>
                            <td>Pelaksana pada pusat informasi</td>
                            <td>10</td>
                            <td>
                                
                            </td>
                        </tr>
                        {{-- @forelse ($response->data as $item)
                        <tr>
                            <td>{{ $item->product_code }}</td>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ isset($item->category) ? $item->category->category_name : '' }}</td>
                            <td>{{ isset($item->quartal) ? $item->quartal->quartal_name : '' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ isset($item->units) ? $item->units->unit_name : '' }}</td>
                            <td>
                                @permission('asset-edit')
                                    <a class="mb-1 btn btn-icon" title="Edit"
                                            href="{{ route('warehouse.edit', $item->product_code) }}"><i
                                                class="text-warning fas fa-pen"></i></a>
                                @endpermission
                                @permission('asset-delete')
                                    <button type="button" class="mb-1 btn btn-icon remove" title="Delete"
                                        data-url="{{ route('warehouse.destroy', $item->id) }}">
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
