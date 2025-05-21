@extends('layouts/layoutMaster')

@section('title', 'Edit - '.$data->invoice_number)

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave-phone.js')}}"></script>
<script src="{{asset('assets/vendor/libs/jquery-repeater/jquery-repeater.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/app-invoice.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<style>
  .repeater-wrapper {
      display: none; /* Awalnya disembunyikan */
  }
</style>
@endsection

@section('page-script')
<script src="{{asset('assets/js/app-invoice-edit.js')}}"></script>
<script>
  $(document).ready(function(){
    $('#inCharge').select2(data_select2({
        placeholder: 'Pilih Penanggung Jawab',
        url: apiUrl + '/employees?include=mapping_employee_user.user',
        callback: (response) => response.data.map(function(item) {
            return {
                id: item.mapping_employee_user.user.username,
                text: item.fullname,
            }
        })
    }));

    $('#inCharge').on('change', function() {
        $('#inChargeValue').val($(this).val());
    });
    ajax_remove('.order_remove', (response) => location.reload());
    ajax_submit('#logistic', (response) => location.reload());
    $('.order-decline').click(function(){
      let invoice_number = $(this).data('inv');
      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, decline it!'
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: apiUrl + '/order-decline/' + invoice_number,
            data: {
              reason: $('#order-reason').val(),
            },
            type: 'POST',
            success: function(response){
              Swal.fire({
                icon: 'success',
                title: 'Success',
                text: response.message,
                showConfirmButton: false,
                timer: 1500
              })
              location.reload();
            },
            error: function(response){
              $.each(JSON.parse(response.responseText).errors, function(key, value) {
                $.each(value, function(i, e) {
                    toastr.error(e);
                    if (!$('#logistic').find("[name='" + i + "']").hasClass(
                            'is-invalid')) {
                        $('#logistic').find("[name='" + i + "']").addClass(
                            'is-invalid');
                        $('#logistic').find("[name='" + i + "']").siblings(
                            '.invalid-feedback').html(e);
                        if ($('#logistic').find("[name='" + i + "']").is(
                                ':radio')) {
                            $('#logistic').find("[name='" + i + "']").parent()
                                .parent()
                                .siblings(
                                    '.invalid-feedback').html(e);
                        }
                        if ($('#logistic').find("[name='" + i + "']").is(
                                ':checkbox')) {
                            $('#logistic').find("[name='" + i + "']").parent()
                                .parent()
                                .siblings(
                                    '.invalid-feedback').html(e);
                        }
                        if ($('#logistic').find("[name='" + i + "']").is(
                                'select')) {
                            $('#logistic').find("[name='" + i + "']").siblings(
                                    '.select2')
                                .children(
                                    '.selection').children(
                                    '.select2-selection').css(
                                    'border-color', '#FF5370');
                        }
                        if (focus) {
                            $('#logistic').find("[name='" + i + "']").focus();
                            focus = false;
                        }
                    }
                });
            });
            }
          })
        }
      })
    })

    $("#add-item").click(function () {
      console.log('add item');

      let firstItem = $(".repeater-wrapper").first();

      // Jika elemen pertama masih tersembunyi, tampilkan
      if (firstItem.is(":hidden")) {
          firstItem.show();
      } else {
          // Clone item pertama dan tambahkan setelahnya
          let newItem = firstItem.clone();

          // Reset input & textarea dalam item baru
          newItem.find("input").val("");
          newItem.find("textarea").val("");

          // Tambahkan elemen baru ke dalam repeater-container
          $(".repeater-container").append(newItem);
      }
    });

    // Event delegation untuk tombol hapus
    $(document).on("click", ".remove-item", function () {
        $(this).closest(".repeater-wrapper").remove();
    });

    let currentInvoiceNumber = '{{ $data->invoice_number }}';
    let orders = [];
    let currentIndex = -1;

    $.ajax({
        url: apiUrl + "/order",
        method: "GET",
        success: function (response) {
            orders = response.data;
            findCurrentOrder();
        },
        error: function () {
            console.error("Gagal mengambil daftar order");
        }
    });

    function findCurrentOrder() {
        $.ajax({
            url: apiUrl + "/order/" + currentInvoiceNumber,
            method: "GET",
            success: function (response) {
                let currentInvoice = response.data.invoice_number; // Ambil invoice_number

                // Cari posisi order saat ini di daftar order berdasarkan invoice_number
                currentIndex = orders.findIndex(order => order.invoice_number === currentInvoice);

                // Tentukan invoice_number sebelumnya & berikutnya
                let prevInvoice = currentIndex > 0 ? orders[currentIndex - 1].invoice_number : null;
                let nextInvoice = currentIndex < orders.length - 1 ? orders[currentIndex + 1].invoice_number : null;

                // Update tombol navigasi
                updateButtons(prevInvoice, nextInvoice);
            },
            error: function () {
                console.error("Gagal mengambil order saat ini");
            }
        });
    }

    function updateButtons(prevInvoice, nextInvoice) {
        if (prevInvoice) {
            $("#prev-order").prop("disabled", false).off("click").click(function () {
                window.location.href = baseUrl + '/order/' + prevInvoice + '/edit';
            });
        } else {
            $("#prev-order").prop("disabled", true); // Pastikan tombol disabled jika tidak ada prev
        }

        if (nextInvoice) {
            $("#next-order").prop("disabled", false).off("click").click(function () {
                window.location.href = baseUrl + '/order/' + nextInvoice + '/edit';
            });
        } else {
            $("#next-order").prop("disabled", true); // Pastikan tombol disabled jika tidak ada next
        }
    }
  });
