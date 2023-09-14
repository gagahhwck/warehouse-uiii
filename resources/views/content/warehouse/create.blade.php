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
        $(document).ready(function() {
            ajax_submit('#warehouse', function(response) {
                if (response.success) {
                    location.href = baseUrl + '/warehouse';
                }
            });

            $('#generate').click(function() {
                $('#product_code').val('UIII' + ($('#category_code').val() == null ? '' : $(
                    '#category_code').val()) + ($('#quartal_code').val() == null ? '' : $(
                    '#quartal_code').val()) + ($('#type_code').val() == null ? '' : $('#type_code')
                    .val()) + $("#acquisition_date").val().substring(2, 4));
            });

            // kategori barang
            $("#category_code").select2({
                placeholder: "Pilih Kategori Barang",
                allowClear: true,
                ajax: {
                    url: apiUrl + "/category",
                    headers: {
                        key: apiKey,
                        Authorization: 'Bearer ' + authorization,
                    },
                    dataType: 'json',
                    delay: 250,
                    processResults: function(response) {
                        return {
                            results: $.map(response.data, function(item) {
                                return {
                                    id: item.category_code,
                                    text: item.category_name
                                }
                            }),
                        };
                    },
                    cache: true
                },
            });

            //qurtal barang
            $("#quartal_code").select2({
                placeholder: "Pilih Quartal",
                allowClear: true,
                ajax: {
                    url: apiUrl + "/quartal",
                    headers: {
                        key: apiKey,
                        Authorization: 'Bearer ' + authorization,
                    },
                    dataType: 'json',
                    delay: 250,
                    processResults: function(response) {
                        return {
                            results: $.map(response.data, function(item) {
                                return {
                                    text: item.quartal_name,
                                    id: item.quartal_code
                                }
                            }),
                        };
                    },
                    cache: true
                },
            });

            // tipe barang
            $("#type_code").select2({
                placeholder: "Pilih Tipe Barang",
                allowClear: true,
                ajax: {
                    url: apiUrl + "/itemgroup",
                    headers: {
                        key: apiKey,
                        Authorization: 'Bearer ' + authorization,
                    },
                    dataType: 'json',
                    delay: 250,
                    processResults: function(response) {
                        return {
                            results: $.map(response.data, function(item) {
                                return {
                                    text: item.type_name,
                                    id: item.type_code
                                }
                            }),
                        };
                    },
                    cache: true
                },
            });

            // satuan barang
            $("#unit_id").select2({
                placeholder: "Pilih Satuan Barang",
                allowClear: true,
                ajax: {
                    url: apiUrl + "/units",
                    headers: {
                        key: apiKey,
                        Authorization: 'Bearer ' + authorization,
                    },
                    dataType: 'json',
                    delay: 250,
                    processResults: function(response) {
                        return {
                            results: $.map(response.data, function(item) {
                                return {
                                    text: item.unit_name,
                                    id: item.id
                                }
                            }),
                        };
                    },
                    cache: true
                },
            });

            // tahun quartal
            $("#year").select2({
                placeholder: "Pilih Tahun",
                allowClear: true,
                ajax: {
                    url: apiUrl + "/year",
                    headers: {
                        key: apiKey,
                        Authorization: 'Bearer ' + authorization,
                    },
                    dataType: 'json',
                    delay: 250,
                    processResults: function(response) {
                        return {
                            results: $.map(response.data, function(item) {
                                return {
                                    text: item.year_name,
                                    id: item.year_code
                                }
                            }),
                        };
                    },
                    cache: true
                },
            });
        });

        $(function() {
            // Multiple images preview in browser
            var imagesPreview = function(input, placeToInsertImagePreview) {

                if (input.files) {
                    var filesAmount = input.files.length;

                    for (i = 0; i < filesAmount; i++) {
                        var reader = new FileReader();

                        reader.onload = function(event) {
                            $(placeToInsertImagePreview).append(`
                                <div class="col-lg-4 col-md-6">
                                    <div class="mb-1">
                                        <img class="img-fluid" src="${event.target.result}"
                                            alt="">
                                    </div>
                                </div>

                                `)
                        }

                        reader.readAsDataURL(input.files[i]);
                    }
                }

            };

            $('#image').on('change', function() {
                imagesPreview(this, 'div.gallery');
                $('.gallery').html('');
            });
        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form id="warehouse" action="{{ api_url('/warehouse') }}" method="post">
                @csrf
                @method('post')
                <div class="row">
                    <div class="col">
                        <div class="mb-1">
                            <label class="form-label">Nama Barang <span style="color: red;">*</span></label></label>
                            <input type="text" class="form-control" id="product_name" name="product_name">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Stock Barang <span style="color: red;">*</span></label></label>
                            <div class="row">
                                <div class="col">
                                    <input type="number" class="form-control" id="quantity" name="quantity">
                                </div>
                                <div class="col">
                                    <select id="unit_id" name="unit_id" class="select2 form-select">
                                    </select>
                                </div>
                            </div>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-1">
                            <div class="gallery row"></div>
                        </div>
                        {{-- <div class="mb-1">
                        <label for="select2Basic" class="form-label">Harga Satuan</label>
                        <input type="number" class="form-control" name="hps">
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-1">
                        <label class="form-label">Tanggal Pembelian</label>
                        <input class="form-control" type="date" id="acquisition_date" name="acquisition_date">
                        <span class="invalid-feedback"></span>
                    </div> --}}
                        <div class="mb-1">
                            <label class="form-label">Upload Gambar</label>
                            <input class="form-control" type="file" name="image[]" id="image"
                                accept="image/jpeg, image/png, image/jpg" multiple>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Detail Barang <span style="color: red;">*</span></label></label>
                            <textarea class="form-control" id="product_detail" name="product_detail" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="col">
                        {{-- <div class="mb-1">
                        <label class="form-label">Kode Barang</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="product_code" id="product_code" aria-describedby="button-addon2">
                            <button class="btn btn-outline-primary" type="button" id="generate">Generate</button>
                        </div>
                    </div> --}}
                        <div class="mb-1">
                            <label for="select2Basic" class="form-label">kategori Barang <span
                                    style="color: red;">*</span></label></label>
                            <select id="category_code" name="category_code" class="select2 form-select">
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-1">
                            <label for="select2Basic" class="form-label">Tipe Barang <span
                                    style="color: red;">*</span></label></label>
                            <select id="type_code" name="type_code" class="select2 form-select">
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-1">
                            <label for="select2Basic" class="form-label">Quartal <span
                                    style="color: red;">*</span></label></label>
                            <select id="quartal_code" name="quartal_code" class="select2 form-select">
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-1">
                            <label for="select2Basic" class="form-label">Tahun <span
                                    style="color: red;">*</span></label></label>
                            <select id="year" name="year_code" class="select2 form-select">
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Status <span style="color: red;">*</span></label>
                            <select class="form-control" name="status" id="status">
                                <option value="" selected>Select Status</option>
                                <option value="0">Tidak Aktif</option>
                                <option value="1">Aktif</option>
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button class="btn btn-primary" type="submit">Save</button>
                    <a class="btn btn-outline-dark" href="{{ route('warehouse.index') }}">Back</a>
                </div>
            </form>
        </div>
    </div>
@endsection
