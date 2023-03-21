@extends('layouts/layoutMaster')

@section('title', 'Inventory - Create')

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
        <form id="inventory" action="{{ route('inventory.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('post')
            <input type="hidden" name="id" id="inventory_id">
            <input type="hidden" name="user_id" value="{{ session('user')->id }}">
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" class="form-control" id="item_name" name="item_name" placeholder="Bracket TV 80'">
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai Perolehan</label>
                        <input type="text" class="form-control" id="acquisition_value" name="acquisition_value">
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Perolehan</label>
                        <input class="form-control" type="date" id="acquisition_date" name="acquisition_date">
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Barang</label>
                        <input type="number" class="form-control" id="quantity" name="quantity">
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label>Image Preview</label>
                        <img class="img-preview img-fluid">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unggah Gambar</label>
                        <input class="form-control" type="file" name="image" id="image" onchange="previewImage()">
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label">No Inventory</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="inventory_number" id="inventory_number" aria-describedby="button-addon2">
                            <button class="btn btn-outline-primary" type="button" id="generate">Generate</button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="select2Basic" class="form-label">Sumber Perolehan</label>
                        <select id="sources_code" name="sources_code" class="select2 form-select form-select-lg">
                        </select>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label for="select2Basic" class="form-label">Lokasi</label>
                        <select id="location_code" name="location_code" class="select2 form-select form-select-lg">
                        </select>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label for="select2Basic" class="form-label">Sub Lokasi</label>
                        <select id="code_sublocation" name="code_sublocation" class="select2 form-select form-select-lg">
                        </select>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label for="select2Basic" class="form-label">Jenis Barang</label>
                        <select id="type_code" name="type_code" class="select2 form-select form-select-lg">
                        </select>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label for="select2Basic" class="form-label">Detail Barang</label>
                        <select id="sequance_number" name="sequance_number" class="select2 form-select form-select-lg">
                        </select>
                        <span class="invalid-feedback"></span>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <button class="btn btn-primary" type="submit">Save</button>
                <a class="btn btn-outline-dark" href="{{ route('inventory.index') }}">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('page-script')
<script>
    $(document).ready(function() {
        ajax_submit('#inventory', function (response) {
            if (response.success) {
                location.href = baseUrl + '/inventory';
            }
        });

        $('#generate').click(function(){
            $('#inventory_number').val('UIII'+ ($('#sources_code').val() == null ? '' : $('#sources_code').val()) + ($('#location_code').val() == null ? '' : $('#location_code').val()) +  ($('#code_sublocation').val() == null ? '' : $('#code_sublocation').val()) +  ($('#type_code').val() == null ? '' : $('#type_code').val()) +  ($('#sequance_number').val() == null ? '' : $('#sequance_number').val() ) +  $("#acquisition_date").val().substring(2,4));
        });

            // sumber perolehan barang
            $("#sources_code").select2({
                placeholder: "Pilih Sumber Perolehan",
                allowClear: true,
                width: '100%',
                ajax: {
                    url: apiUrl + "/sourceincome?get_all=true",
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
                                    text: item.sources_name,
                                    id: item.sources_code
                                }
                            }),
                        };
                    },
                    cache: true
                },
            });

            // lokasi barang
            $("#location_code").select2({
                placeholder: "Pilih Lokasi Barang",
                allowClear: true,
                width: '100%',
                ajax: {
                    url: apiUrl + "/location?get_all=true",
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
                                    text: item.location_name,
                                    id: item.location_code
                                }
                            }),
                        };
                    },
                    cache: true
                },
            });

            // sub lokasi barang
            $("#code_sublocation").select2({
                placeholder: "Pilih Sub-Lokasi Barang",
                allowClear: true,
                width: '100%',
                ajax: {
                    url: apiUrl + "/sub-location?get_all=true",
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
                                    text: item.name_sublocation,
                                    id: item.code_sublocation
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
                width: '100%',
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

            // Detail Barang
            $("#sequance_number").select2({
                placeholder: "Pilih Detail Barang",
                allowClear: true,
                width: '100%',
                ajax: {
                    url: apiUrl + "/itemdetail?get_all=true",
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
                                    text: item.detail_name,
                                    id: item.sequance_number
                                }
                            }),
                        };
                    },
                    cache: true
                },
            });

            // tahun perolehan
            $("#year_code").select2({
                placeholder: "Pilih Tahun perolehan",
                allowClear: true,
                width: '100%',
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

        /* Dengan Rupiah */
        var idr = document.getElementById('acquisition_value');
        idr.addEventListener('keyup', function(e)
        {
            idr.value = formatRupiah(this.value, 'Rp. ');
        });

        /* Fungsi */
        function formatRupiah(angka, prefix)
        {
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
                split    = number_string.split(','),
                sisa     = split[0].length % 3,
                rupiah     = split[0].substr(0, sisa),
                ribuan     = split[0].substr(sisa).match(/\d{3}/gi);
                
            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
        }
</script>
@endsection
