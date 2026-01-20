@extends('layouts/layoutMaster')

@section('title', 'Reports')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  let warehouseReport = null;
  let filter = {
    warehouse_asset_id: null,
    start_date: null,
    end_date: null,
  };

  const startDateFlatPickr = document.querySelector('#filterStartDate'),
        endDateFlatPickr = document.querySelector('#filterEndDate');

  let startDateInstance, endDateInstance;

  if (startDateFlatPickr) {
    startDateInstance = startDateFlatPickr.flatpickr({
      altInput: true,
      altFormat: 'F j, Y',
      dateFormat: 'Y-m-d',
      onChange: function(selectedDates, dateStr, instance) {
        // Set minDate untuk endDate
        if (endDateInstance && dateStr) {
          endDateInstance.set('minDate', dateStr);
        }
      }
    });
  }

  if (endDateFlatPickr) {
    endDateInstance = endDateFlatPickr.flatpickr({
      altInput: true,
      altFormat: 'F j, Y',
      dateFormat: 'Y-m-d',
      onChange: function(selectedDates, dateStr, instance) {
        // Set maxDate untuk startDate
        if (startDateInstance && dateStr) {
          startDateInstance.set('maxDate', dateStr);
        }
      }
    });
  }

  function initReportStockBookTable(){
    showLoading();
    $.ajax({
      url: "{{ config('api.lms') }}" + '/stock-book' +
      `?warehouse_asset_id=${filter.warehouse_asset_id || ''}` +
      `&start_date=${filter.start_date || ''}` +
      `&end_date=${filter.end_date || ''}`,
      type: 'GET',
      dataType: 'json',
      success: function(response){
        hideLoading();
        const transactions = response.data.transactions;
        console.log(transactions);
        if (!warehouseReport) {
          warehouseReport = $('#warehouseBookReportTable').DataTable({
            data: transactions,
            columns: [
              { data: 'date', className: 'text-center' ,render: function(data, type, row){
                  return data ? moment(data).format('YYYY-MM-DD') : '-';
                }
              },
              { data: 'transaction_type', className: 'text-center' },
              { data: 'invoice_number', className: 'text-center'},
              { data: 'description' },
              { data: 'in', className: 'text-end' },
              { data: 'out', className: 'text-end' },
              { data: 'balance', className: 'text-end' },
            ],
            destroy: true,
            paging: false,
            searching: false,
            info: false,
            responsesive: true,
          })
        } else {
          warehouseReport.clear().rows.add(transactions).draw();
        }
      },
      error: function(xhr, status, error){
        hideLoading();
        console.error('Error fetching stock book report data:', error);
        if (xhr.responseJSON && xhr.responseJSON.errors) {
          $.each(xhr.responseJSON.errors, function(field, messages) {
            $.each(messages, function(index, message) {
              toastr.error(message, 'Error');
            });
          });
        } else if (xhr.responseJSON && xhr.responseJSON.message) {
          toastr.error(xhr.responseJSON.message, 'Error');
        } else {
          toastr.error('An error occurred while fetching data', 'Error');
        }
      }
    })
  }

  $(document).ready(function(){
    $('#applyFilter').on('click', function(){
      filter.warehouse_asset_id = $('#warehouseAsset').val();
      filter.start_date = $('#filterStartDate').val();
      filter.end_date = $('#filterEndDate').val();
      initReportStockBookTable();
    });

    $('#exportExcel').on('click', function(){
      toastr.info('Preparing download...', 'Info');
      filter.warehouse_asset_id = $('#warehouseAsset').val();
      filter.start_date = $('#filterStartDate').val();
      filter.end_date = $('#filterEndDate').val();
      initReportStockBookTable();
    });

    $('#warehouseAsset').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.lms') }}" + '/warehouse?sort=created_at&order=desc',
        callback: (response) => response.data.map(function(item) {
            return {
                id: item.id,
                text: item.product_name,
            }
        })
    }));
  });
</script>
@endsection

@section('content')
<div class="card">
  <div class="card-header">
    <h5>{{ lang('Warehouse Report') }}</h5>
  </div>
  <div class="card-body">
    <div class="row mb-3">
      <div class="col-md-4">
        <label class="form-label">{{ lang('Warehouse Item') }}</label>
        <select class="form-select" id="warehouseAsset"></select>
      </div>
      <div class="col-md-3">
        <label class="form-label">{{ lang('Start Date') }}</label>
        <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="filterStartDate" />
      </div>
      <div class="col-md-3">
        <label class="form-label">{{ lang('End Date') }}</label>
        <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="filterEndDate" />
      </div>
    </div>
    <div class="row mb-3">
      <div class="col-6">
        <button type="button" class="btn btn-primary" id="applyFilter">
          <i class="bx bx-search me-1"></i>{{ lang('Apply Filter') }}
        </button>
        <button type="button" class="btn btn-outline-secondary" id="resetFilter">
          <i class="bx bx-reset me-1"></i>{{ lang('Reset') }}
        </button>
      </div>
      <div class="col-6 text-end">
        <button type="button" class="btn btn-success" id="exportExcel">
          <i class="bx bx-download me-1"></i>{{ lang('Export Excel') }}
        </button>
      </div>
    </div>
    <div class="card-datatable table-responsive">
      <table class="table table-bordered" id="warehouseBookReportTable">
        <thead class="table-maritime text-center">
          <tr>
            <th>{{ lang('Date') }}</th>
            <th>{{ lang('Transaction Type') }}</th>
            <th>{{ lang('Number Invoice') }}</th>
            <th>{{ lang('Description') }}</th>
            <th>{{ lang('In') }}</th>
            <th>{{ lang('Out') }}</th>
            <th>{{ lang('Balance') }}</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>
@endsection
