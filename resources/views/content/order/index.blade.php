@extends('layouts/layoutMaster')

@section('title', 'Warehouse Management')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/app-invoice.css')}}" />
@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
            ajax_submit('#logistic', function(response) {
                if (response.success) {
                    location.reload();
                }
            });

            ajax_submit('#logistic-approved', function(response) {
                if (response.success) {
                    location.reload();
                }
            });

            ajax_submit('#logistic-decline', function(response) {
                if (response.success) {
                    location.reload();
                }
            });

            ajax_remove('.remove', (response) => location.reload());

            $('.show').click(function() {
                $('#logistic').attr('action', $(this).data('action'));
                get_data($(this))
            });
        });
        function get_data(element){
          $.ajax({
            url: $(element).data("url"),
            type: 'get',
            beforeSend: function() {
                Swal.fire({
                    title: 'Sabar !',
                    html: 'Tunggu lagi ngambil data...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    },
                });
            },
            success: function(response) {
                Swal.close();
                $('#orderModal').modal('show');
                $('#invoice_number').html(response.data.invoice_number)
                $('#tanggal_pesan').html(response.data.created_at_frmtd)
                $('#status').html(response.data.status_display)
                $('#user_name').html(response.data.user.name);
                $('#nrp').html(response.data.user.mapping_employee_user ? response.data.user.mapping_employee_user.employment_status_history.employee_identify_number : '-');
                $('#unit').html(response.data.user.mapping_employee_user ?  (response.data.user.mapping_employee_user.employee ? response.data.user.mapping_employee_user.employee.position_history.position.detail_name : '-') : '-');
                if (response.data.status != 0) {
                  document.getElementById('submit_btn').style.visibility = 'hidden';
                  document.getElementById('submit_btn').disabled = true;
                }else{
                  document.getElementById('submit_btn').style.visibility = 'visible';
                  document.getElementById('submit_btn').disabled = false;
                };
                $('#reason').val(response.data.reason);
                let item ='';
                $.each(response.data.detail,function (key,value) {
                  item +=`<tr>`;
                      item +=`<td class="text-nowrap">${value.warehouse.product_name}</td>`;
                      item +=`<td class="text-nowrap">${value.warehouse.category.category_name}</td>`;
                      item +=`<td class="text-nowrap">${value.warehouse.type.type_name}</td>`;
                      item +=`<td class="text-nowrap"><input style="width:40px;" class="text-center" type="text" name="qty[${value.id}]" value="${value.quantity}" >/of ${value.warehouse.quantity}</td>`;
                      item +=`<td class="text-nowrap">${value.warehouse.units ? value.warehouse.units.unit_name : '-'}</td>`;
                      item +=`<td class="text-nowrap"><button class="btn decline_btn" data-id="${value.id}" ${response.data.status != 0 ? 'disabled' : ''} type="button" title="decline order"><i class=" text-danger fas fa-ban"></i></button></td>`;
                  item += `</tr>`;
                  if (value.warehouse.quantity == 0) {
                    document.getElementById('submit_btn').style.visibility = 'hidden';
                    document.getElementById('submit_btn').disabled = true;
                  }else{
                    document.getElementById('submit_btn').style.visibility = 'visible';
                    document.getElementById('submit_btn').disabled = false;
                  };
                });
                $('#items').html(item);
                $('.decline_btn').on('click', function(){
                  let button = $(this);
                  $.ajax({
                    url : apiUrl + "/order-decline/" + $(this).data('id'),
                    type: 'DELETE',
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Please Wait !',
                            html: 'Deleting...',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            },
                        });
                    },
                    success: function(response) {
                        Swal.close();
                        if (response.success) {
                            toastr.success(response.message);
                            get_data(element);
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.close();
                        toastr.error(xhr.message);
                    },
                  });
                });
                $('#print').attr('href', baseUrl + '/order/' + response.data.invoice_number + '/pdf')
            }
          });
        }
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div>
                <h5>
                    Pesanan Masuk
                </h5>
            </div>
            <div>
                <form>
                    <div class="input-group text-end">
                      <input type="text" class="form-control" name="q" placeholder="Search" value="{{ request()->q }}">
                      <button class="btn btn-outline-secondary" type="submit">
                          <i class="fas fa-search"></i>
                      </button>
                      <a class="btn btn-secondary" href="{{ route('order.index') }}" title="refresh">
                        <i class="fa-solid fa-rotate"></i>
                      </a>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <div class="table-responsive">
                <table class="table table-striped table-hover border-top">
                    <thead>
                        <tr>
                            <th>nomor faktur</th>
                            <th>Nama Pembuat</th>
                            <th>Unit Pembuat</th>
                            <th>Status</th>
                            <th>Tanggal Transaksi</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                        <tr>
                            <td>{{ $item->invoice_number }}</td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td>{{ $item->user->mapping_employee_user->employee->position_history->position->detail_name ?? '-' }}</td>
                            <td>{!! $item->status_display !!}</td>
                            <td>{{ tgl(date('Y-m-d',strtotime($item->created_at))) }}</td>
                            <td>
                                <a class="btn show" href="#orderModal" data-action="{{ api_url('/order/'. $item->id .'/update') }}" data-url="{{ route('order.show', $item->invoice_number) }}" title="Show Invoice">
                                        <i class="text-info fas fa-info-circle"></i>
                                </a>
                                @if ($item->status == 1)
                                    @permission('order-edit')
                                    <form class="d-inline" action="{{ route('order.update', $item->id) }}" method="post" id="logistic-approved">
                                        @csrf
                                        <button class="btn" type="submit" title="confirm status">
                                            <i class="text-success far fa-check-circle"></i>
                                        </button>
                                    </form>
                                    @endpermission
                                @endif
                                <button type="button" class="btn remove" title="Delete" data-url="{{ route('order.destroy', $item->id) }}">
                                  <i class="text-danger fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">Data Not Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer clearfix">
            @include('_partials.pagination', ['paginator' => $response])
        </div>
      </div>

    <div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl">
          <div class="modal-content bg-body">
              <div class="modal-body">
                <form action="" method="post" id="logistic">
                  @csrf
                  <div class="text-center mb-2">
                      <h3 id="title-modal"></h3>
                      <p id="ket-modal"></p>
                  </div>
                  {{-- content start here --}}
                  <div class="card invoice-preview-card mb-3">
                    <div class="card-body">
                      <div class="d-flex justify-content-between p-sm-3 p-0">
                        <div class="mb-xl-0 mb-4">
                            <div class="d-flex svg-illustration mb-3 gap-2">
                                <img class="img-fluid" src="{{ asset('assets/img/logo/logo-uiii.png') }}" style="max-width:300px">
                            </div>
                        </div>
                        <div>
                          <h4 id="invoice_number"></h4>
                          <div class="mb-2">
                              <span class="me-1">Tanggal Pesan :</span>
                              <span class="fw-semibold" id="tanggal_pesan"></span>
                          </div>
                          <div>
                              <span class="me-1">Status :</span>
                              <span id="status"></span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <hr class="my-0" />
                    <div class="card-body">
                        <div class="row p-sm-3 p-0">
                            <div class="col-xl-6 col-md-12 col-sm-5 col-12 mb-xl-0 mb-md-4 mb-sm-0 mb-4">
                                <h6 class="pb-2">Invoice To:</h6>
                                <p class="mb-1" id="user_name"></p>
                                <p class="mb-1" id="nrp"></p>
                                <p class="mb-1" id="unit"></p>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                      <table class="table border-top m-0">
                          <thead>
                          <tr>
                            <th>Nama Barang</th>
                            <th>Kategori Barang</th>
                            <th>Tipe Barang</th>
                            <th>Qty</th>
                            <th>Satuan</th>
                            <th>Action</th>
                          </tr>
                          </thead>
                          <tbody id="items">

                          </tbody>
                      </table>
                    </div>
                    <div class="p-3">
                      <label class="form-label">Catatan pesanan</label>
                      <textarea class="form-control" name="reason" rows="3" id="reason"></textarea>
                    </div>
                  </div>
                  {{-- content end here --}}
                  <div class="d-flex justify-content-between align-items-baseline">
                    <div>
                      <button class="btn btn-warning" type="submit" id="submit_btn">
                        Submit
                      </button>
                    </div>
                    <div>
                      <div class="input-group">
                        <a class="btn btn-outline-danger" id="print" target="_blank"><i class="fas fa-file-pdf"></i></a>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
          </div>
      </div>
  </div>


@endsection
