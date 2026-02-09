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
    let tableWarehouse;

    let filters = {
        source_id: null,
        category_id: null,
        unit_id: null,
        status: null,
    };

    function loadWarehouseData(){
        showLoading();
        $.ajax({
            url: "{{ config('api.lms') }}" + "/warehouse?include=category,units" +
            (filters.category_id ? '&filters[item_code]=' + filters.category_id : '') +
            (filters.source_id ? '&filters[source_id]=' + filters.source_id : '') +
            (filters.unit_id ? '&filters[unit_id]=' + filters.unit_id : '') +
            (filters.status !== null ? '&filters[status]=' + filters.status : '') +
            '&get_all=true',
            type: "GET",
            dataType: "json",
            success: function(response) {
                hideLoading();
                const data = response.data;
                console.log(data);
                if (!tableWarehouse) {
                    tableWarehouse = $('#warehouseTable').DataTable({
                        data: data,
                        columns: [
                            { data: 'no_inventory',
                              defaultContent: 'Not Registered' 
                            },
                            { data: 'product_name' },
                            { data: 'category.name',
                              defaultContent: '-' 
                            },
                            { data: 'units.unit_name',
                              defaultContent: '-' 
                            },
                            { data: 'available_quantity',
                              defaultContent: '0' 
                            },
                            { data: 'averange_price' },
                            { 
                                data: 'status',
                                render: function(data, type, row, meta) {
                                    if (type === 'display') {
                                        return row.status_display;
                                    }
                                    return data;
                                }
                            
                            },
                            {
                                data: 'created_at',
                                visible: false
                            },
                            { 
                                data: null,
                                orderable: false,
                                searchable: false,
                                className: 'text-center',
                                render: function(data, type, row, meta) {
                                    const editUrl = "{{ route('warehouse.edit', ':id') }}".replace(':id', row.id);
                                    return `
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
                                        <div class="dropdown-menu">
                                            @permission('warehouse-edit')
                                            <a class="dropdown-item" href="` + editUrl + `"><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                            @endpermission
                                            @permission('warehouse-delete')
                                            <button class="dropdown-item warehouse-delete" data-id="` + row.id + `"><i class="bx bx-trash me-1"></i> Delete</button>
                                            @endpermission
                                        </div>
                                    </div>
                                    `;
                                }
                            },
                        ],
                        order: [
                            [7, 'desc']
                        ],
                        displayLength: 10,
                        lengthMenu: [10, 25, 50, 100],
                        responseive: true,
                    });

                    $(document).on('click', '.warehouse-delete', function(){
                        showLoading();
                        $.ajax({
                            url: "{{ config('api.lms') }}" + "/warehouse/" + $(this).data('id'),
                            type: "GET",
                            dataType: "json",
                            success: function (response){
                                hideLoading();
                                let warehouseData = response.data;
                                console.log(warehouseData);
                                if (warehouseData.invoice_detail.length > 0){
                                    Swal.fire({
                                        icon: 'warning',
                                        title: '{{ lang("Cannot Delete") }}',
                                        text: '{{ lang("This warehouse item cannot be deleted because it is associated with existing invoice details, rather Non Active Product Only. Do you want to proceed?") }}',
                                        showCancelButton: true,
                                        confirmButtonText: '{{ lang("OK") }}',
                                        cancelButtonText: '{{ lang("Cancel") }}',
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            showLoading();
                                            $.ajax({
                                                url: "{{ config('api.lms') }}" + "/non-active-warehouse",
                                                type: "POST",
                                                dataType: "json",
                                                data: {
                                                    id: warehouseData.id,
                                                    status: 0
                                                },
                                                success: function (response){
                                                    hideLoading();
                                                    Swal.fire({
                                                        icon: 'success',
                                                        title: '{{ lang("Updated!") }}',
                                                        text: response.message,
                                                    });
                                                    loadWarehouseData();
                                                },
                                                error: function (response){
                                                    hideLoading();
                                                    Swal.fire({
                                                        icon: 'error',
                                                        title: 'Error',
                                                        text: response.responseJSON.message,
                                                    });
                                                }
                                            });
                                        }
                                    });
                                } else {
                                    Swal.fire({
                                        title: '{{ lang("Are you sure?") }}',
                                        html: '{{ lang("You won\'t be able to revert this!") }}',
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonText: '{{ lang("Yes, delete it!") }}',
                                        cancelButtonText: '{{ lang("Cancel") }}',
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            showLoading();
                                            $.ajax({
                                                url: "{{ config('api.lms') }}" + "/warehouse/" + warehouseData.id,
                                                type: "DELETE",
                                                dataType: "json",
                                                success: function (response){
                                                    hideLoading();
                                                    Swal.fire({
                                                        icon: 'success',
                                                        title: '{{ lang("Deleted!") }}',
                                                        text: response.message,
                                                    });
                                                    loadWarehouseData();
                                                },
                                                error: function (response){
                                                    hideLoading();
                                                    Swal.fire({
                                                        icon: 'error',
                                                        title: 'Error',
                                                        text: response.responseJSON.message,
                                                    });
                                                }
                                            });
                                        }
                                    });
                                }
                                
                            },
                            error: function (response){
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.responseJSON.message,
                                });
                            }
                        })
                    });
                } else {
                    tableWarehouse.clear().rows.add(data).draw();
                }
                
            },
        })
    }

    $(document).ready(function(){
        $('#source_item').select2(data_select2({
            placeholder: 'Select',
            url: "{{ config('api.ais') }}" + '/sourceincome',
            callback: (response) => response.data.map(function(item) {
                return {
                    id: item.id,
                    text: item.sources_name
                }
            })
        }));
        $('#category_item').select2(data_select2({
            placeholder: 'Select',
            url: "{{ config('api.ais') }}" + '/code-item?filters[class]=1',
            callback: (response) => response.data.map(function(item) {
                return {
                    id: item.generate_code,
                    text: item.name ? item.name + ' (' + item.generate_code + ')' : item.generate_code
                }
            })
        }));

        $('#applyFilter').on('click', function(){
            filters.source_id = $('#source_item').val();
            filters.category_id = $('#category_item').val();
            filters.status = $('#status').val();
            loadWarehouseData();
        });

        $('#resetFilter').on('click', function(){
            filters.source_id = null;
            filters.category_id = null;
            filters.status = null;
            $('#source_item').val(null).trigger('change');
            $('#category_item').val(null).trigger('change');
            $('#status').val(null).trigger('change');
            loadWarehouseData();
        });

        loadWarehouseData();
    })
