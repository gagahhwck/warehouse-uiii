@extends('layouts/layoutMaster')

@section('title', 'Warehouse - Create')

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

@section('page-script')
    <script>
        const flatpickrDateTime = document.querySelector('#flatpickr-datetime');

        if (flatpickrDateTime) {
            flatpickrDateTime.flatpickr({
                enableTime: true,
                dateFormat: 'Y-m-d H:i'
            });
        }

        $(document).ready(function() {
            $.each($('.thousand'), function(i, e){
                new Cleave(e, {
                    numeral: true,
                    numeralThousandsGroupStyle: 'thousand'
                });
            });
            
            $('#formWarehouse').submit(function(e){
                e.preventDefault();
                showLoading();
                let formData = new FormData(this);
                formData.append('product_name', $('#product_name').val());
                formData.append('acquisition_date', $('#flatpickr-datetime').val());
                formData.append('product_detail', $('#product_detail').val());
                formData.append('unit_id', $('#unit_id').val());
                formData.append('source_id', $('#sourceIncomeWarehouse').val());
                formData.append('item_code', $('#categoryWarehouse').val());
                formData.append('status', $('#status').val());
                $.ajax({
                    url: "{{ config('api.lms') }}"  + '/warehouse',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        hideLoading();
                        let productId = response.data.id;
                        Swal.fire({
                            icon: 'success',
                            title: '{{ lang("Success") }}',
                            text: response.message,
                            showCancelButton: true,
                            confirmButtonText: '{{ lang("Add Detail Product") }}',
                            cancelButtonText: '{{ lang("Back to List") }}',
                            customClass: {
                                confirmButton: 'btn btn-primary me-2',
                                cancelButton: 'btn btn-outline-secondary'
                            },
                            buttonsStyling: false
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Redirect ke edit untuk tambah detail produk
                                window.location.href = "{{ route('warehouse.edit', ':id') }}".replace(':id', productId);
                            } else {
                                // Redirect ke list
                                window.location.href = "{{ route('warehouse.index') }}";
                            }
                        });
                    },
                    error: function(xhr) {
                        hideLoading();
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            Object.keys(errors).forEach(function(key) {
                                let input = $('[name="' + key + '"]');
                                input.addClass('is-invalid');
                                input.next('.invalid-feedback').text(errors[key][0]);
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: xhr.responseJSON.message || 'An error occurred',
                                confirmButtonText: 'OK'
                            });
                        }
                    }
                })
            });

            $('#categoryWarehouse').select2(data_select2({
                placeholder: 'Select',
                url: "{{ config('api.ais') }}" + '/code-item?filters[class]=1',
                callback: (response) => response.data.map(function(item) {
                    return {
                        id: item.generate_code,
                        text: item.name + ' - ' + item.generate_code,
                    }
                })
            }));

            $('#sourceIncomeWarehouse').select2(data_select2({
                placeholder: 'Select',
                url: "{{ config('api.ais') }}" + '/sourceincome',
                callback: (response) => response.data.map(function(item) {
                    return {
                        id: item.id,
                        text: item.sources_name,
                    }
                })
            }));

            $('#unit_id').select2(data_select2({
                placeholder: 'Pilih Satuan Barang',
                url: "{{ config('api.lms') }}" + '/units',
                callback: (response) => response.data.map(function(item) {
                    return {
                        id: item.id,
                        text: item.unit_name,
                    }
                })
            }));
        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ lang('Create Warehouse Item') }}</h5>
            <form id="formWarehouse" method="post" enctype="multipart/form-data">
                @csrf
                @method('post')
                <div class="row mb-3">
                    <div class="col">
                        <div class="mb-1">
                            <label class="form-label">{{ lang('Product Name') }} <span style="color: red;">*</span></label>
                            <input type="text" class="form-control" id="product_name" name="product_name" placeholder="{{ lang('Enter Product Name') }}">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">{{ lang('Unit') }} <span style="color: red;">*</span></label>
                            <select id="unit_id" name="unit_id" class="select2 form-select"></select>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">{{ lang('Acquisition Date') }} <span style="color: red;">*</span></label>
                            <input type="text" class="form-control" placeholder="YYYY-MM-DD HH:MM" id="flatpickr-datetime" name="acquisition_date" />
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">{{ lang('Item Detail') }} <span style="color: red;">*</span></label>
                            <textarea class="form-control" id="product_detail" name="product_detail" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="col">
                        <div class="mb-2">
                            <label for="categoryWarehouse" class="form-label">{{ lang('Category Item') }} <span class="text-danger">*</span></label>
                            <select class="form-select" name="item_code" id="categoryWarehouse"></select>
                        </div>
                        <div class="mb-2">
                            <label for="sourceIncomeWarehouse" class="form-label">{{ lang('Source Income') }} <span class="text-danger">*</span></label>
                            <select class="form-select" name="source_id" id="sourceIncomeWarehouse"></select>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">{{ lang('Status') }} <span style="color: red;">*</span></label>
                            <select class="form-control" name="status" id="status">
                                <option value="1">{{ lang('Active') }}</option>
                                <option value="0">{{ lang('Inactive') }}</option>
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <button type="submit" class="btn btn-maritime me-2">{{ lang('Submit') }}</button>
                    <a href="{{ route('warehouse.index') }}" class="btn btn-outline-secondary">{{ lang('Cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection