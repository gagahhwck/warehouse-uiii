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

            ajax_remove('.remove', (response) => location.reload());
        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div>
                <h5>
                    Kelola Consumable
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
                            @permission('logistic-create')
                                <a class="btn btn-primary" href="{{ route('warehouse.create') }}">
                                    <i class="fas fa-plus"></i>
                                </a>
                            @endpermission
                            @permission('logistic-import')
                                <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                    data-bs-target="#pricingModal">
                                    <i class="fas fa-file-excel"></i>
                                </button>
                            @endpermission
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-datatable">
            <div class="table-responsive-md">
                <table class="table table-striped table-hover border-top">
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Kategori Barang</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Quartal</th>
                            <th>Tahun</th>
                            <th>Status</th>
                            {{-- <th>HPS</th>
                            <th>HPS Total</th>
                            <th>Profit 10%</th>
                            <th>HPS + Profit</th> --}}
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ isset($item->category) ? $item->category->category_name : '' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ isset($item->units) ? $item->units->unit_name : '' }}</td>
                                <td>{{ isset($item->quartal) ? $item->quartal->quartal_name : '' }}</td>
                                <td>{{ isset($item->year) ? $item->year->year_name : '' }}</td>
                                <td>{!! $item->status_display !!}</td>
                                {{-- <td>@IDR($item->hps)</td>
                            <td>@IDR($item->hps_total)</td>
                            <td>@IDR($item->profit)</td>
                            <td>@IDR($item->hps_profit)</td> --}}
                                <td>
                                    @permission('logistic-edit')
                                        <a class="btn" href="{{ route('warehouse.edit', $item->id) }}">
                                            <i class="text-secondary fa-solid fa-pen m-0"></i>
                                        </a>
                                    @endpermission
                                    @permission('logistic-delete')
                                        <a class="btn remove" href="{{ api_url('/warehouse/' . $item->id) }}">
                                            <i class="text-secondary fas fa-trash"></i>
                                        </a>
                                    @endpermission
                                    {{-- <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
                                        <div class="dropdown-menu">
                                            @permission('logistic-edit')
                                                <a href="{{ route('warehouse.edit', $item->id) }}" class="dropdown-item"
                                                    title="edit">
                                                    <i class="text-secondary fa-solid fa-pen me-2"></i>
                                                    Edit
                                                </a>
                                            @endpermission
                                            @permission('logistic-delete')
                                                <a href="#" class="btn dropdown-item remove" title="Delete"
                                                    data-url="{{ api_url('/warehouse/' . $item->id) }}">
                                                    <i class="text-secondary fas fa-trash me-2"></i>
                                                    Delete
                                                </a>
                                            @endpermission
                                        </div>
                                    </div> --}}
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
@endsection