</script>
@endsection

@section('content')
<div class="row invoice-edit">
  <!-- Invoice Edit-->
  <div class="col-lg-12 col-12 mb-lg-0 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body">
        {{-- <div class="d-flex justify-content-between">
          <button id="prev-order" class="btn btn-light shadow-none">< Previous</button>
          <button id="next-order" class="btn btn-light shadow-none">Next ></button>
        </div> --}}
        <div class="row p-sm-3 p-0">
          <div class="col-md-6 mb-md-0 mb-4">
            <div class="d-flex svg-illustration mb-4 gap-2">
              <img class="img-fluid" src="{{ asset('assets/img/logo/logo-uiii.png') }}" style="max-width:300px">
            </div>
          </div>
          <div class="col-md-6">
            <dl class="row mb-2">
              <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                <span class="h4 text-capitalize mb-0 text-nowrap">Invoice #</span>
              </dt>
              <dd class="col-sm-6">
                <div>
                  <input type="text" class="form-control" disabled value="{{ $data->invoice_number }}" id="invoiceId" />
                </div>
              </dd>
              <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                <span class="fw-normal">Order Date:</span>
              </dt>
              <dd class="col-sm-6">
                <div>
                  <input type="text" class="form-control" disabled value="{{ date('d M Y', strtotime($data->created_at)) }}" />
                </div>
              </dd>
              <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                <span class="fw-normal">Status:</span>
              </dt>
              <dd class="col-sm-6">
                <div>
                  {!! $data->status_display !!}
                </div>
              </dd>
            </dl>
          </div>
        </div>

        <hr class="my-4 mx-n4" />

        <div class="row p-sm-3 p-0">
          <div class="col-md-6 col-sm-5 col-12 mb-sm-0 mb-4">
            <h6 class="pb-2">Invoice From:</h6>
            <p class="mb-1">{{ $data->user?->name ?? '' }}</p>
            <div class="mb-1">
                <label class="form-label">Penanggung Jawab <span style="color: red;">*</span></label></label>
                <select class="form-select" id="inCharge" {{ $data->status == 0 ? '' : 'disabled' }}>
                  @if ($data->person_in_charge)
                    <option value="{{ $data->person_in_charge?->username ?? '' }}" selected>{{ $data->person_in_charge?->mapping_employee_user?->employee?->fullname ?? '' }}</option>
                  @endif
                </select>
                <span class="invalid-feedback"></span>
            </div>
            {{-- <p class="mb-1">{{ $data->user->mapping_employee_user->employment_status_history->employee_identify_number ?? 'No NRP' }}</p>
            <p class="mb-1">{{ $data->user->mapping_employee_user->employee->position_history->position->detail_name ?? 'No Unit' }}</p> --}}
          </div>
        </div>
        <hr class="mx-n4" />
        <form class="source-item py-sm-3" action="{{ api_url('/order/'. $data->id .'/update') }}" method="POST" id="logistic">
          <div class="mb-3">
            <input type="text" id="inChargeValue" name="in_charge" value="{{ $data->person_in_charge?->username ?? '' }}" hidden>
            @foreach ($data->detail as $item)
            <div class="mb-3 pt-0 pt-md-4">
              <div class="d-flex border rounded position-relative pe-0">
                <div class="row w-100 m-0 p-3">
                  <div class="col-md-6 col-12 mb-md-0 mb-3 ps-md-0">
                    <p class="mb-2 repeater-title">Item Name</p>
                    <input type="text" class="form-control invoice-item-name mb-2" disabled value="{{ $item->warehouse->product_name ??  'No Product Name' }}" />
                    <textarea class="form-control" rows="2" disabled>{!! $item->warehouse->product_detail ?? 'No Product Detail' !!}</textarea>
                  </div>
                  <div class="col-md-3 col-12 mb-md-0 mb-3">
                    <p class="mb-2 repeater-title">Item Category</p>
                    <div>
                      <span>{{ $item->warehouse->item_code->name ?? '-' }}</span>
                    </div>
                  </div>
                  <div class="col-md-2 col-12 mb-md-0 mb-3">
                    <p class="mb-2 repeater-title">Qty</p>
                    <input type="number" class="form-control invoice-item-qty" name="qty[{{ $item->id }}]" value="{{ $item->quantity }}" data-warehouse_id="{{ $item->warehouse_id }}" placeholder="1" min="1" {{ $data->status == 0 ? '' : 'readonly' }} />
                  </div>
                  <div class="col-md-1 col-12 pe-0">
                    <p class="mb-2 repeater-title">Stock</p>
                    <p class="mb-0">{{ $item->warehouse->available_quantity ?? '0' }}</p>
                  </div>
                </div>
                <div class="d-flex flex-column align-items-center justify-content-between border-start p-2">
                  <button class="btn p-0 {{ $data->status == 0 ? 'order_remove' : 'disabled' }}" data-url="{{ api_url('/order-decline/'.$item->id) }}"><i class="bx bx-x fs-4 text-muted cursor-pointer"></i></button>
                </div>
              </div>
            </div>
            @endforeach
            <label class="form-label">Description</label>
            <textarea class="form-control" name="reason" id="order-reason" placeholder="Example: Barang Kopi saya hapus karena...">{!! $data->reason !!}</textarea>
            <div class="is-invalid"></div>
          </div>
          <div class="row">
            <div class="d-flex justify-content-between col-12">
              <div>
                <button type="submit" class="btn btn-warning {{ $data->status == 0 ? '' : 'disabled' }}">Submit</button>
                <button type="button" class="btn btn-danger order-decline {{ in_array($data->status, [2, 3]) ? 'disabled' : '' }}" data-inv="{{ $data->invoice_number }}">Decline</button>
              </div>
              <div>
                <div class="input-group">
                  <a href="{{ minio_url($data->pdf) }}" class="btn btn-danger" data-fancybox><i class="fa-solid fa-file-pdf"></i></a>
                  <a class="btn btn-secondary" href="{{ route('order.index') }}">Back</a>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- /Invoice Edit-->
</div>
@endsection
