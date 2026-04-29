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
  .swal-left-align {
    text-align: left;
    margin-bottom: 130px;
  }
  .swal2-actions {
    position: relative;
    z-index: 1060;
  }
  .swal2-container .select2-container,
  .swal2-container .select2-dropdown {
    z-index: 1050;
  }
</style>
@endsection

@section('page-script')
<script src="{{asset('assets/js/app-invoice-edit.js')}}"></script>
<script>
  $(document).ready(function(){
    $('.order_remove').click(function(){
      let invoice_number = $(this).data('invoice');
      let updateUrl = $(this).data('url');
      showLoading();
      $.ajax({
        url: "{{ config('api.lms') }}" + '/invoice/' + invoice_number,
        type: 'GET',
        success: function (res){
          
          hideLoading();
          let data = res.data;
          if (data.detail.length <= 1) {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: '{{ lang("Item cannot be deleted because the order must have at least one item") }}.',
            });
          } else {
            if (data.status == 2 || data.status == 3) {
              Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '{{ lang("Item cannot be deleted because the order status has already been set as") }} ' + (data.status == 2 ? '{{ lang("Finish") }}' : '{{ lang("Decline") }}') + '.',
              });
            } else {
              Swal.fire({
                title: '{{ lang("Remove Item") }}',
                icon: 'warning',
                html: `
                  <div class="mb-3">
                      <label for="reason">{{ lang("Reason for removal") }} <span class="text-danger">*</span></label>
                      <textarea class="form-control" id="swal-reason" placeholder="{{ lang("Enter reason") }}"></textarea>
                  </div>
                `,
                showCancelButton: true,
                confirmButtonText: '{{ lang("Yes, remove it!") }}',
                cancelButtonText: '{{ lang("Cancel") }}',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                preConfirm: () => {
                  const reason = document.getElementById('swal-reason').value.trim();
                  if (!reason) {
                    Swal.showValidationMessage('{{ lang("Reason for removal") }} {{ lang("is required") }}');
                    return false;
                  }
                  return {
                    reason: reason,
                    isConfirmed: true
                  };
                }
              }).then((result) => {
                if (result.isConfirmed) {
                  $.ajax({
                    url: updateUrl,
                    type: 'DELETE',
                    data: {
                      reason: result.value.reason,
                      isconfirmed: true
                    },
                    success: function (response) {
                      Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500
                      });
                      location.reload();
                    },
                    error: function (response) {
                      Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.responseJSON?.message || '{{ lang("An error occurred while removing the item") }}',
                      });
                    }
                  });
                }
              });
            }
          }
        },
        error: function (res){
          hideLoading();
          toastr.error('{{ lang("An error occurred while fetching invoice data") }}');
        }
      })
    });

    $('.invoice-item-qty').change(function(){
      Swal.fire({
        icon: 'warning',
        title: '{{ lang("Quantity updated")}}',
        text: '{{ lang("Please reason why this quantity is updated")}}',
        input: 'textarea',
        inputPlaceholder: '{{ lang("Enter reason here...")}}',
        showCancelButton: true,
        confirmButtonText: '{{ lang("Submit")}}',
        cancelButtonText: '{{ lang("Cancel")}}',
        preConfirm: (reason) => {
          if (!reason) {
            Swal.showValidationMessage('{{ lang("Reason is required")}}');
          }
          return reason;
        }
      }).then((result) => {
        if (result.isConfirmed) {
          let itemId = $(this).data('id');
          let newQty = $(this).val();
          showLoading();
          $.ajax({
            url: "{{ config('api.lms') }}" + '/item-quantity-update/' + itemId,
            type: 'POST',
            data: {
              quantity: newQty,
              reason: result.value
            },
            success: function (response) {
              hideLoading();
              toastr.success(response.message);
              location.reload();
            },
            error: function (response) {
              hideLoading();
              toastr.error(response.responseJSON?.message || '{{ lang("An error occurred while updating the item quantity") }}');
              location.reload();
            }
          });
        }
      })
    });

    $('#orderUpdate').change(function(){
      let status = parseInt($(this).val());
      let currentStatus = parseInt($(this).data('current_status'));
      let id = $(this).data('id');
      let inCharge = $(this).data('incharge');
      let quantities = $(this).data('quantity');
      
      if (status == currentStatus) {
        toastr.info('{{ lang("Status unchanged") }}');
        $(this).val(currentStatus);
        return;
      }
      
      // Validasi perubahan status berdasarkan aturan
      let isValidTransition = false;
      let errorMessage = '';
      
      // Status 0 (Waiting Admin): hanya bisa ke 1 atau 3
      if (currentStatus === 0) {
        if (status === 1 || status === 3) {
          isValidTransition = true;
        } else if (status === 2) {
          errorMessage = '{{ lang("Cannot change status from Waiting Admin to Finish. Please approve first.") }}';
        }
      }
      // Status 1 (Approved): hanya bisa ke 2 atau 3
      else if (currentStatus === 1) {
        if (status === 2 || status === 3) {
          isValidTransition = true;
        } else if (status === 0) {
          errorMessage = '{{ lang("Cannot change status back to Waiting Admin.") }}';
        }
      }
      // Status 2 (Finish): tidak bisa diubah
      else if (currentStatus === 2) {
        errorMessage = '{{ lang("Cannot change status from Finish.") }}';
      }
      // Status 3 (Decline): tidak bisa diubah
      else if (currentStatus === 3) {
        errorMessage = '{{ lang("Cannot change status from Decline.") }}';
      }
      
      if (!isValidTransition) {
        $(this).val(currentStatus);
        toastr.error(errorMessage || '{{ lang("Invalid status transition.") }}');
        return;
      }
  
      Swal.fire({
        title: '{{ lang("Update Order Status") }}',
        icon: 'warning',
        html: `
          ${(status === 2 ? `<div class="mb-3">
            <label>{{ lang("Pick up By") }}</label>
            <select class="form-select" id="swal-pickup"></select>
          </div>` : '')}
          <div class="mb-3">
            <label for="reason">{{ lang("Description") }}</label>
            <textarea class="form-control" id="swal-description" placeholder="{{ lang("Enter Description") }}"></textarea>
            ` + (status === 1 ? '<small class="text-danger">{{ lang("With this process, item stock will be updated.") }}</small>' : '') + `
          </div>
        `,
        showCancelButton: true,
        confirmButtonText: '{{ lang("Yes, update it!") }}',
        cancelButtonText: '{{ lang("Cancel") }}',
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        showLoaderOnConfirm: true,
        allowOutsideClick: () => !Swal.isLoading(),
        buttonsStyling: false,
        customClass: {
          htmlContainer: 'swal-left-align',
          confirmButton: 'btn btn-primary',
          cancelButton: 'btn btn-danger ms-2'
        },
        preConfirm: () => {
          return $.ajax({
            url: "{{ config('api.lms') }}" + '/order/' + id + '/update',
            type: 'POST',
            data: {
              status: status,
              in_charge: inCharge,
              picked_by: status === 2 ? $('#swal-pickup').val() : null,
              reason: $('#swal-description').val(),
              qty: quantities
            }
          }).catch((response) => {
            Swal.showValidationMessage(
              response.responseJSON?.message || '{{ lang("An error occurred while updating the order status") }}'
            );
          });
        },
        didOpen: () => {
          if (status !== 2) {
            return;
          }

          const $pickup = $('#swal-pickup');
          $pickup.select2(data_select2({
            placeholder: 'Select',
            dropdownParent: $pickup.parent(),
            url: "{{ config('api.gw') }}" + '/users',
            tags: true,
            language: {
              noResults: function () {
                return 'Ketik lalu tekan Enter untuk menambah';
              }
            },
            createTag: function (params) {
              const term = params.term && params.term.trim();
              if (!term) {
                return null;
              }
              return {
                id: term,
                text: term,
                newTag: true
              };
            },
            insertTag: function (data, tag) {
              data.push(tag);
            },
            callback: (response) => response.data.map(function(item) {
              return {
                id: item.name,
                text: item.name,
              };
            })
          }));
        },
      }).then((result) => {
        if (result.isConfirmed) {
          toastr.success(result.value?.message || '{{ lang("Order status updated") }}');
          location.reload();
        } else {
          // Reset select value jika user cancel
          $('#orderUpdate').val(currentStatus);
        }
      });
    });
  });
