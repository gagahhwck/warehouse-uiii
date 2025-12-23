@extends('layouts/layoutMaster')

@section('title', 'Reports')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('page-style')
<style>
  #warehouseReportTable thead th {
    cursor: default !important;
    pointer-events: none !important;
  }

  #warehouseReportTable thead th.sorting,
  #warehouseReportTable thead th.sorting_asc,
  #warehouseReportTable thead th.sorting_desc {
    background-image: none !important;
    cursor: default !important;
    pointer-events: none !important;
  }

  #warehouseReportTable thead th::before,
  #warehouseReportTable thead th::after {
    display: none !important;
  }

  #warehouseReportTable tbody td:nth-child(4),
  #warehouseReportTable tbody td:nth-child(6),
  #warehouseReportTable tbody td:nth-child(8),
  #warehouseReportTable tbody td:nth-child(10) {
    text-align: right;
  }


  .bg-category-row {
    background-color: #f2f2f2 !important;
    font-weight: 600;
  }

  .bg-total-row {
    background-color: #e9ecef !important;
  }
</style>
@endsection

@section('page-script')
<script>
  let warehouseReportData = null;
  let filter = {
    category_product: null,
    start_date: null,
    end_date: null,
  };

  const startDateFlatPickr = document.querySelector('#filterStartDate'),
        endDateFlatPickr = document.querySelector('#filterEndDate');

  let startDateInstance, endDateInstance;

  function loadWarehouseReportTable(filter = {}) {
    showLoading();
    const url =
      "{{ config('api.lms') }}" +
      "/warehouse-batches/report-by-category" +
      `?category=${filter.category_product || ''}` +
      `&start_date=${filter.start_date || ''}` +
      `&end_date=${filter.end_date || ''}`;

    $.ajax({
      url: url,
      type: 'GET',
      success: function (res) {
        if (!res.success) return;
        renderWarehouseReport(res.data);
        warehouseReportData = res.data;
        hideLoading();
      },
      error: function () {
        Swal.fire('Error', 'Failed to load warehouse report data.', 'error');
        hideLoading();
      }
    });
  }

  let warehouseReportTable = $('#warehouseReportTable').DataTable({
    paging: false,
    searching: false,
    ordering: false,
    info: false,
    responsive: true
  });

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

  function formatCurrency(value) {
    return new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      minimumFractionDigits: 0
    }).format(value || 0);
  }

  function renderWarehouseReport(categories) {
    const table = $('#warehouseReportTable').DataTable();
    table.clear();

    if (!Array.isArray(categories)) return;

    categories.forEach(category => {

      // ===== Header Category =====
      const rowNode = table.row.add([
        `<strong>${category.category_name}</strong>`,
        '', '', '', '', '', '', '', '', ''
      ]).draw(false).node();

      $(rowNode).addClass('bg-category-row');

      // ===== Items =====
      if (Array.isArray(category.items)) {
        category.items.forEach(item => {
          const rowNode = table.row.add([
            item.product_code,
            item.product_name,
            `<span class="text-center d-block">${item.first_balance_qty}</span>`,
            `<span class="text-end d-block">${formatCurrency(item.first_balance_value)}</span>`,
            `<span class="text-center d-block">${item.incoming_qty}</span>`,
            `<span class="text-end d-block">${formatCurrency(item.incoming_value)}</span>`,
            `<span class="text-center d-block">${item.outcoming_qty}</span>`,
            `<span class="text-end d-block">${formatCurrency(item.outcoming_value)}</span>`,
            `<span class="text-center d-block">${item.closing_balance_qty}</span>`,
            `<span class="text-end d-block">${formatCurrency(item.closing_balance_value)}</span>`,
          ]).node();
          $(rowNode);
        });
      }

      // ===== Totals =====
      if (category.totals) {
        const totalRowNode = table.row.add([
          `<strong>Jumlah Persediaan ${category.category_name}</strong>`,
          '',
          `<strong><span class="text-center d-block">${category.totals.first_balance_qty}</span></strong>`,
          `<strong><span class="text-end d-block">${formatCurrency(category.totals.first_balance_value)}</span></strong>`,
          `<strong><span class="text-center d-block">${category.totals.incoming_qty}</span></strong>`,
          `<strong><span class="text-end d-block">${formatCurrency(category.totals.incoming_value)}</span></strong>`,
          `<strong><span class="text-center d-block">${category.totals.outcoming_qty}</span></strong>`,
          `<strong><span class="text-end d-block">${formatCurrency(category.totals.outcoming_value)}</span></strong>`,
          `<strong><span class="text-center d-block">${category.totals.closing_balance_qty}</span></strong>`,
          `<strong><span class="text-end d-block">${formatCurrency(category.totals.closing_balance_value)}</span></strong>`
        ]).node();

        const $row = $(totalRowNode);
        const $cells = $row.find('td');

        $cells.eq(0)
          .attr('colspan', 2)
          .addClass('fw-bold text-end');

        $cells.eq(1).remove();

        $row.addClass('bg-total-row');
      }
    });
    table.draw(false);
  }

  $(document).ready(function(){
    $('#applyFilter').prop('disabled', true);
    $('#exportExcel').prop('disabled', true);

    $('#filterCategoryProduct').select2(data_select2({
      placeholder: '{{ lang("Select Category") }}',
      url: "{{ config('api.ais') }}" + '/code-item?filters[class]=1',
      callback: (response) => response.data.map(function(item) {
        return {
          id: item.generate_code,
          text: item.name + ' - ' + item.generate_code,
        }
      })
    }));

    $('#filterCategoryProduct, #filterStartDate, #filterEndDate').on('change', function(){
      const hasValue =  $('#filterCategoryProduct').val() || $('#filterStartDate').val() || $('#filterEndDate').val();
      if (hasValue) {
        $('#applyFilter').prop('disabled', false);
      } else {
        $('#applyFilter').prop('disabled', true);
      }
    });

    $('#applyFilter').on('click', function(){
      filter.category_product = $('#filterCategoryProduct').val();
      filter.start_date = $('#filterStartDate').val();
      filter.end_date = $('#filterEndDate').val();
      loadWarehouseReportTable(filter);
      $('#exportExcel').prop('disabled', false);
    });

    $('#resetFilter').on('click', function(){
      $('#filterCategoryProduct').val(null).trigger('change');
      $('#filterStartDate').flatpickr().clear();
      $('#filterEndDate').flatpickr().clear();
      filter = {
        category_product: null,
        start_date: null,
        end_date: null,
      };
      loadWarehouseReportTable();
      $('#applyFilter').prop('disabled', true);
      $('#exportExcel').prop('disabled', true);
    });

    $('#exportExcel').on('click', function () {
      if (!warehouseReportData || warehouseReportData.length === 0) {
        toastr.warning('{{ lang("No data to export") }}');
        return;
      }

      showLoading();

      $.ajax({
        url: "{{ route('reports.export-warehouse-report') }}",
        type: "POST",
        data: {
          data: warehouseReportData, // 🔥 DATA ASLI
          filters: filter,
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
            'Laporan_Persediaan_Gudang.xlsx';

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
        <label class="form-label">{{ lang('Category Product') }}</label>
        <select class="form-select" id="filterCategoryProduct"></select>
      </div>
      <div class="col-md-4">
        <label class="form-label">{{ lang('Start Date') }}</label>
        <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="filterStartDate" />
      </div>
      <div class="col-md-4">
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
      <table class="table table-bordered" id="warehouseReportTable">
        <thead class="table-maritime">
          <tr>
            <th rowspan="2" class="text-center align-middle">{{ lang('Product Code') }}</th>
            <th rowspan="2" class="text-center align-middle">{{ lang('Product Name') }}</th>
            <th colspan="2" class="text-center">{{ lang('First Balance') }}</th>
            <th colspan="2" class="text-center">{{ lang('Incoming') }}</th>
            <th colspan="2" class="text-center">{{ lang('Outcoming') }}</th>
            <th colspan="2" class="text-center">{{ lang('Closing Balance') }}</th>
          </tr>
          <tr class="text-center">
            <th>{{ lang('Quantity') }}</th>
            <th>{{ lang('Value') }}</th>
            <th>{{ lang('Quantity') }}</th>
            <th>{{ lang('Value') }}</th>
            <th>{{ lang('Quantity') }}</th>
            <th>{{ lang('Value') }}</th>
            <th>{{ lang('Quantity') }}</th>
            <th>{{ lang('Value') }}</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>
@endsection
