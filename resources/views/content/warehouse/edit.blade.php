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
    <link rel="stylesheet" href="{{asset('assets/vendor/css/pages/ui-carousel.css')}}" />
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

        .swiper-slide {
      position: relative;
        }

        .hover-button {
            display: none;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: red;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            color: white;
            font-size: 24px;
            justify-content: center;
            align-items: center;
            cursor: pointer;
        }

        .swiper-slide:hover .hover-button {
            display: flex;
        }
    </style>

@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
            ajax_submit('#warehouse', (response) => location.reload());

            ajax_remove('.hover-button', (response) => location.reload());

            //qurtal barang
            $('#quartal_code').select2(data_select2({
                placeholder: 'Pilih Quartal',
                url: apiUrl + '/quartal',
                callback: (response) => response.data.map(function(item) {
                    return {
                        id: item.quartal_code,
                        text: item.quartal_name,
                    }
                })
            }));

            // satuan barang
            $('#unit_id').select2(data_select2({
                placeholder: 'Pilih Satuan Barang',
                url: apiUrl + '/units',
                callback: (response) => response.data.map(function(item) {
                    return {
                        id: item.id,
                        text: item.unit_name,
                    }
                })
            }));

            $('#categoryWarehouse').select2(data_select2({
                placeholder: 'Select',
                url: apiUrl + '/code-item?filters[class]=1',
                callback: (response) => response.data.map(function(item) {
                    return {
                        id: item.generate_code,
                        text: item.name + ' - ' + item.generate_code,
                    }
                })
            }));

            $('#sourceIncomeWarehouse').select2(data_select2({
              placeholder: 'Select',
              url: apiUrl + '/sourceincome',
              callback: (response) => response.data.map(function(item) {
                  return {
                      id: item.id,
                      text: item.sources_name,
                  }
                })
            }));

            // tahun quartal
            $('#year').select2(data_select2({
                placeholder: 'Pilih Tahun',
                url: apiUrl + '/year',
                callback: (response) => response.data.map(function(item) {
                    return {
                        id: item.year_code,
                        text: item.year_name,
                    }
                })
            }));

            // Code
            $('#warehouse_code_id').select2(data_select2({
                placeholder: 'Pilih Kode Barang',
                url: apiUrl + '/warehouse-code',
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
                                    <div class="mb-2">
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
<div class="card mb-3">
    <div class="card-body">
        <form id="warehouse" action="{{ api_url('/warehouse/'.$warehouse->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('post')
            <div class="row">
              <div class="col">
                <div class="mb-2">
                    <label class="form-label">Nama Barang <span style="color: red;">*</span></label></label>
                    <input type="text" class="form-control" id="product_name" name="product_name"
                        value="{{ $warehouse->product_name }}">
                    <span class="invalid-feedback"></span>
                </div>
                <div class="mb-2">
                    <label class="form-label">Stock Barang <span style="color: red;">*</span></label></label>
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
                <div class="mb-2">
                  <label for="select2Basic" class="form-label">Harga Satuan</label>
                  <input type="number" class="form-control" name="hps">
                  <span class="invalid-feedback"></span>
                </div>
                <div class="mb-2">
                  <label class="form-label">Tanggal Pembelian <span style="color: red;">*</span></label>
                  <input class="form-control" type="date" id="acquisition_date" name="acquisition_date" value="{{ $warehouse->acquisition_date }}">
                  <span class="invalid-feedback"></span>
                </div>
                <div class="mb-2">
                  <label class="form-label">Upload Gambar</label>
                  <input class="form-control" type="file" name="images[]" id="imageWarehouse" multiple>
                  <span class="invalid-feedback"></span>
                </div>
                <div class="mb-2">
                  <label class="form-label">Images</label>
                  @if ($warehouse->images)
                  <div class="swiper-container" id="swiper-3d-coverflow-effect" style="background-color: white;">
                    <div class="swiper-wrapper">
                        @foreach ($warehouse->images as $image)
                        <div class="swiper-slide" style="background-color: white; position: relative;">
                          <img src="{{ minio_url($image->name) }}" alt="{{ $image->name }}" style="width: 100%; height: auto;">
                          <button class="hover-button" data-url="{{ api_url('/warehouse-image/'.$image->id) }}" type="button">
                              <i class="fas fa-times"></i>
                          </button>
                        </div>
                        @endforeach
                      </div>
                    <div class="swiper-pagination"></div>
                  </div>
                  @else
                  <p>No Image</p>
                  @endif
                </div>
              </div>
              <div class="col">
                <div class="mb-2">
                  <label for="categoryWarehouse" class="form-label">Category <span class="text-danger">*</span></label>
                  <select class="form-select" name="item_code" id="categoryWarehouse">
                    @if ($warehouse->item_code)
                    <option value="{{ $warehouse->item_code->generate_code }}" selected>{{ $warehouse->item_code->name }}</option>
                    @endif
                  </select>
                </div>
                <div class="mb-2">
                  <label for="sourceIncomeWarehouse" class="form-label">Source Income <span class="text-danger">*</span></label>
                  <select class="form-select" name="source_id" id="sourceIncomeWarehouse">
                    @if ($warehouse->source_id)
                    <option value="{{ $warehouse->source_id }}" selected>{{ $warehouse->source_income->sources_name }}</option>
                    @endif
                  </select>
                </div>
                <div class="mb-2">
                    <label for="select2Basic" class="form-label">Quartal <span style="color: red;">*</span></label></label>
                    <select id="quartal_code" name="quartal_code" class="select2 form-select">
                        @if ($warehouse->quartal_code)
                            <option value="{{ $warehouse->quartal_code }}">{{ $warehouse->quartal->quartal_name }}
                            </option>
                        @endif
                    </select>
                    <span class="invalid-feedback"></span>
                </div>
                <div class="mb-2">
                    <label for="select2Basic" class="form-label">Tahun <span style="color: red;">*</span></label></label>
                    <select id="year" name="year_code" class="select2 form-select">
                        @if ($warehouse->year_code)
                            <option value="{{ $warehouse->year_code }}">{{ $warehouse->year->year_name }}
                            </option>
                        @endif
                    </select>
                    <span class="invalid-feedback"></span>
                </div>
                <div class="mb-2">
                    <label class="form-label">Status <span style="color: red;">*</span></label>
                    <select class="form-control" name="status" id="status">
                        <option value="0" {{ $warehouse->status == 0 ? 'selected' : '' }}>Tidak Aktif
                        </option>
                        <option value="1" {{ $warehouse->status == 1 ? 'selected' : '' }}>Aktif</option>
                    </select>
                    <span class="invalid-feedback"></span>
                </div>
                <div class="mb-2">
                  <label class="form-label">Detail Barang</label>
                  <textarea class="form-control" id="product_detail" name="product_detail" rows="3">{!! $warehouse->product_detail !!}</textarea>
                </div>
              </div>
            </div>
            <div class="mt-4 d-flex justify-content-lg-between">
              <div>
                <a class="btn btn-secondary" href="{{ route('warehouse.show', $warehouse->id) }}">Kartu Barang</a>
              </div>
              <div>
                <button class="btn btn-warning" type="submit">Update</button>
                <a class="btn btn-outline-dark" href="{{ route('warehouse.index') }}">Back</a>
              </div>
          </div>
        </form>
        <div>
          <ul class="nav nav-tabs tabs-line" role="tablist">
            <li class="nav-item">
                <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#history-asset">Stock History</button>
            </li>
          </ul>
          <div class="tab-content px-0">
            <div class="tab-pane fade show active" id="history-asset" role="tabpanel">
              <div class="d-flex justify-content-between align-items-baseline">
                <h5>Stock History</h5>
                <button class="btn btn-primary" id="add-stock"><i class="fas fa-plus"></i></button>
              </div>
              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Quartal</th>
                      <th>Year</th>
                      <th>Stock</th>
                      <th>Stock In</th>
                      <th>Stock Out</th>
                      <th>Remaining Stock</th>
                      <th>Price</th>
                      <th>Price Total</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($warehouse->stocks as $stock)
                    <tr>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                    </tr>
                    @empty
                    <tr>
                      <td class="text-center" colspan="11">No Stock Data</td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
    </div>
</div>
@endsection
