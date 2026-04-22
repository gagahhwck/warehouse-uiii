@extends('layouts/layoutMaster')

@section('title', 'Reports')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  const startDateFlatPickr = document.querySelector('#filterStartDate'),
        endDateFlatPickr = document.querySelector('#filterEndDate');
  let reportByPosition = null;
  let filter = {
    work_location: $('#filterWorklocation').val() || null,
    position: $('#filterPosition').val() || null,
    category_product: $('#filterCategoryProduct').val() || null,
    start_date: $('#startDate').val() || null,
    end_date: $('#endDate').val() || null,
  };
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

  function initReportTable(){
    if (reportByPosition) {
      reportByPosition.ajax.reload();
      return;
    }

    reportByPosition = $('#report-by-units-table').DataTable({
      processing: false,
      serverSide: true,
      searching: true,
      ordering: false,
      info: false,
      lengthChange: false,
      paging: false,
      dom: 't',
      ajax: function(data, callback){
        const orderColumns = {
          0: 'checkout_date',
          1: 'invoice_number',
          2: 'customer_name',
          3: 'product_name',
          4: 'quantity',
          5: 'unit_price',
          6: 'total_price',
          7: 'quartal',
          8: 'year',
        };
        let page = Math.floor(data.start / data.length) + 1;
        let keywords = data.search.value;
        let orderIndex  = data.order[0]?.column;
        let orderDir    = data.order[0]?.dir;
        let orderCol    = orderColumns[orderIndex];
  
        $.ajax({
          url: "{{ config('api.lms') }}" + "/invoice-detail/report-by-unit",
          data: {
            page: page,
            
            // filters
            ...(filter.work_location && { work_location_id: filter.work_location }),
            ...(filter.position && { position_id: filter.position }),
            ...(filter.category_product && { product_category: filter.category_product }),
            ...(filter.start_date && { start_date: filter.start_date }),
            ...(filter.end_date && { end_date: filter.end_date }),
            // ordering
            ...(orderCol && { order: orderCol }),
            ...(orderDir && { sort: orderDir }),
            // search
            ...(keywords && { q: keywords }),
          },
          type: "GET",
          dataType: "json",
          success: function(res){
            hideLoading();
            console.log(res);
            callback({
              draw: data.draw,
              recordsTotal: res.data.length,
              recordsFiltered: res.data.length,
              data: res.data
            });
          },
          error: function (xhr) {
            hideLoading();
            toastr.error(xhr.responseJSON?.message || 'Failed to fetch data');
            callback({
              draw: data.draw,
              recordsTotal: 0,
              recordsFiltered: 0,
              data: []
            });
          }
        });
      },
      columns: [
        { data: 'checkout_date', render: function(data, type, row) {
            const date = new Date(data);
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return date.toLocaleDateString('id-ID', options);
          }
        },
        { data: 'invoice_number', render: function(data, type, row) {
            if (row.invoice_pdf === null) {
              return data;
            } else {
              return `<a href="${row.invoice_pdf}" data-fancybox>${data}</a>`;
            }
          }
        },
        { 
          data: null,
          render: function(data, type, row) {
            return `<p class="mb-0 fw-bold">${data.customer_name}</p><span class="text-muted">${data.customer_position || '-'}</span>`;
          }
        },
        { data: 'product_name' },
        { data: 'quantity', className: 'text-center' },
        { data: 'unit_price', className: 'text-end', render: $.fn.dataTable.render.number('.', ',', 0) },
        { data: 'total_price', className: 'text-end', render: $.fn.dataTable.render.number('.', ',', 0) },
        { data: 'quartal', className: 'text-center' },
        { data: 'year', className: 'text-center' },
      ],
    });
  } 

  $(document).ready(function(){
    function initFilterPosition(orgverid, worklocationId = 0) {
      const $position = $('#filterPosition');

      // cek sudah select2 atau belum
      if ($position.hasClass('select2-hidden-accessible')) {
        $position.select2('destroy');
      }

      $position.empty();

      $position.select2(data_select2({
        placeholder: '{{ lang("Select Position") }}',
        allowClear: true,
        url: "{{ config('api.ema') }}" +
          '/3dc0984f96abc8947f046c225c87e47e/' +
          orgverid + '/' + worklocationId + '/0/0/1',
        callback: (response) => response.data.map(item => ({
          id: item.positionid,
          text: item.name
        }))
      }));
    }
    
    $.ajax({
      url: "{{ config('api.ema') }}" + '/4c76e10c981326a6fa92231afd15d068/0/1',
      type: "GET",
      dataType: "json",
      success: function(response){
        const orgverid = response.data[0].orgverid;
        $('#filterWorklocation').select2(data_select2({
          placeholder: '{{ lang("Select Work location") }}',
          allowClear: true,
          url: "{{ config('api.ema') }}" +
            '/64d4f7003b9cc79b015f2abad3be857d/' + orgverid + '/0/0/1',
          callback: (response) => response.data.map(item => ({
            id: item.worklocationid,
            text: item.name
          }))
        }));
        initFilterPosition(orgverid);
        $('#filterWorklocation').on('change', function () {
          const worklocationId = $(this).val() || 0;
          initFilterPosition(orgverid, worklocationId);
        });
      },
      error: function(err){
        toastr.error(err.responseJSON.message || 'Failed to fetch position data');
      }
    });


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

    $('#applyFilter').on('click', function(){
      filter.work_location = $('#filterWorklocation').val();
      filter.position = $('#filterPosition').val();
      filter.category_product = $('#filterCategoryProduct').val();
      filter.start_date = $('#filterStartDate').val();
      filter.end_date = $('#filterEndDate').val();
      showLoading();
      initReportTable();
    });
    
    $('#exportExcel').on('click', function(){
      if (!reportByPosition || reportByPosition.data().count() === 0) {
        toastr.warning('{{ lang("No data to export") }}');
        return;
      }

      showLoading();
      
      // Ambil data dari DataTable
      const tableData = reportByPosition.rows().data().toArray();
      
      // Kirim data via POST
      $.ajax({
        url: "{{ route('reports.export-order-by-units') }}",
        type: "POST",
        data: {
          _token: "{{ csrf_token() }}",
          data: tableData,
          filters: filter,
          work_location_name: $('#filterWorklocation option:selected').text() || 'All Work Locations',
          position_name: $('#filterPosition option:selected').text() || 'All Positions',
          category_product_name: $('#filterCategoryProduct option:selected').text() || 'All Categories',
        },
        xhrFields: {
          responseType: 'blob'
        },
        success: function(blob) {
          hideLoading();
          // Create download link
          const url = window.URL.createObjectURL(blob);
          const a = document.createElement('a');
          a.href = url;
          a.download = 'Laporan_Produk_Per_Unit_Kerja_' + new Date().toISOString().slice(0,10) + '.xlsx';
          document.body.appendChild(a);
          a.click();
          window.URL.revokeObjectURL(url);
          a.remove();
          toastr.success('{{ lang("Export successful") }}');
        },
        error: function(err) {
          hideLoading();
          toastr.error('{{ lang("Export failed") }}');
          console.error(err);
        }
      });
    });
    
    $('#resetFilter').on('click', function(){
      $('#filterPosition').val('').trigger('change');
      $('#filterWorklocation').val('').trigger('change');
      $('#filterCategoryProduct').val('').trigger('change');
      $('#filterStartDate').val('');
      $('#filterEndDate').val('');
      
      // Reset flatpickr
      if (startDateInstance) {
        startDateInstance.clear();
        startDateInstance.set('maxDate', null);
      }
      if (endDateInstance) {
        endDateInstance.clear();
        endDateInstance.set('minDate', null);
      }
      
      // Reset object filter
      filter = {
        unit: null,
        category_product: null,
        start_date: null,
        end_date: null,
      };
      
      // Disable apply filter button
      $('#applyFilter').prop('disabled', true);
      
      // Clear DataTable atau destroy kembali ke kondisi awal
      if (reportByPosition) {
        reportByPosition.clear().draw();
      }
      
      // Disable export button
      $('#exportExcel').prop('disabled', true);
    });
  });
