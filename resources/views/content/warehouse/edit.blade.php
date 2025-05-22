@extends('layouts/layoutMaster')

@section('title', 'Warehouse - Edit')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/swiper/swiper.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{asset('assets/vendor/libs/swiper/swiper.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/ui-carousel.css')}}" />
<style>
.swiper-slide {
  position: relative;
  width: 100%; /* Atur ukuran slide sesuai kebutuhan */
  height: 300px; /* Sesuaikan dengan tinggi gambar */
  background-size: cover;
  background-position: center;
}

.close-btn {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%); /* Menjaga tombol X tetap berada di tengah */
  padding: 10px;
  display: none; /* Sembunyikan tombol X secara default */
}

.swiper-slide:hover .close-btn {
  display: block; /* Tampilkan tombol X saat hover */
}

.close-btn i {
  color: white;
  font-size: 20px;
}
</style>
@endsection

@section('page-script')
<script src="{{asset('assets/js/ui-carousel.js')}}"></script>
    <script>
      $(document).ready(function() {
        const today = new Date().toISOString().split('T')[0];
        $('#restock_date').attr('max', today);

        $.each($('.thousand'), function(i, e){
          new Cleave(e, {
            numeral: true,
            numeralThousandsGroupStyle: 'thousand'
          });
        });

          ajax_submit('#warehouse', (response) => location.reload());
          ajax_submit('#warehouse-image', (response) => location.reload());
          ajax_submit('#warehouseStock', (response) => location.reload());

          ajax_remove('.remove-image', (response) => location.reload());
          ajax_remove('.delete-stock', (response) => location.reload());

          $('#add-image').click(function() {
              $('#imageModal').modal('show');
          });

          $('#add-stock').click(function() {
              $('#stockModal').find('.modal-title').text('Tambah Stock');
              $('#stockModal').modal('show');
          });

          $('.edit-stock').click(function(){
              loading();
              const id = $(this).data('id');
              $.ajax({
                  url: apiUrl + '/stock-history/' + id,
                  type: 'GET',
                  success: function(response) {
                    Swal.close();
                    $('#stockModal').find('.modal-title').text('Edit Stock');
                    $('#stockModal').modal('show');
                    const data = response.data;
                    $('#stockId').val(data.id);
                    $('#stockModal input[name="restock_date"]').val(data.restock_date);
                    $('#stockModal select[name="quartal"]').val(data.quartal);
                    $('#stockModal select[name="year"]').val(data.year);
                    $('#stockModal input[name="quantity"]').val(data.quantity);
                    $('#stockModal input[name="price"]').val(data.price);
                  }
              });
          });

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

          $('#restock_date').change(function() {
              const restockDate = $(this).val();
              if (!restockDate) return;
              const date = new Date(restockDate);
              const month = date.getMonth() + 1; // Bulan dimulai dari 0
              const year = date.getFullYear();

              let quartal = 1;
              if (month >= 1 && month <= 3) quartal = 1;
              else if (month >= 4 && month <= 6) quartal = 2;
              else if (month >= 7 && month <= 9) quartal = 3;
              else if (month >= 10 && month <= 12) quartal = 4;

              $('#quartal').val(quartal);
              $('#year').val(year);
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
    <form id="warehouse" action="{{ api_url('/warehouse/'.$warehouse->id) }}" method="post">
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
              <label class="form-label">Satuan Barang <span style="color: red;">*</span></label></label>
              <div class="row">
                  {{-- <div class="col">
                      <input type="number" class="form-control" id="quantity" name="quantity"
                          value="{{ $warehouse->quantity }}">
                  </div> --}}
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
            <label class="form-label">Tanggal Pembelian <span style="color: red;">*</span></label>
            <input class="form-control" type="date" id="acquisition_date" name="acquisition_date" value="{{ $warehouse->acquisition_date ? date('Y-m-d', strtotime($warehouse->acquisition_date)) : '' }}">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label">Detail Barang</label>
            <textarea class="form-control" id="product_detail" name="product_detail" rows="3">{!! $warehouse->product_detail !!}</textarea>
          </div>
          {{-- <div class="mb-2">
            <label for="select2Basic" class="form-label">Harga Satuan</label>
            <input type="text" name="acquisition_value" id="acquisition_value" class="form-control thousand" value="{{ $warehouse->acquisition_value }}">
            <span class="invalid-feedback"></span>
          </div> --}}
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
          {{-- <div class="mb-2">
              <label for="select2Basic" class="form-label">Quartal <span style="color: red;">*</span></label></label>
              <select id="quartal_code" name="quartal_code" class="select2 form-select">
                  @if ($warehouse->quartal_code)
                      <option value="{{ $warehouse->quartal_code }}">{{ $warehouse->quartal->quartal_name }}
                      </option>
                  @endif
              </select>
              <span class="invalid-feedback"></span>
          </div> --}}
          {{-- <div class="mb-2">
              <label for="select2Basic" class="form-label">Tahun <span style="color: red;">*</span></label></label>
              <select id="year" name="year_code" class="select2 form-select">
                  @if ($warehouse->year_code)
                      <option value="{{ $warehouse->year_code }}">{{ $warehouse->year->year_name }}
                      </option>
                  @endif
              </select>
              <span class="invalid-feedback"></span>
          </div> --}}
          <div class="mb-2">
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
      <div class="mt-4 d-flex justify-content-lg-between">
        <div>
          <a class="btn btn-secondary {{ $warehouse->no_inventory == null ? 'disabled' : '' }}" href="{{ route('warehouse.show', $warehouse->id) }}">Kartu Barang</a>
        </div>
        <div>
          <button class="btn btn-warning" type="submit">Update</button>
          <a class="btn btn-outline-dark" href="{{ route('warehouse.index') }}">Back</a>
        </div>
      </div>
    </form>
    <ul class="nav nav-tabs tabs-line" role="tablist">
      <li class="nav-item">
        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#warehouse-gallery" aria-controls="warehouse-gallery" aria-selected="true">Gallery</button>
      </li>
      <li class="nav-item">
        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#warehouse-stock" aria-controls="warehouse-stock" aria-selected="false">Stock Opname</button>
      </li>
    </ul>
    <div class="tab-content">
      <div class="tab-pane fade show active" id="warehouse-gallery" role="tabpanel">
        <div class="d-flex justify-content-between align-items-baseline">
          <h5>Gallery</h5>
          <button class="btn btn-primary" id="add-image"><i class="fas fa-plus"></i></button>
        </div>
        @if ($warehouse->images)
          <div class="swiper-container" id="swiper-3d-coverflow-effect">
            <div class="swiper-wrapper">
              @foreach ($warehouse->images as $image)
              <div class="swiper-slide" style="background-image:url({{ $image->name }})">
                <button class="btn close-btn remove-image" data-url="{{ api_url('/warehouse-image/'.$image->id) }}">
                  <i class="fa-solid fa-circle-xmark"></i>
                </button>
              </div>
              @endforeach
            </div>
            <div class="swiper-pagination"></div>
          </div>
          @else
          <div class="text-center">
            <h5 class="mt-3 text-center">No Image Data</h5>
          </div>
          @endif
      </div>
      <div class="tab-pane fade" id="warehouse-stock" role="tabpanel">
        <div class="d-flex justify-content-between align-items-baseline">
          <h5>Stock Opname</h5>
          <button class="btn btn-primary" id="add-stock"><i class="fas fa-plus"></i></button>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr class="text-center">
                <th>Tanggal Restock</th>
                <th>Quartal</th>
                <th>Tahun</th>
                <th>Restock</th>
                <th>Stock Tersedia</th>
                <th>Harga Satuan</th>
                <th>Total Harga</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @php
                $total_stock = 0;
                $total_price = 0;
                $total_price_total = 0;
              @endphp
              @forelse ($warehouse->warehouse_batches as $item)
              @php
                  $total_stock += $item->remaining_quantity;
                  $total_price_total += $item->total_price;
              @endphp
              <tr>
                <td class="text-center">{{ date('d M Y', strtotime($item->restock_date)) }}</td>
                <td class="text-center">Q{{ $item->quartal }}</td>
                <td class="text-center">{{ $item->year }}</td>
                <td class="text-end">{{ $item->quantity }}</td>
                <td class="text-end">{{ $item->remaining_quantity }}</td>
                <td class="text-end">{{ number_format($item->price,0,',','.') }}</td>
                <td class="text-end">{{ number_format($item->total_price,0,',','.') }}</td>
                <td>
                  <button class="btn edit-stock" data-id="{{ $item->id }}">
                    <i class="text-warning fa-solid fa-pen m-0"></i>
                  </button>
                  <button type="button" class="btn delete-stock" data-url="{{ api_url('/stock-history/'.$item->id) }}">
                    <i class="text-danger fa-solid fa-trash m-0"></i>
                  </button>
                </td>
              </tr>
              @empty
              <tr>
                <td class="text-center" colspan="11">Stock Kosong</td>
              </tr>
              @endforelse
            </tbody>
            <thead>
              <tr class="fw-bold">
                <td colspan="4">Stock Tersedia</td>
                <td class="text-end">{{ $total_stock }}</td>
                <td colspan="2" class="text-end">{{ number_format($total_price_total,0,',','.') }}</td>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="warehouse-image" action="{{ api_url('/warehouse-image') }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('post')
        <div class="modal-body">
          <div class="text-center">
              <h3>Add Image</h3>
          </div>
          <input type="text" value="{{ $warehouse->id }}" name="id_warehouse" hidden>
          <div class="mb-1">
              <label class="form-label">Upload Image</label>
              <input class="form-control" type="file" name="name" id="name" accept="image/jpeg, image/png, image/jpg">
              <span class="invalid-feedback"></span>
          </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" id="button" type="submit">Save</button>
            <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="stockModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="warehouseStock" action="{{ api_url('/stock-history') }}" method="post">
        @csrf
        @method('post')
        <div class="modal-body">
          <input type="text" value="{{ $warehouse->id }}" name="warehouse_id" hidden>
          <input type="text" name="id" id="stockId" hidden>
          <div class="mb-2">
            <label class="form-label">Tahun <span style="color: red;">*</span></label>
            <input type="date" class="form-control" name="restock_date" id="restock_date" >
            <span class="invalid-feedback"></span>
          </div>
          <input type="text" name="quartal" id="quartal" hidden>
          <input type="text" name="year" id="year" hidden>
          {{-- <div class="mb-2">
            <label class="form-label">Quartal <span style="color: red;">*</span></label>
            <select name="quartal" class="form-select">
              <option value="1">Q1</option>
              <option value="2">Q2</option>
              <option value="3">Q3</option>
              <option value="4">Q4</option>
            </select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label">Tahun <span style="color: red;">*</span></label>
            <select id="yearSelect" name="year" class="select2 form-select"></select>
            <span class="invalid-feedback"></span>
          </div> --}}
          <div class="mb-1">
              <label class="form-label">Quantity</label>
              <input type="number" class="form-control" name="quantity">
              <span class="invalid-feedback"></span>
          </div>
          <div class="mb-1">
            <label class="form-label">Harga</label>
            <input type="text" class="form-control thousand" name="price">
            <span class="invalid-feedback"></span>
          </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" id="button" type="submit">Save</button>
            <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
