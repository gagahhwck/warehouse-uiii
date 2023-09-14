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

@section('page-style')
    <style>
        .container-image {
            position: relative;
        }

        .image {
            display: block;
            width: 100%;
            height: auto;
        }

        .overlay {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100%;
            width: 100%;
            opacity: 0;
            transition: .5s ease;
            background-color: #92000085;
        }

        .container-image:hover .overlay {
            opacity: 1;
        }

        .text {
            color: white;
            font-size: 20px;
            position: absolute;
            top: 50%;
            left: 50%;
            -webkit-transform: translate(-50%, -50%);
            -ms-transform: translate(-50%, -50%);
            transform: translate(-50%, -50%);
            text-align: center;
        }
    </style>

@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
            ajax_submit('#warehouse', (response) => location.href = baseUrl + '/warehouse');

            ajax_remove('.remove-image', (response) => location.reload());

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

            // kategori barang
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
        });

        // function previewImage() {
        //     const image = document.querySelector('#image');
        //     const imgPreview = document.querySelector('.img-preview');


        //     imgPreview.style.display = 'block';

        //     const oFReader = new FileReader();
        //     oFReader.readAsDataURL(image.files[0]);

        //     oFReader.onload = function(oFREvent) {
        //         imgPreview.src = oFREvent.target.result;
        //     }
        // }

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
                $('.gallery').html('')
            });
        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form id="warehouse" action="{{ api_url('/warehouse') }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('post')
                <input type="hidden" name="id" value="{{ $warehouse->id }}">
                <div class="row">
                    <div class="col">
                        <div class="mb-1">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" id="product_name" name="product_name"
                                value="{{ $warehouse->product_name }}">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Stock Barang</label>
                            <div class="row">
                                <div class="col">
                                    <input type="number" class="form-control" id="quantity" name="quantity"
                                        value="{{ $warehouse->quantity }}">
                                </div>
                                <div class="col">
                                    <select id="unit_id" name="unit_id" class="select2 form-select">
                                        @if ($warehouse->unit_id)
                                            <option value="{{ $warehouse->unit_id }}">{{ $warehouse->units->unit_name }}
                                            </option>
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
                        @if ($warehouse->images)
                            <div class="card mb-3">
                                <div class="card-body">
                                    <label class="form-label">Gambar sebelumnya</label>
                                    <div class="row">
                                        @foreach ($warehouse->images as $image)
                                            <div class="col-lg-4 col-md-6">
                                                <div class="mb-1 container-image">
                                                    <img class="img-fluid image" src="{{ minio_url($image->name) }}"
                                                        alt="{{ $warehouse->image }}">
                                                    <div class="overlay">
                                                        <a href="#" class="remove-image text"
                                                            data-url="{{ api_url('/warehouse-image/' . $image->id) }}"><i
                                                                class="fa-solid fa-trash"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="mb-1">
                            <div class="gallery row"></div>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Unggah Gambar</label>
                            <input class="form-control" type="file" name="image[]" id="image"
                                accept="image/jpeg, image/png, image/jpg" multiple>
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
                                    <option value="{{ $warehouse->category_code }}">
                                        {{ $warehouse->category->category_name }}</option>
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
                                    <option value="{{ $warehouse->quartal_code }}">{{ $warehouse->quartal->quartal_name }}
                                    </option>
                                @endif
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-1">
                            <label for="select2Basic" class="form-label">Tahun</label>
                            <select id="year" name="year_code" class="select2 form-select">
                                @if ($warehouse->year_code)
                                    <option value="{{ $warehouse->year_code }}">{{ $warehouse->year->year_name }}
                                    </option>
                                @endif
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Status <span style="color: red;">*</span></label>
                            <select class="form-control" name="status" id="status">
                                <option value="0" {{ $warehouse->status == 0 ? 'selected' : '' }}>Tidak Aktif
                                </option>
                                <option value="1" {{ $warehouse->status == 1 ? 'selected' : '' }}>Aktif</option>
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