</script>
@endsection

@section('content')
<div class="row invoice-edit">
  <!-- Invoice Edit-->
  <div class="col-lg-12 col-12 mb-lg-0 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body">
        <div class="row p-sm-3 p-0">
          <div class="col-md-6 mb-md-0 mb-4">
            <div class="d-flex svg-illustration mb-4 gap-2">
              <img class="img-fluid" src="{{ asset('assets/img/logo/logo-uiii.png') }}" style="max-width:300px">
            </div>
          </div>
          <div class="col-md-6">
            <dl class="row mb-2">
              <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                <span class="h4 text-capitalize mb-0 text-nowrap">{{ lang("Invoice") }} #</span>
              </dt>
              <dd class="col-sm-6">
                <div>
                  <p class="mb-0">{{ $data->invoice_number }}</p>
                </div>
              </dd>
              <dt class="col-sm-6 mb-sm-0 text-md-end">
                <span class="fw-normal">{{ lang("Order Date") }}:</span>
              </dt>
              <dd class="col-sm-6">
                <div>
                  <p class="mb-0">{{ date('d M Y', strtotime($data->created_at)) }}</p>
                </div>
              </dd>
              <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                <span class="fw-normal">{{ lang("Status") }}:</span>
              </dt>
              <dd class="col-sm-6">
                <div class="d-flex align-items-center gap-2">
                  <div>
                    {!! $data->status_display !!}
                  </div>
                  @if (hasRole('Admin Logistic'))
                  <select
                      class="form-select form-select-sm w-auto"
                      id="orderUpdate"
                      data-id="{{ $data->id }}"
                      data-current_status="{{ $data->status }}"
                      data-incharge="{{ $data->in_charge ?? '' }}"
                      data-quantity='@json(
                          collect($data->detail)->map(fn ($item) => [
                              "item_id" => $item->id,
                              "qty"     => $item->quantity
                          ])
                      )'
                      {{ $data->status >= 2 ? 'disabled' : '' }}
                    >
                    <option value="0" {{ $data->status == 0 ? 'selected' : '' }}>{{ lang("Waiting Admin") }}</option>
                    <option value="1" {{ $data->status == 1 ? 'selected' : '' }}>{{ lang("Approved") }}</option>
                    <option value="2" {{ $data->status == 2 ? 'selected' : '' }}>{{ lang("Finish") }}</option>
                    <option value="3" {{ $data->status == 3 ? 'selected' : '' }}>{{ lang("Decline") }}</option>
                  </select>
                  @endif
                </div>
              </dd>
              @if ($data->status == 1)
              <dt class="col-sm-6 mb-sm-0 text-md-end">
                <span class="fw-normal">{{ lang("Approved By") }}:</span>
              </dt>
              <dd class="col-sm-6">
                <div>
                  <p class="mb-0">{{ $data->approve_by->mapping_employee_user->employee->fullname ?? $data->approve_by->name ?? lang("No Approver Name") }}</p>
                </div>
              </dd>
              @endif
              @if ($data->status == 2)
              <dt class="col-sm-6 mb-sm-0 text-md-end">
                <span class="fw-normal">{{ lang("Pickup By") }}:</span>
              </dt>
              <dd class="col-sm-6">
                <div>
                  <p class="mb-0 fw-bold">{{ $data->picked_by ?? lang("No Picker Name") }}</p>
                </div>
              </dd>
              @endif
            </dl>
          </div>
        </div>
        <hr class="mx-n4" />
        <div class="row p-sm-3 p-0">
          <div class="row p-sm-3 p-0">
            <div class="col-xl-6 col-md-12 col-sm-5 col-12 mb-xl-0 mb-md-4 mb-sm-0 mb-4">
              <h6 class="mb-2">{{ lang("Invoice From") }}:</h6>
              <p class="mb-0">{{ $data->user->mapping_employee_user->employee->fullname ?? $data->user->name ?? lang("Not Found Creator Name") }}</p>
              <p class="pb-2 fw-bold">{{ $data->user->mapping_employee_user->employee->position_history->position->detail_name ?? lang("Not Found Position Name") }}</p>
              <div class="d-flex justify-content-between">
                <div>
                  <h6 class="mb-2">{{ lang("Person In Charge") }}:</h6>
                  <p class="pb-2">{{ $data->responsibility?->name ?? $data->in_charge ?? lang("No Person In Charge") }}</p>
                </div>
              </div>
              <h6 class="mb-2">{{ lang("Notes from creator") }}:</h6>
              <p class="mb-1">{!! $data->notes ?? '-' !!}</p>
            </div>
            <div class="col-xl-6 col-md-12 col-sm-7 col-12">
              <h6 class="pb-2">{{ lang("Invoice To") }}:</h6>
              <table>
                <tbody>
                  <tr>
                    <td class="pe-3">{{ lang("Shopkeeper") }}:</td>
                    <td>{{ $status->person_in_charge->mapping_employee_user->employee->fullname ?? $status->person_in_charge->name ?? lang("No Person In Charge") }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <hr class="mx-n4" />
        <div class="mb-3">
          <input type="text" id="inChargeValue" name="in_charge" value="{{ $data->person_in_charge?->username ?? '' }}" hidden>
          @foreach ($data->detail as $item)
          <div class="mb-3 pt-0 pt-md-4">
            <div class="d-flex border rounded position-relative pe-0">
              <div class="row w-100 m-0 p-3">
                <div class="col-md-6 col-12 mb-md-0 mb-3 ps-md-0">
                  <p class="mb-2 repeater-title">{{ lang("Item Name and Detail") }}</p>
                  <p>{{ $item->warehouse->product_name ?? lang("No Product Name") }}</p>
                  <p>{{ $item->warehouse->product_detail ?? lang("No Product Detail") }}</p>
                </div>
                <div class="col-md-3 col-12 mb-md-0 mb-3">
                  <p class="mb-2 repeater-title">{{ lang("Item Category") }}</p>
                  <div>
                    <span>{{ $item->warehouse->category->name ?? '-' }}</span>
                  </div>
                </div>
                <div class="col-md-2 col-12 mb-md-0 mb-3">
                  <p class="mb-2 repeater-title">Qty</p>
                  <input type="number" class="form-control invoice-item-qty" name="qty[{{ $item->id }}]" data-id="{{ $item->id }}" value="{{ $item->quantity }}" data-warehouse_id="{{ $item->warehouse_id }}" placeholder="1" min="1" {{ hasRole('Admin Logistic') || $data->status == 0 ? '' : 'readonly' }} />
                </div>
                <div class="col-md-1 col-12 pe-0">
                  <p class="mb-2 repeater-title">{{ lang("Stock") }}</p>
                  <p class="mb-0">{{ $item->warehouse->available_quantity ?? '0' }}</p>
                </div>
              </div>
              <div class="d-flex flex-column align-items-center justify-content-between border-start p-2">
                <button class="btn p-0 order_remove" data-invoice="{{ $data->invoice_number }}" data-url="{{ api_url('lms','/item-invoice-delete/'.$item->id) }}" {{ hasRole('Admin Logistic') || $data->status == 0 ? '' : 'disabled' }}><i class="bx bx-x fs-4 text-muted cursor-pointer"></i></button>
              </div>
            </div>
          </div>
          @endforeach
          <label class="form-label">{{ lang("Description") }}</label>
          @if ($data->reason)
            <p>{!! $data->reason !!}</p>
          @endif
        </div>
        <div class="text-end">
          <a href="{{ $data->pdf }}" class="btn btn-danger {{ $data->pdf ? '' : 'disabled' }}" data-fancybox><i class="fa-solid fa-file-pdf"></i></a>
          <a class="btn btn-secondary" href="{{ route('order.index') }}">{{ lang("Back") }}</a>
        </div>
      </div>
    </div>
  </div>
  <!-- /Invoice Edit-->
</div>
@endsection
