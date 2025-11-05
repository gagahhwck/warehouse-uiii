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
              $('#stockId').val('');
              $('#restockDateData').val('');
              $('#quartalData').val('');
              $('#yearData').val('');
              $('#quantityData').val('');
              $('#priceData').val('')
          });

          $('.edit-stock').click(function(){
              loading();
              const id = $(this).data('id');
              $.ajax({
                  url: "{{ config('api.lms') }}" + '/stock-history/' + id,
                  type: 'GET',
                  success: function(response) {
                    Swal.close();
                    const data = response.data;
                    console.log(data);
                    if (data.invoice_batches.length > 0) {
                      $('#quantityData').attr('readonly', true);
                    } else {
                      $('#quantityData').attr('readonly', false);
                    }
                    $('#stockModal').find('.modal-title').text('Edit Stock');
                    $('#stockModal').modal('show');
                    $('#stockId').val(data.id);
                    $('#restockDateData').val(data.restock_date);
                    $('#quartalData').val(data.quartal);
                    $('#yearData').val(data.year);
                    $('#quantityData').val(data.quantity);
                    $('#priceData').val(data.price);
                  }
              });
          });

          $('.show-stock').click(function(){
            loading();
            $.ajax({
              url: "{{ config('api.lms') }}" + '/stock-history/' + $(this).data('id'),
              type: 'GET',
              success: function(res){
                Swal.close();
                let data = res.data;
                $("#batchTransactionModal").find('.modal-title').text('Batch Transaction');
                $('#batchTransactionModal').modal('show');
                $('#resultBatch').html('');
                if (data.invoice_batches.length > 0) {
                  data.invoice_batches.forEach(function(item) {
                    console.log(item);
                    $('#resultBatch').append(`
                      <tr>
                        <td><a href="${baseUrl}/order/${item.invoice_detail.invoice.invoice_number}/edit">${item.invoice_detail.invoice.invoice_number}</a></td>
                        <td class="text-end">${item.quantity_used}</td>
                      </tr>
                    `);
                  });
                } else {
                  $('#resultBatch').append(`
                    <tr>
                      <td colspan="2" class="text-center">No Batch Transaction</td>
                    </tr>
                  `);
                }
              },
              error: function(res){

              }
            });
          });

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

          // Code
          $('#warehouse_code_id').select2(data_select2({
              placeholder: 'Pilih Kode Barang',
              url: "{{ config('api.lms') }}" + '/warehouse-code',
              callback: (response) => response.data.map(function(item) {
                  return {
                      id: item.id,
                      text: item.code + '-' + item.name,
                  }
              })
          }));

          $('#restockDateData').change(function() {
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

              $('#quartalData').val(quartal);
              $('#yearData').val(year);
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
    <form id="warehouse" action="{{ api_url('lms','/warehouse/'.$warehouse->id) }}" method="post">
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
                <button class="btn close-btn remove-image" data-url="{{ api_url('lms','/warehouse-image/'.$image->id) }}">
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
                  <button class="btn px-2 edit-stock" data-id="{{ $item->id }}">
                    <i class="text-warning fa-solid fa-pen m-0"></i>
                  </button>
                  <button class="btn px-0 show-stock" data-id="{{ $item->id }}">
                    <i class="text-primary fa-solid fa-info-circle m-0"></i>
                  </button>
                  <button type="button" class="btn px-2 delete-stock" data-url="{{ api_url('lms','/stock-history/'.$item->id) }}">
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
                <td></td>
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
      <form id="warehouse-image" action="{{ api_url('lms','/warehouse-image') }}" method="post" enctype="multipart/form-data">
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
      <form id="warehouseStock" action="{{ api_url('lms','/stock-history') }}" method="post">
        @csrf
        @method('post')
        <div class="modal-body">
          <input type="text" value="{{ $warehouse->id }}" name="warehouse_id" hidden>
          <input type="text" name="id" id="stockId" hidden>
          <div class="mb-2">
            <label class="form-label">Tahun <span style="color: red;">*</span></label>
            <input type="date" class="form-control" name="restock_date" id="restockDateData" >
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label">Quartal <span style="color: red;">*</span></label>
            <input class="form-control" type="text" id="quartalData" name="quartal" readonly>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label">Tahun <span style="color: red;">*</span></label>
            <input class="form-control" type="text" id="yearData" name="year" readonly>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-1">
              <label class="form-label">Quantity</label>
              <input type="number" class="form-control" name="quantity" id="quantityData">
              <span class="invalid-feedback"></span>
          </div>
          <div class="mb-1">
            <label class="form-label">Harga</label>
            <input type="text" class="form-control thousand" name="price" id="priceData">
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

<div class="modal fade" id="batchTransactionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>No Invoice</th>
                <th>Terpakai</th>
              </tr>
            </thead>
            <tbody id="resultBatch"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
