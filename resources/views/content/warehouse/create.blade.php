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
    <script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
          $.each($('.thousand'), function(i, e){
              new Cleave(e, {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
              });
            });

            ajax_submit('#warehouse', function(response) {
              console.log('id=' ,response);
                if (response.success) {
                    Swal.fire({
                      title: 'Success',
                      text: 'Do you want to edit this item?',
                      icon: 'success',
                      showCancelButton: true,
                      confirmButtonText: 'Yes',
                      cancelButtonText: 'No'
                    }).then((result) => {
                      if (result.isConfirmed) {
                      window.location.href = baseUrl + '/warehouse/' + response.data.id + '/edit';
                      } else {
                      window.location.href = baseUrl + '/warehouse';
                      }
                    });
                }
            });

            $('#categoryWarehouse').select2(data_select2({
                placeholder: 'Select',
                url: "{{ config('api.lms') }}" + '/code-item?filters[class]=1',
                callback: (response) => response.data.map(function(item) {
                    return {
                        id: item.generate_code,
                        text: item.name + ' - ' + item.generate_code,
                    }
                })
            }));

            $('#sourceIncomeWarehouse').select2(data_select2({
              placeholder: 'Select',
              url: "{{ config('api.lms') }}" + '/sourceincome',
              callback: (response) => response.data.map(function(item) {
                  return {
                      id: item.id,
                      text: item.sources_name,
                  }
                })
            }));

            //qurtal barang
            // $('#quartal_code').select2(data_select2({
            //     placeholder: 'Pilih Quartal',
            //     url: "{{ config('api.lms') }}" + '/quartal',
            //     callback: (response) => response.data.map(function(item) {
            //         return {
            //             id: item.quartal_code,
            //             text: item.quartal_name,
            //         }
            //     })
            // }));

            // tipe barang
            $('#type_code').select2(data_select2({
                placeholder: 'Pilih Tipe Barang',
                url: "{{ config('api.lms') }}" + '/itemgroup',
                callback: (response) => response.data.map(function(item) {
                    return {
                        id: item.type_code,
                        text: item.type_name,
                    }
                })
            }));

            // satuan barang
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

            // tahun quartal
            // $('#year').select2(data_select2({
            //     placeholder: 'Pilih Tahun',
            //     url: "{{ config('api.lms') }}" + '/year',
            //     callback: (response) => response.data.map(function(item) {
            //         return {
            //             id: item.year_code,
            //             text: item.year_name,
            //         }
            //     })
            // }));

            // Code
            $('#warehouse_code_id').select2(data_select2({
                placeholder: 'Pilih Kode',
                url: "{{ config('api.lms') }}" + '/warehouse-code',
                callback: (response) => response.data.map(function(item) {
                    return {
                        id: item.id,
                        text: item.code + '-' + item.name,
                    }
                })
            }));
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
            <form id="warehouse" action="{{ api_url('lms','/warehouse') }}" method="post">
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
                            <label class="form-label">Satuan Barang <span style="color: red;">*</span></label></label>
                            <div class="row">
                                {{-- <div class="col">
                                    <input type="number" class="form-control" id="quantity" name="quantity">
                                </div> --}}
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
                          <input type="text" class="form-control thousand" name="acquisition_value">
                          <span class="invalid-feedback"></span>
                        </div> --}}
                        <div class="mb-1">
                          <label class="form-label">Tanggal Pembelian <span style="color: red;">*</span></label>
                          <input class="form-control" type="date" id="acquisition_date" name="acquisition_date">
                          <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Detail Barang <span style="color: red;">*</span></label>
                            <textarea class="form-control" id="product_detail" name="product_detail" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="col">
                      <div class="mb-2">
                        <label for="categoryWarehouse" class="form-label">Category <span class="text-danger">*</span></label>
                        <select class="form-select" name="item_code" id="categoryWarehouse"></select>
                      </div>
                      <div class="mb-2">
                        <label for="sourceIncomeWarehouse" class="form-label">Source Income <span class="text-danger">*</span></label>
                        <select class="form-select" name="source_id" id="sourceIncomeWarehouse"></select>
                      </div>
                      {{-- <div class="mb-1">
                          <label for="select2Basic" class="form-label">Quartal <span style="color: red;">*</span></label></label>
                          <select id="quartal_code" name="quartal_code" class="select2 form-select"></select>
                          <span class="invalid-feedback"></span>
                      </div>
                      <div class="mb-1">
                          <label for="select2Basic" class="form-label">Tahun <span style="color: red;">*</span></label></label>
                          <select id="year" name="year_code" class="select2 form-select"></select>
                          <span class="invalid-feedback"></span>
                      </div> --}}
                      <div class="mb-1">
                          <label class="form-label">Status <span style="color: red;">*</span></label>
                          <select class="form-control" name="status" id="status">
                            <option value="1">Aktif</option>
                              <option value="0">Tidak Aktif</option>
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
