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
              { data: 'in', className: 'text-end', render: function(data, type, row){
                  return data > 0 ? parseInt(data).toLocaleString('id-ID') : '-';
                }
              },
              { data: 'out', className: 'text-end', render: function(data, type, row){
                  return data > 0 ? parseInt(data).toLocaleString('id-ID') : '-';
                }
              },
              { data: 'balance', className: 'text-end', render: function(data, type, row){
                  return parseInt(data).toLocaleString('id-ID');
                }
              },
              { data: 'expired_at', className: 'text-center', render: function(data, type, row){
                  return data ? moment(data).format('YYYY-MM-DD') : '-';
                }
              },
            ],
            destroy: true,
            paging: false,
            searching: false,
            info: false,
            responsesive: true,
            sorting: false,
            language: {
              emptyTable: "{{ lang('No data available') }}",
              zeroRecords: "{{ lang('No matching records found') }}"
            },
            footerCallback: function(row, data, start, end, display) {
              let api = this.api();
              
              // Hitung total In
              let totalIn = api.column(4).data().reduce(function(a, b) {
                return parseInt(a) + parseInt(b || 0);
              }, 0);
              
              // Hitung total Out
              let totalOut = api.column(5).data().reduce(function(a, b) {
                return parseInt(a) + parseInt(b || 0);
              }, 0);

              // hitung saldo akhir
              let totalBalance = api.column(6).data().reduce(function(a, b) {
                return totalIn - totalOut;
              }, 0);
              
              // Update footer
              $('#totalIn').html(totalIn.toLocaleString('id-ID'));
              $('#totalOut').html(totalOut.toLocaleString('id-ID'));
              $('#totalBalance').html(totalBalance.toLocaleString('id-ID'));
            }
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
    $('#applyFilter').prop('disabled', true);
    $('#exportExcel').prop('disabled', true);

    $('#filterStartDate, #filterEndDate, #warehouseAsset').on('change', function(){
      const hasValues = $('#filterStartDate').val() || $('#filterEndDate').val() || $('#warehouseAsset').val();
      if (hasValues) {
        $('#applyFilter').prop('disabled', false);
        $('#exportExcel').prop('disabled', false);
      } else {
        $('#applyFilter').prop('disabled', true);
        $('#exportExcel').prop('disabled', true);
      }
    });

    $('#applyFilter').on('click', function(){
      filter.warehouse_asset_id = $('#warehouseAsset').val();
      filter.start_date = $('#filterStartDate').val();
      filter.end_date = $('#filterEndDate').val();
      initReportStockBookTable();
    });

    $('#resetFilter').on('click', function(){
      $('#warehouseAsset').val(null).trigger('change');
      $('#filterStartDate').flatpickr().clear();
      $('#filterEndDate').flatpickr().clear();
      filter = {
        warehouse_asset_id: null,
        start_date: null,
        end_date: null,
      };
      $('#applyFilter').prop('disabled', true);
      $('#exportExcel').prop('disabled', true);
      if (warehouseReport) {
        warehouseReport.clear().draw();
      }
    });

    $('#exportExcel').on('click', function () {
      const currentFilter = {
        warehouse_asset_id: $('#warehouseAsset').val(),
        start_date: $('#filterStartDate').val(),
        end_date: $('#filterEndDate').val(),
      };

      // Validasi apakah ada filter yang dipilih
      if (!currentFilter.warehouse_asset_id && !currentFilter.start_date && !currentFilter.end_date) {
        toastr.warning('{{ lang("Please select at least one filter") }}');
        return;
      }

      showLoading();

      $.ajax({
        url: "{{ route('reports.export-stock-book-report') }}",
        type: "POST",
        data: {
          _token: "{{ csrf_token() }}",
          filters: currentFilter,
        },
        xhrFields: {
          responseType: 'blob'
        },
        success: function (blob, status, xhr) {
          hideLoading();
          const filename =
            xhr.getResponseHeader('Content-Disposition')
              ?.split('filename=')[1]
              ?.replace(/"/g, '') ||
            'Laporan_Buku_Persediaan_Gudang.xlsx';

          const url = window.URL.createObjectURL(blob);
          const a = document.createElement('a');
          a.href = url;
          a.download = filename;
          document.body.appendChild(a);
          a.click();

          window.URL.revokeObjectURL(url);
          a.remove();

          toastr.success('{{ lang("Export successful") }}');
        },
        error: function (err) {
          hideLoading();
          toastr.error('{{ lang("Export failed") }}');
          console.error(err);
        }
      });
    });

    $('#warehouseAsset').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.lms') }}" + '/warehouse?sort=created_at&order=desc',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.product_name,
              date: item.first_restock_date
          }
      })
    })).on('select2:select', function (e) {
        const selectedData = e.params.data;
        const firstRestockDate = selectedData.date;
        
        if (firstRestockDate && startDateInstance) {
            startDateInstance.setDate(firstRestockDate);
            if (endDateInstance) {
                endDateInstance.clear();
                endDateInstance.set('minDate', firstRestockDate);
            }
        }
    });
    
  });
</script>
@endsection

@section('content')
<div class="card">
  <div class="card-header">
    <h5>{{ lang('Stock Book Report') }}</h5>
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
            <th>{{ lang('Expired Date') }}</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td colspan="8" class="text-center">{{ lang('No data available') }}</td>
          </tr>
        </tbody>
        <tfoot class="table-maritime">
          <tr>
            <th colspan="4" class="text-end">{{ lang('Saldo Akhir') }}</th>
            <th class="text-end" id="totalIn">0</th>
            <th class="text-end" id="totalOut">0</th>
            <th class="text-end" id="totalBalance">0</th>
            <th></th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>
@endsection