</script>
@endsection

@section('content')
<div class="card">
  <div class="card-header">
    <h5>{{ lang('Report by Units') }}</h5>
  </div>
  <div class="card-body">
    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">{{ lang('Work Location') }}</label>
        <select class="form-select" id="filterWorklocation"></select>
      </div>
      <div class="col-md-6">
        <label class="form-label">{{ lang('Position') }}</label>
        <select class="form-select" id="filterPosition"></select>
      </div>
      {{-- <div class="col-md-4">
        <label class="form-label">{{ lang('Category Product') }}</label>
        <select class="form-select" id="filterCategoryProduct"></select>
      </div> --}}
      <div class="col-md-6">
        <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
        <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="filterStartDate" />
      </div>
      <div class="col-md-6">
        <label class="form-label">{{ lang('End Date') }} <span class="text-danger">*</span></label>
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
      <table class="table table-bordered" id="report-by-units-table">
        <thead class="table-maritime">
          <tr>
            <th>{{ lang('Checkout Date') }}</th>
            <th>{{ lang('Invoice') }}</th>
            <th>{{ lang('Customer Name') }}</th>
            <th>{{ lang('Product Name') }}</th>
            <th>{{ lang('Quantity') }}</th>
            <th>{{ lang('Unit Price'). ' (Rp)' }}</th>
            <th>{{ lang('Total Price'). ' (Rp)' }}</th>
            <th>{{ lang('Purchase Quarter') }}</th>
            <th>{{ lang('Year of Purchase') }}</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td colspan="9" class="text-center">{{ lang('No Data Available') }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
