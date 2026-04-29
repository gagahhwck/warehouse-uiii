@extends('layouts/layoutMaster')

@section('title', 'Warehouse - Edit')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/swiper/swiper.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{asset('assets/vendor/libs/swiper/swiper.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js')}}"></script>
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
`
@section('page-script')
<script src="{{asset('assets/js/ui-carousel.js')}}"></script>
    <script>
      let tableWarehouseUsed;
      let tableWarehouseStock;
      const flatpickrDateTime = document.querySelector('#acquisition_date');
      const restockDateData = document.querySelector('#restockDateData');
      const expiredAtData = document.querySelector('#expiredAtData');
      const bsDatepickerRange = $('#bs-datepicker-daterange');

      if (flatpickrDateTime) {
          flatpickrDateTime.flatpickr({
            dateFormat: 'Y-m-d'
          });
      }

      if (restockDateData) {
          restockDateData.flatpickr({
            dateFormat: 'Y-m-d'
          });
      }

      if (expiredAtData) {
          expiredAtData.flatpickr({
            dateFormat: 'Y-m-d'
          });
      }

      if (bsDatepickerRange.length) {
        bsDatepickerRange.datepicker({
          todayHighlight: true,
          orientation: isRtl ? 'auto right' : 'auto left'
        });
      }

      function loadStockData(){
        return $.ajax({
          url: "{{ config('api.lms') }}" + '/stock-opname?warehouse_id={{ $warehouse->id }}',
          type: 'GET',
          dataType: 'json',
          success: function(response) {
            const stocks = response.data;
            if (!tableWarehouseStock) {
              tableWarehouseStock = $('#warehouseStockTable').DataTable({
                data: stocks,
                columns : [
                  { 
                    data: 'restock_date',
                    className: 'text-center',
                    render: function(data, type, row, meta) {
                      const date = new Date(data);
                      const options = { year: 'numeric', month: 'short', day: 'numeric' };
                      return date.toLocaleDateString('id-ID', options);
                    }
                  },
                  { data: 'quartal', className: 'text-center', render: function(data){ return 'Q' + data; } },
                  { data: 'year', className: 'text-center' },
                  { data: 'quantity', className: 'text-end' },
                  { data: 'remaining_quantity', className: 'text-end' },
                  { data: 'price', className: 'text-end', render: $.fn.dataTable.render.number( '.', ',', 0 ) },
                  { data: 'total_price', className: 'text-end', render: $.fn.dataTable.render.number( '.', ',', 0 ) },
                  { 
                    data: 'expired_at',
                    className: 'text-center',
                    render: function(data, type, row, meta) {
                      if (!data) return '-';
                      const date = new Date(data);
                      const options = { year: 'numeric', month: 'short', day: 'numeric' };
                      return date.toLocaleDateString('id-ID', options);
                    }
                  },
                  { 
                    data: null,
                    className: 'text-center',
                    render: function(data, type, row, meta) {
                      const OnlyAdmin = '{{ hasRole("Admin Logistic") }}';
                      let deleteButton = `<button type="button" class="btn px-2 delete-stock" data-id="${data.id}" ${OnlyAdmin ? '' : 'disabled'}><i class="text-danger fa-solid fa-trash m-0"></i></button>`;
                      let editButton = `<button type="button" class="btn px-2 edit-stock" data-id="${data.id}" ${OnlyAdmin ? '' : 'disabled'}><i class="fa-solid text-warning fa-pen-to-square m-0"></i></button>`;
                      return `<div class="d-flex">` + editButton + deleteButton + `</div>`;
                    }
                  },
                ],
                order: [[0, 'desc']],
                footerCallback: function(row, data, start, end, display) {
                  let api = this.api();
                  
                  // Hitung total stock available (kolom index 4)
                  let totalStock = api
                    .column(4, { page: 'current' })
                    .data()
                    .reduce(function(a, b) {
                      return parseInt(a) + parseInt(b);
                    }, 0);
                  
                  // Hitung total price (kolom index 6)
                  let totalPrice = api
                    .column(6, { page: 'current' })
                    .data()
                    .reduce(function(a, b) {
                      return parseFloat(a) + parseFloat(b);
                    }, 0);
                  
                  // Update footer
                  $(api.column(4).footer()).html(totalStock.toLocaleString('id-ID'));
                  $(api.column(6).footer()).html(totalPrice.toLocaleString('id-ID'));
                }
              });

              $(document).on('click', '.edit-stock', function(){
                showLoading();
                const id = $(this).data('id');
                $.ajax({
                  url: "{{ config('api.lms') }}" + '/stock-history/' + id,
                  type: 'GET',
                  dataType: 'json',
                  success: function(res){
                    const dataEditBatch = res.data;
                    hideLoading();
                    $('#stockModal').modal('show');
                    $('#stockModal').find('.modal-title').text('{{ lang("Edit Stock") }}');
                    $('#stockId').val(dataEditBatch.id);
                    $('#restockDateData').val(dataEditBatch.restock_date);
                    $('#quartalData').val(dataEditBatch.quartal);
                    $('#yearData').val(dataEditBatch.year);
                    $('#quantityData').val(dataEditBatch.quantity);
                    $('#priceData').val(dataEditBatch.price);
                    $('#expiredAtData').val(dataEditBatch.expired_at);
                    $('#sourceTransactionData').val(dataEditBatch.source_transaction);
                    if (dataEditBatch.invoice_file) {
                      $('#invoiceFileData').closest('.mb-1').append(`
                        <a href="${dataEditBatch.invoice_file}" target="_blank" class="d-block mt-1">{{ lang('View Current Invoice File') }}</a>
                      `);
                    }
                    if (dataEditBatch.invoice_batches.length > 0) {
                      $('#quantityData').attr('readonly', true);
                      $('#priceData').attr('readonly', true);
                    } else {
                      $('#quantityData').attr('readonly', false);
                      $('#priceData').attr('readonly', false);
                    }
                  },
                  error: function(res){
                    hideLoading();
                    Swal.fire({
                      icon: 'error',
                      title: 'Error',
                      text: res.responseJSON.message,
                    });
                  }
                })
              });

              $(document).on('click', '.delete-stock', function(){
                let id = $(this).data('id');
                showLoading();
                $.ajax({
                  url: "{{ config('api.lms') }}" + '/stock-history/' + id,
                  type: "GET",
                  dataType: "json",
                  success: function(response){
                    hideLoading();
                    const warehouseBatch = response.data;
                    if (warehouseBatch.invoice_batches.length > 0) {
                      Swal.fire({
                        icon: 'warning',
                        title: '{{ lang("Cannot Delete") }}',
                        text: '{{ lang("This stock has been used in transactions and cannot be deleted.") }}',
                      });
                    } else {
                      Swal.fire({
                        icon: 'warning',
                        title: '{{ lang("Are you sure?") }}',
                        html: '{{ lang("You won\'t be able to revert this!") }}',
                        showCancelButton: true,
                        confirmButtonText: '{{ lang("Yes, delete it!") }}',
                        cancelButtonText: '{{ lang("Cancel") }}',
                      }).then((result) => {
                        if (result.isConfirmed) {
                          showLoading();
                          $.ajax({
                            url: "{{ config('api.lms') }}" + '/stock-history/' + warehouseBatch.id,
                            type: "DELETE",
                            dataType: "json",
                            success: function(response){
                              hideLoading();
                              Swal.fire({
                                icon: 'success',
                                title: '{{ lang("Deleted") }}',
                                text: response.message,
                              });
                              loadStockData();
                            },
                            error: function(response){
                              hideLoading();
                              Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.responseJSON.message,
                              });
                            }
                          });
                        }
                      })
                    }
                  },
                  error: function(response){
                    hideLoading();
                    Swal.fire({
                      icon: 'error',
                      title: 'Error',
                      text: response.responseJSON.message,
                    });
                  }
                });
              }); 
            } else {
              tableWarehouseStock.clear().rows.add(stocks).draw();
            }
          },
          error: function(response){
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: response.responseJSON.message,
            });
          }
        })
      }

      function loadWarehouseUsedData(){
        return $.ajax({
          url: "{{ config('api.lms') }}" + '/warehouse-used?warehouse_id={{ $warehouse->id }}',
          type: 'GET',
          dataType: 'json',
          success: function(response) {
            const used = response.data.data;
            if (!tableWarehouseUsed) {
              tableWarehouseUsed = $('#warehouseUsedTable').DataTable({
                data: used,
                columns: [
                  { 
                    data: 'invoice_detail.invoice.invoice_number',
                    className: 'px-2',
                    render: function(data, type, row, meta) {
                      const invoicePdf = row.invoice_detail.invoice.pdf ? row.invoice_detail.invoice.pdf : '#';
                      const orderEditUrl = "{{ route('order.edit', ':order') }}".replace(':order', data);
                      if (invoicePdf !== '#') {
                        return `<a href="${invoicePdf}" data-fancybox>${data}</a>`;
                      } else {
                        return `<a href="${orderEditUrl}" target="_blank">${data}</a>`;
                      }
                    }
                  },
                  { 
                    data: 'batch.quartal',
                    className: 'text-center',
                    render: function(data, type, row, meta) {
                      return 'Q' + data;
                    } 
                  },
                  { 
                    data: 'batch.year',
                    className: 'text-center'
                  },
                  { 
                    data: 'quantity_used',
                    className: 'text-end'
                  },
                  { 
                    data: null,
                    className: 'text-wrap',
                    render: function(data, type, row, meta) {
                      const user = data.invoice_detail.invoice.user && data.invoice_detail.invoice.user.mapping_employee_user ? data.invoice_detail.invoice.user.mapping_employee_user.employee.fullname : (data.invoice_detail.invoice.user ? data.invoice_detail.invoice.user.name : '{{ lang("No User") }}');
                      const position = data.invoice_detail.invoice.user && data.invoice_detail.invoice.user.mapping_employee_user ? data.invoice_detail.invoice.user.mapping_employee_user.employee.position_history.position.detail_name : '{{ lang("No Position") }}';
                      return user + (position ? '<br><small class="text-muted">' + position + '</small>' : '');
                    } 
                  },
                  { 
                    data: 'created_at',
                    className: 'text-center',
                    render: function(data, type, row, meta) {
                      const date = new Date(data);
                      const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
                      return date.toLocaleDateString('id-ID', options);
                    }
                  },
                ],
                order: [[5, 'desc']],
                columnDefs: [
                  { width: '15%', targets: 0 },
                  { width: '8%', targets: 1 }, 
                  { width: '8%', targets: 2 }, 
                  { width: '10%', targets: 3 },
                  { width: '35%', targets: 4 },
                  { width: '15%', targets: 5 },
                ],
                autoWidth: false,
                responsive: true,
                footerCallback: function (row, data, start, end, display) {
                    let api = this.api();

                    // Helper untuk convert string ke number
                    let intVal = function (i) {
                        return typeof i === 'string'
                            ? i.replace(/[\.,]/g, '') * 1
                            : typeof i === 'number'
                            ? i
                            : 0;
                    };

                    // Total semua data (tidak hanya page)
                    let total = api
                        .column(3)
                        .data()
                        .reduce(function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    // Total hanya halaman aktif
                    let pageTotal = api
                        .column(3, { page: 'current' })
                        .data()
                        .reduce(function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    // Update footer
                    $(api.column(3).footer()).html(
                      ' <span class="fw-bold">(' + total + ' total)</span>'
                    );
                }
              });
            } else {
              tableWarehouseUsed.clear().rows.add(data).draw();
            }
          },
          error: function(response){
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: response.responseJSON.message,
            });
          }
        });
      } 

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
          ajax_submit('#warehouseStock', (response) => {
              $('#stockModal').modal('hide');
              loadStockData();
          });

          ajax_remove('.remove-image', (response) => location.reload());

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
              $('#priceData').val('');
              $('#expiredAtData').val('');
              $('#sourceProcurementData').val('');
              $('#invoiceFileData').closest('.mb-1').find('a').remove();
              $('#invoiceFileData').val('');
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

          // Load data secara paralel
          showLoading();
          Promise.allSettled([
            loadWarehouseUsedData(),
            loadStockData()
          ]).finally(() => {
            hideLoading();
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
              <label class="form-label">{{ lang('Product Name') }} <span style="color: red;">*</span></label></label>
              <input type="text" class="form-control" id="product_name" name="product_name"
                  value="{{ $warehouse->product_name }}" {{ !hasRole('Admin Logistic') ? 'readonly' : '' }}>
              <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
              <label class="form-label">{{ lang('Unit') }} <span style="color: red;">*</span></label></label>
              <div class="row">
                  <div class="col">
                      <select id="unit_id" name="unit_id" class="select2 form-select" {{ !hasRole('Admin Logistic') ? 'disabled' : '' }}>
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
            <label class="form-label">{{ lang('Acquisition Date') }} <span style="color: red;">*</span></label>
            <input class="form-control" type="date" id="acquisition_date" name="acquisition_date" value="{{ $warehouse->acquisition_date ? date('Y-m-d', strtotime($warehouse->acquisition_date)) : '' }}" {{ !hasRole('Admin Logistic') ? 'disabled' : '' }}>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Product Detail') }}</label>
            <textarea class="form-control" id="product_detail" name="product_detail" rows="3" {{ !hasRole('Admin Logistic') ? 'readonly' : '' }}>{!! $warehouse->product_detail !!}</textarea>
          </div>
        </div>
        <div class="col">
          <div class="mb-2">
            <label for="categoryWarehouse" class="form-label">{{ lang('Category') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="item_code" id="categoryWarehouse" {{ !hasRole('Admin Logistic') ? 'disabled' : '' }}>
              @if ($warehouse->category)
              <option value="{{ $warehouse->category->generate_code }}" selected>{{ $warehouse->category->name }}</option>
              @endif
            </select>
          </div>
          <div class="mb-2">
            <label for="sourceIncomeWarehouse" class="form-label">{{ lang('Source Income') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="source_id" id="sourceIncomeWarehouse" {{ !hasRole('Admin Logistic') ? 'disabled' : '' }}>
              @if ($warehouse->source_id)
              <option value="{{ $warehouse->source_id }}" selected>{{ $warehouse->source_income->sources_name }}</option>
              @endif
            </select>
          </div>
          <div class="mb-2">
              <label class="form-label">{{ lang('Status') }} <span style="color: red;">*</span></label>
              <select class="form-control" name="status" id="status" {{ !hasRole('Admin Logistic') ? 'disabled' : '' }}>
                  <option value="0" {{ $warehouse->status == 0 ? 'selected' : '' }}>{{ lang('Inactive') }}
                  </option>
                  <option value="1" {{ $warehouse->status == 1 ? 'selected' : '' }}>{{ lang('Active') }}</option>
              </select>
              <span class="invalid-feedback"></span>
          </div>
        </div>
      </div>
      <div class="mt-4 d-flex text-end">
        <div>
          <button class="btn btn-warning" type="submit" {{ !hasRole('Admin Logistic') ? 'disabled' : '' }}>{{ lang('Update') }}</button>
          <a class="btn btn-outline-dark" href="{{ route('warehouse.index') }}">{{ lang('Back') }}</a>
        </div>
      </div>
    </form>
    <ul class="nav nav-tabs tabs-line" role="tablist">
      <li class="nav-item">
        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#warehouse-gallery" aria-controls="warehouse-gallery" aria-selected="true">{{ lang('Gallery') }}</button>
      </li>
      <li class="nav-item">
        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#stock-opname" aria-controls="stock-opname" aria-selected="false">{{ lang('Stock Opname') }}</button>
      </li>
      <li class="nav-item">
        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#warehouse-used" aria-controls="warehouse-used" aria-selected="false">{{ lang('Product Used') }}</button>
      </li>
    </ul>
    <div class="tab-content">
      <div class="tab-pane fade show active" id="warehouse-gallery" role="tabpanel">
        <div class="d-flex justify-content-between align-items-baseline">
          <h5>{{ lang('Gallery') }}</h5>
          <button class="btn btn-maritime" id="add-image" {{ !hasRole('Admin Logistic') ? 'disabled' : '' }}><i class="fas fa-plus"></i></button>
        </div>
        @if ($warehouse->images)
          <div class="swiper-container" id="swiper-3d-coverflow-effect">
            <div class="swiper-wrapper">
              @foreach ($warehouse->images as $image)
              <div class="swiper-slide" style="background-image:url({{ $image->name }})">
                <button class="btn close-btn remove-image {{ !hasRole('Admin Logistic') ? 'd-none' : '' }}" data-url="{{ api_url('lms','/warehouse-image/'.$image->id) }}">
                  <i class="fa-solid fa-circle-xmark"></i>
                </button>
              </div>
              @endforeach
            </div>
            <div class="swiper-pagination"></div>
          </div>
          @else
          <div class="text-center">
            <h5 class="mt-3 text-center">{{ lang('No Image Data') }}</h5>
          </div>
          @endif
      </div>
      <div class="tab-pane fade" id="stock-opname" role="tabpanel">
        <div class="d-flex justify-content-between align-items-baseline">
          <h5>{{ lang('Stock Opname') }}</h5>
          <button class="btn btn-maritime" id="add-stock" {{ !hasRole('Admin Logistic') ? 'disabled' : '' }}><i class="fas fa-plus"></i></button>
        </div>
        <div class="card-datatable table-responsive">
          <table class="table table-bordered" id="warehouseStockTable">
            <thead class="table-maritime">
              <tr class="text-center">
                <th>{{ lang('Restock Date') }}</th>
                <th>{{ lang('Quartal') }}</th>
                <th>{{ lang('Tahun') }}</th>
                <th>{{ lang('Restock') }}</th>
                <th>{{ lang('Stock Available') }}</th>
                <th>{{ lang('Unit Price') }}</th>
                <th>{{ lang('Total Price') }}</th>
                <th>{{ lang('Expired At') }}</th>
                <th>{{ lang('Actions') }}</th>
              </tr>
            </thead>
            <tfoot>
              <tr class="fw-bold">
                <td colspan="4">{{ lang('Stock Available') }}</td>
                <td class="text-end"></td>
                <td></td>
                <td class="text-end"></td>
                <td></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
      <div class="tab-pane fade" id="warehouse-used" role="tabpanel">
        <div class="d-flex justify-content-between align-items-baseline">
          <h5>{{ lang('Stock use') }}</h5>
        </div>
        <div class="card-datatable table-responsive">
          <table class="table table-bordered" id="warehouseUsedTable">
            <thead class="table-maritime">
              <tr>
                <th>{{ lang('Invoice') }}</th>
                <th>{{ lang('Quartal') }}</th>
                <th>{{ lang('Year') }}</th>
                <th>{{ lang('Used') }}</th>
                <th>{{ lang('Used By') }}</th>
                <th>{{ lang('Used At') }}</th>
              </tr>
            </thead>
            <tfoot>
              <tr>
                <td colspan="3" class="fw-bold">{{ lang('Total Used') }}</td>
                <td class="text-end"></td>
                <td colspan="2"></td>
              </tr>
            </tfoot>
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
              <h3>{{ lang('Add Image') }}</h3>
          </div>
          <input type="text" value="{{ $warehouse->id }}" name="id_warehouse" hidden>
          <div class="mb-1">
            <label class="form-label">{{ lang('Upload Image') }}</label>
            <input class="form-control" type="file" name="name" id="name" accept="image/jpeg, image/png, image/jpg">
            <span class="invalid-feedback"></span>
          </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-maritime" id="button" type="submit">{{ lang('Save') }}</button>
            <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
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
            <label class="form-label">{{ lang('Year') }} <span style="color: red;">*</span></label>
            <input type="text" class="form-control" id="restockDateData" name="restock_date" placeholder="YYYY-MM-DD">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Quarter') }} <span style="color: red;">*</span></label>
            <input class="form-control" type="text" id="quartalData" name="quartal" readonly>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Year') }} <span style="color: red;">*</span></label>
            <input class="form-control" type="text" id="yearData" name="year" readonly>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Source Transaction') }}</label>
            <input class="form-control" type="text" id="sourceTransactionData" name="source_procurement">
          </div>
          <div class="mb-1">
              <label class="form-label">{{ lang('Quantity') }}</label>
              <input type="number" class="form-control" name="quantity" id="quantityData">
              <span class="invalid-feedback"></span>
          </div>
          <div class="mb-1">
            <label class="form-label">{{ lang('Price') }}</label>
            <input type="text" class="form-control thousand" name="price" id="priceData">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Expired Date') }} <span style="color: red;">*</span></label>
            <input type="text" class="form-control" name="expired_at" id="expiredAtData" placeholder="YYYY-MM-DD">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-1">
            <label class="form-label">{{ lang('Invoice File') }}</label>
            <input type="file" class="form-control" name="invoice_file" id="invoiceFileData">
            <span class="invalid-feedback"></span>
          </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-maritime" id="button" type="submit">{{ lang('Save') }}</button>
            <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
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
                <th>{{ lang('No Invoice') }}</th>
                <th>{{ lang('Used') }}</th>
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
