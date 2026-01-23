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
        url: "{{ config('api.lms') }}" + '/warehouse-invoices?include=user,user.mapping_employee_user.employee.position_history.position,detail'+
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
          console.log(orders);

          if (!dt_order) {
            dt_order = $('#orderTable').DataTable({
              data: orders,
              columns: [
                {
                  data: 'invoice_number',
                },
                {
                  data: null,
                  render: function(data, type, row, meta) {
                    const employeeName = row.user?.mapping_employee_user?.employee?.fullname ?? row.user?.name ?? 'NAMA TIDAK DITEMUKAN';
                    const employeeUnit = row.user?.mapping_employee_user?.employee?.position_history?.position?.detail_name ?? 'JABATAN TIDAK DITEMUKAN';
                    return `<p class="mb-0">${employeeName}</p><small class="text-muted">${employeeUnit}</small>`;
                  }
                },
                {
                  'data': null,
                  'render': function(data, type, row, meta) {
                    return row.detail ? row.detail.length + ' Barang' : '0';
                  }
                },
                {
                  data: 'status',
                  render: function(data, type, row, meta) {
                    if (type === 'display') {
                    return row.status_display;
                    }
                    return data;
                  }
                },
                {
                  data: 'created_at',
                  render: function(data, type, row, meta) {
                    return new Date(data).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' });
                  }
                },
                {
                  data: null,
                  render: function(data, type, row, meta) {
                    let editUrl = "{{ route('order.edit', ':invoice_number') }}".replace(':invoice_number', row.invoice_number);
                    let buttons = `
                    @permission('order-edit')
                      <a class="btn" href="` + editUrl + `" title="Show Invoice">
                        <i class="text-info fa-solid fa-info-circle"></i>
                      </a>
                    @endpermission
                    `;
                    return buttons;
                  }
                }
              ],
              order: [
                [3, 'asc'],
                [4, 'desc']
              ],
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
      const startDate = e.date;
      filters.start_date = startDate;

      const endDate = $end.datepicker('getDate');
      if (endDate && endDate < startDate) {
        $end.datepicker('update', '');
        filters.end_date = null;
      }

      $end.datepicker('setStartDate', startDate);
    });

    $end.on('changeDate', function (e) {
      const endDate   = e.date;
      const startDate = $start.datepicker('getDate');

      if (startDate && endDate < startDate) {
        alert('Tanggal akhir tidak boleh lebih kecil dari tanggal awal');
        $end.datepicker('update', startDate);
        filters.end_date = startDate;
      } else {
        filters.end_date = endDate;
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
    <h5 class="card-title">{{ lang('Incoming Order') }}</h5>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="col-12">
        <div class="row g-3">
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="employeeName" class="form-label">{{ lang('Employee') }}</label>
            <select id="employeeName" name="employee_name" class="form-select"></select>
          </div>
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="employeePosition" class="form-label">{{ lang('Position') }}</label>
            <select id="employeePosition" name="employee_position" class="form-select"></select>
          </div>
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="orderStatus" class="form-label">{{ lang('Status') }}</label>
            <select id="orderStatus" name="order_status" class="form-select">
              <option value="">{{ lang('All') }}</option>
              <option value="0">{{ lang('Waiting Admin') }}</option>
              <option value="1">{{ lang('Approved') }}</option>
              <option value="2">{{ lang('Finish') }}</option>
              <option value="3">{{ lang('Decline') }}</option>
            </select>
          </div>
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="startDate" class="form-label">{{ lang('Start Date') }}</label>
            <input type="text" id="startDate" name="start_date" class="form-control" placeholder="dd/mm/yyyy">
          </div>
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="endDate" class="form-label">{{ lang('End Date') }}</label>
            <input type="text" id="endDate" name="end_date" class="form-control" placeholder="dd/mm/yyyy">
          </div>
          <div class="col-12 text-end">
            <button type="button" id="applyFilter" class="btn btn-maritime">{{ lang('Apply Filter') }}</button>
            <button type="button" id="resetFilter" class="btn btn-secondary">{{ lang('Reset Filter') }}</button>
          </div>
        </div>
      </div>
    </div>
    <div class="card-datatable table-responsive">
      <table class="table table-bordered" id="orderTable">
        <thead class="table-maritime">
          <tr>
            <th>{{ lang('Invoice') }}</th>
            <th>{{ lang('Created By') }}</th>
            <th>{{ lang('Total Items') }}</th>
            <th>{{ lang('Status') }}</th>
            <th>{{ lang('Created At') }}</th>
            <th>{{ lang('Actions') }}</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>
@endsection