</script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <h5>
                {{ lang('Warehouse Management') }}
            </h5>
            <div>
            @permission('warehouse-create')
                <a class="btn btn-maritime" href="{{ route('warehouse.create') }}">
                    <i class="fas fa-plus"></i>
                </a>
            @endpermission
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="row g-3">
                        <div class="col-12 col-sm-6 col-lg-4">
                            <label for="source_item" class="form-label">{{ lang('Source') }}</label>
                            <select id="source_item" name="source" class="form-select"></select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4">
                            <label for="category_item" class="form-label">{{ lang('Category') }}</label>
                            <select id="category_item" name="category_item" class="form-select"></select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4">
                            <label for="status" class="form-label">{{ lang('Status') }}</label>
                            <select id="status" name="status" class="form-select">
                            <option value="1">{{ lang('Active') }}</option>
                            <option value="0">{{ lang('Inactive') }}</option>
                            </select>
                        </div>
                        <div class="col-12 text-end">
                            <button type="button" id="applyFilter" class="btn btn-maritime">{{ lang('Apply Filter') }}</button>
                            <button type="button" id="resetFilter" class="btn btn-secondary">{{ lang('Reset Filter') }}</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-datatable table-responsive">
                <table class="table table-bordered" id="warehouseTable">
                    <thead class="table-maritime">
                    <tr>
                        <th>{{ lang('No Asset') }}</th>
                        <th>{{ lang('Item Name') }}</th>
                        <th>{{ lang('Category Item') }}</th>
                        <th>{{ lang('Units') }}</th>
                        <th>{{ lang('Stock') }}</th>
                        <th>{{ lang('Avg Price') }}</th>
                        <th>{{ lang('Status') }}</th>
                        <th>{{ lang('Created At') }}</th>
                        <th class="text-center">{{ lang('Actions') }}</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection
