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
                        <input type="text" class="form-control" name="search" placeholder="Search"
                            value="{{ request()->search }}">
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
                          <th>No Inventory</th>
                          <th style="width:20%;">Nama Barang</th>
                          <th>Kategori Barang</th>
                          <th>Stok</th>
                          <th>Satuan</th>
                          <th>Harga</th>
                          <th>Status</th>
                          <th>Created At</th>
                          <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                      @forelse ($response->data as $item)
                        <tr>
                          <td>{{ $item->no_inventory ?? 'Not Registered' }}</td>
                          <td>{{ $item->product_name }}</td>
                          <td>{{ isset($item->category) ? $item->category->name : '-' }}</td>
                          <td>{{ $item->quantity }}</td>
                          <td>{{ isset($item->unit) ? $item->unit->unit_name : '-' }}</td>
                          <td class="text-end">{{ $item->acquisition_value ?  : '0' }}</td>
                          <td>{!! $item->status_display !!}</td>
                          <td>{{ date('d M Y', strtotime($item->created_at))}}</td>
                          <td>
                              @permission('logistic-edit')
                                  <a class="btn" href="{{ route('warehouse.edit', $item->id) }}">
                                      <i class="text-secondary fa-solid fa-pen m-0"></i>
                                  </a>
                              @endpermission
                              @permission('logistic-delete')
                              <button type="button" class="mb-1 btn btn-icon remove" title="Delete"
                                data-url="{{ route('warehouse.destroy', $item->id) }}">
                                <i class="text-secondary fas fa-trash"></i>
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
@endsection
