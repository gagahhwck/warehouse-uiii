@extends('layouts/layoutMaster')

@section('title', 'Warehouse - Edit')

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

@section('content')
<div class="card">
    <div class="card-body">
        <form id="warehouse" action="{{ route('warehouse.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('post')
            <input type="hidden" name="id" value="{{ $warehouse->id }}">
            <div class="row">
                <div class="col">
                    <div class="mb-1">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" class="form-control" id="product_name" name="product_name" value="{{ $warehouse->product_name }}">
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-1">
                        <label class="form-label">Stock Barang</label>
                        <div class="row">
                            <div class="col">
                                <input type="number" class="form-control" id="quantity" name="quantity" value="{{ $warehouse->quantity }}">
                            </div>
                            <div class="col">
                                <select id="unit_id" name="unit_id" class="select2 form-select">
                                    @if ($warehouse->unit_id)
                                        <option value="{{ $warehouse->unit_id }}">{{ $warehouse->units->unit_name }}</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <span class="invalid-feedback"></span>
                    </div>
                    {{-- <div class="mb-1">
                        <label class="form-label">Tanggal Perolehan</label>
                        <input class="form-control" type="date" id="acquisition_date" name="acquisition_date" value="{{ $warehouse->acquisition_date }}">
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-1">
                        <label for="select2Basic" class="form-label">Harga Satuan</label>
                        <input type="number" class="form-control" name="hps" value="{{ $warehouse->hps }}">
                        <span class="invalid-feedback"></span>
                    </div> --}}
                    <div class="mb-1">
                        <label>Image Preview</label>
                        @if ($warehouse->image)
                            <img class="img-preview img-fluid" src="{{ $warehouse->image }}" alt="{{ $warehouse->image }}">
                        @endif
                    </div>
                    <div class="mb-1">
                        <label class="form-label">Unggah Gambar</label>
                        <input class="form-control" type="file" name="image" id="image" onchange="previewImage()">
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-1">
                        <label class="form-label">Detil Barang</label>
                        <textarea class="form-control" id="product_detail" name="product_detail" rows="3">{!! $warehouse->product_detail !!}</textarea>
                    </div>
                </div>
                <div class="col">
                    {{-- <div class="mb-1">
                        <label class="form-label">Kode Barang</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="product_code" id="product_code" aria-describedby="button-addon2" value="{{ $warehouse->product_code }}">
                            <button class="btn btn-outline-primary" type="button" id="generate">Generate</button>
                        </div>
                    </div> --}}
                    <div class="mb-1">
                        <label for="select2Basic" class="form-label">kategori Barang</label>
                        <select id="category_code" name="category_code" class="select2 form-select">
                            @if ($warehouse->category_code)
                                <option value="{{ $warehouse->category_code }}">{{ $warehouse->category->category_name }}</option>
                            @endif
                        </select>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-1">
                        <label for="select2Basic" class="form-label">Tipe Barang</label>
                        <select id="type_code" name="type_code" class="select2 form-select">
                            @if ($warehouse->type_code)
                                <option value="{{ $warehouse->type_code }}">{{ $warehouse->type->type_name }}</option>
                            @endif
                        </select>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-1">
                        <label for="select2Basic" class="form-label">Quartal</label>
                        <select id="quartal_code" name="quartal_code" class="select2 form-select">
                            @if ($warehouse->quartal_code)
                                <option value="{{ $warehouse->quartal_code }}">{{ $warehouse->quartal->quartal_name }}</option>
                            @endif
                        </select>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-1">
                        <label for="select2Basic" class="form-label">Tahun</label>
                        <select id="year" name="year_code" class="select2 form-select">
                            @if ($warehouse->year_code)
                                <option value="{{ $warehouse->year_code }}">{{ $warehouse->year->year_name }}</option>
                            @endif
                        </select>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-1">
                        <label class="form-label">Status <span style="color: red;">*</span></label>
                        <select class="form-control" name="status" id="status">
                            <option value="0" {{ $warehouse->status == 0 ? 'selected' : ''}}>Tidak Aktif</option>
                            <option value="1" {{ $warehouse->status == 1 ? 'selected' : ''}}>Aktif</option>
                        </select>
                        <span class="invalid-feedback"></span>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <button class="btn btn-warning" type="submit">Update</button>
                <a class="btn btn-outline-dark" href="{{ route('warehouse.index') }}">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('page-script')
<script>
    $(document).ready(function() {
        ajax_submit('#warehouse', function (response) {
            if (response.success) {
                location.href = baseUrl + '/warehouse';
            }
        });

        $('#generate').click(function(){
            $('#product_code').val('UIII'+ ($('#category_code').val() == null ? '' : $('#category_code').val()) + ($('#quartal_code').val() == null ? '' : $('#quartal_code').val()) + ($('#type_code').val() == null ? '' : $('#type_code').val()) +  $("#acquisition_date").val().substring(2,4));
        });

            // kategori barang
            $("#category_code").select2({
                placeholder: "Pilih Kategori Barang",
                allowClear: true,
                ajax: {
                    url: apiUrl + "/categories?get_all=true",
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
                                    text: item.category_name,
                                    id: item.category_code
                                }
                            }),
                        };
                    },
                    cache: true
                },
            });

            // qurtal barang
            $("#quartal_code").select2({
                placeholder: "Pilih Quartal",
                allowClear: true,
                ajax: {
                    url: apiUrl + "/quartal?get_all=true",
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

            // kategori barang
            $("#year").select2({
                placeholder: "Pilih Tahun",
                allowClear: true,
                ajax: {
                    url: apiUrl + "/year?get_all=true",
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

            // tipe barang
            $("#type_code").select2({
                placeholder: "Pilih Tipe Barang",
                allowClear: true,
                ajax: {
                    url: apiUrl + "/itemgroup?get_all=true",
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
                    url: apiUrl + "/units?get_all=true",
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
        });

        function previewImage() {
            const image = document.querySelector('#image');
            const imgPreview = document.querySelector('.img-preview');


            imgPreview.style.display = 'block';

            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }
</script>
@endsection
