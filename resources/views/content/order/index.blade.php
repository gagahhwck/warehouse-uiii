@extends('layouts/layoutMaster')

@section('title', 'Warehouse Management')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/app-invoice.css')}}" />
@endsection

@section('page-script')
<script>
  let orgverid = "{{ $struktur_id ?? 0 }}";

  function formatDateToYMD(dateObj) {
    if (!dateObj) return null;

    // kalau masih string "dd/mm/yyyy"
    if (typeof dateObj === 'string') {
      const [d, m, y] = dateObj.split('/');
      if (!d || !m || !y) return null;
      dateObj = new Date(y, m - 1, d);
    }

    // pastikan sudah Date
    if (!(dateObj instanceof Date) || isNaN(dateObj)) {
      return null;
    }

    const year  = dateObj.getFullYear();
    const month = String(dateObj.getMonth() + 1).padStart(2, '0');
    const day   = String(dateObj.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
  }

  $(document).ready(function(){
    const $start = $('#startDate');
    const $end   = $('#endDate');
    let dt_order;
    let filters = {
      employee_name: null,
      employee_position: null,
      order_status: null,
      start_date: null,
      end_date: null,
    };

    function loadData() {
      showLoading();
      $.ajax({
        url: "{{ config('api.lms') }}" + '/order?include=user,user.mapping_employee_user.employee.position_history.position'+
        (filters.employee_name ? '&filters[user_id]=' + filters.employee_name : '') +
        (filters.employee_position ? '&user_position=' + filters.employee_position : '') +
        (filters.order_status ? '&status=' + filters.order_status : '') +
        (filters.start_date ? '&start_date=' + formatDateToYMD(filters.start_date) : '') +
        (filters.end_date   ? '&end_date='   + formatDateToYMD(filters.end_date)   : '') +
        '&get_all=true',
        type: 'GET',
        dataType: 'json',
        success: function(response){
          hideLoading();
          const orders = response.data;
          if (!dt_order) {
            dt_order = $('#orderTable').DataTable({
              data: orders,
              columns: [
                {
                  title: 'Invoice Number',
                  data: 'invoice_number',
                },
                {
                  title: 'Pembuat',
                  data: null,
                  render: function(data, type, row, meta) {
                    const employeeName = row.user?.mapping_employee_user?.employee?.fullname ?? row.user_id;
                    const employeeUnit = row.user?.mapping_employee_user?.employee?.position_history?.position?.detail_name ?? 'JABATAN TIDAK DITEMUKAN';
                    return `<p class="mb-0">${employeeName}</p><small class="text-muted">${employeeUnit}</small>`;
                  }
                },
                {
                  title: 'Status',
                  data: 'status',
                  render: function(data, type, row, meta) {
                    if (type === 'display') {
                    return row.status_display;
                    }
                    return data;
                  }
                },
                {
                  title: 'Created Date',
                  data: 'created_at',
                  render: function(data, type, row, meta) {
                    return new Date(data).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' });
                  }
                },
                {
                  title: 'Action',
                  data: null,
                  render: function(data, type, row, meta) {
                    let editUrl = "{{ route('order.edit', ':invoice_number') }}".replace(':invoice_number', row.invoice_number);
                    let buttons = `
                      <a class="btn" href="` + editUrl + `" title="Show Invoice">
                        <i class="text-info fa-solid fa-info-circle"></i>
                      </a>
                    `;
                    return buttons;
                  }
                }
              ],
              order: [[2, 'asc']],
              displayLength: 10,
              lengthMenu: [10, 25, 50, 100],
              responseive: true,
            });
          } else {
            dt_order.clear().rows.add(orders).draw();
          }
        },
        error: function(response){
          hideLoading();
          toastr.error('Gagal memuat data');
        }
      });
    }
    $('#employeeName').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.gw') }}" + '/users?include=mapping_employee_user.employee&role=Staff&filters[status]=1',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.username,
            text: item.mapping_employee_user ? item.mapping_employee_user.employee.fullname : item.name
        }
      })
    }));

    $('#employeePosition').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e/' + orgverid + '/0/0/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.name,
            text: item.name
        }
      })
    }));

    $start.datepicker({
      format: 'dd/mm/yyyy',
      todayHighlight: true,
      autoclose: false,
      orientation: isRtl ? 'auto right' : 'auto left'
    });

    $end.datepicker({
      format: 'dd/mm/yyyy',
      todayHighlight: true,
      autoclose: false,
      orientation: isRtl ? 'auto right' : 'auto left'
    });

    $start.add($end).on('keydown', e => e.preventDefault());

    $start.on('changeDate', function (e) {
      const startDate = e.date;            // ✅ definisikan
      filters.start_date = startDate;      // ✅ simpan Date object

      const endDate = $end.datepicker('getDate');
      if (endDate && endDate < startDate) {
        $end.datepicker('update', '');
        filters.end_date = null;
      }

      $end.datepicker('setStartDate', startDate);
    });

    $end.on('changeDate', function (e) {
      const endDate   = e.date;             // ✅ Date object
      const startDate = $start.datepicker('getDate');

      if (startDate && endDate < startDate) {
        alert('Tanggal akhir tidak boleh lebih kecil dari tanggal awal');
        $end.datepicker('update', startDate);
        filters.end_date = startDate;
      } else {
        filters.end_date = endDate;         // ✅ simpan end date
      }
    });


    $('#applyFilter').on('click', function() {
      filters.employee_name   = $('#employeeName').val();
      filters.employee_position = $('#employeePosition').val();
      filters.order_status    = $('#orderStatus').val();
      filters.start_date      = $start.val();
      filters.end_date        = $end.val();
      loadData();
    });

    $('#resetFilter').on('click', function() {
      filters.employee_name   = null;
      filters.employee_position = null;
      filters.order_status    = null;
      filters.start_date      = null;
      filters.end_date        = null;
      $('#employeeName').val(null).trigger('change');
      $('#employeePosition').val(null).trigger('change');
      $('#orderStatus').val(null).trigger('change');
      $start.val('');
      $end.val('');
      loadData();
    });

    loadData();
  });
</script>
@endsection

@section('content')
<div class="card">
  <div class="card-header pb-0">
    <h5 class="card-title">Pesanan Masuk</h5>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="col-12">
        <div class="row g-3">
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="employeeName" class="form-label">Pegawai</label>
            <select id="employeeName" name="employee_name" class="form-select"></select>
          </div>
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="employeePosition" class="form-label">Jabatan</label>
            <select id="employeePosition" name="employee_position" class="form-select"></select>
          </div>
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="orderStatus" class="form-label">Status</label>
            <select id="orderStatus" name="order_status" class="form-select">
              <option value="">All</option>
              <option value="0">Waiting Admin</option>
              <option value="1">Approved</option>
              <option value="2">Finish</option>
              <option value="3">Decline</option>
            </select>
          </div>
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="startDate" class="form-label">Tanggal Awal</label>
            <input type="text" id="startDate" name="start_date" class="form-control" placeholder="dd/mm/yyyy">
          </div>
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="endDate" class="form-label">Tanggal Akhir</label>
            <input type="text" id="endDate" name="end_date" class="form-control" placeholder="dd/mm/yyyy">
          </div>
          <div class="col-12 text-end">
            <button type="button" id="applyFilter" class="btn btn-primary">Apply Filter</button>
            <button type="button" id="resetFilter" class="btn btn-secondary">Reset Filter</button>
          </div>
        </div>
      </div>
    </div>
    <div class="card-datatable table-responsive">
      <table class="table table-bordered" id="orderTable">
        <thead>
        </thead>
      </table>
    </div>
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
