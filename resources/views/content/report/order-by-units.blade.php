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
  let reportByUnits;
  let filter = {
    position: null,
    work_location: null,
    quartal: null,
    year: null,
    category_product: null,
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

  // function initReportByUnitsTable() {
  //   showLoading();
  //   $.ajax({
  //     url: "{{ config('api.lms') }}" + "/invoice-detail/report-by-unit" +
  //       `?work_location_id=${filter.unit || ''}` +
  //       `&product_quartal=${filter.quartal || ''}` +
  //       `&product_year=${filter.year || ''}` +
  //       `&product_category=${filter.category_product || ''}` +
  //       `&start_date=${filter.start_date || ''}` +
  //       `&end_date=${filter.end_date || ''}`,
  //     type: "GET",
  //     dataType: "json",
  //     success: function(res){
  //       hideLoading();
  //       const data = res.data;
  //       console.log(data);
  //       if (!reportByUnits) {
  //         reportByUnits = $('#report-by-units-table').DataTable({
  //           data: data,
  //           columns: [
  //             { data: 'checkout_date', render: function(data, type, row) {
  //                 const date = new Date(data);
  //                 const options = { year: 'numeric', month: 'long', day: 'numeric' };
  //                 return date.toLocaleDateString('id-ID', options);
  //               }
  //             },
  //             { data: 'invoice_number'},
  //             { 
  //               data: null,
  //               render: function(data, type, row) {
  //                 return `<p class="mb-0 fw-bold">${data.customer_name}</p><span class="text-muted">${data.customer_position || '-'}</span>`;
  //               }
  //             },
  //             { data: 'product_name' },
  //             { data: 'quantity', className: 'text-center' },
  //             { data: 'unit_price', className: 'text-end', render: $.fn.dataTable.render.number('.', ',', 0) },
  //             { data: 'total_price', className: 'text-end', render: $.fn.dataTable.render.number('.', ',', 0) },
  //             { data: 'quartal', className: 'text-center' },
  //             { data: 'year', className: 'text-center' },
  //           ],
  //           destroy: true,
  //           lengthMenu: [10, 25, 50, 100],
  //           pageLength: 10,
  //         });
  //       } else {
  //         reportByUnits.clear().rows.add(data).draw();
  //       }
        
  //       // Enable export button jika ada data
  //       if (data.length > 0) {
  //         $('#exportExcel').prop('disabled', false);
  //       } else {
  //         $('#exportExcel').prop('disabled', true);
  //       }
  //     },
  //     error: function(err){
  //       hideLoading();
  //       console.log(err);
  //     }
  //   });
  // }

  $(document).ready(function(){
    $('#applyFilter').prop('disabled', true);
    $('#exportExcel').prop('disabled', true);

    $('#filterYear').append(`<option value="">{{ lang("All Year") }}</option>`);
    const currentYear = new Date().getFullYear();
    for (let i = currentYear; i >= currentYear - 5; i--) {
      $('#filterYear').append(`<option value="${i}">${i}</option>`);
    }

    $.ajax({
      url: "{{ config('api.ema') }}" + '/4c76e10c981326a6fa92231afd15d068/0/1',
      type: "GET",
      dataType: "json",
      success: function(response){
        hideLoading();
        const orgverid = response.data[0].orgverid;
        $('#filterPosition').select2(data_select2({
          placeholder: '{{ lang("Select Position") }}',
          url: "{{ config('api.ema') }}" + '/64d4f7003b9cc79b015f2abad3be857d/' + orgverid + '/0/0/1',
          callback: (response) => response.data.map(function(item) {
            return {
                id: item.worklocationid,
                text: item.name,
            }
          })
        }));
      },
      error: function(err){
        hideLoading();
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

    $('#report-by-units-table').dataTable({
      processing: true,
      serverSide: true,
      searching: true,
      ordering: false,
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
            ...(filter.quartal && { product_quartal: filter.quartal }),
            ...(filter.year && { product_year: filter.year }),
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
            console.log(res);
            callback({
              draw: data.draw,
              recordsTotal: res.total,
              recordsFiltered: res.total,
              data: res.data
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
        { data: 'invoice_number'},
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

    $('#filterPosition, #filterQuartal, #filterYear, #filterCategoryProduct, #filterStartDate, #filterEndDate').on('change', function(){
      const hasValue = $('#filterPosition').val() || $('#filterQuartal').val() || $('#filterYear').val() || $('#filterCategoryProduct').val() || $('#filterStartDate').val() || $('#filterEndDate').val();
      if (hasValue) {
        $('#applyFilter').prop('disabled', false);
      } else {
        $('#applyFilter').prop('disabled', true);
      }
    });

    $('#applyFilter').on('click', function(){
      filter.position = $('#filterPosition').val();
      filter.work_location = $('#filterPosition').val();
      filter.quartal = $('#filterQuartal').val();
      filter.year = $('#filterYear').val();
      filter.category_product = $('#filterCategoryProduct').val();
      filter.start_date = $('#filterStartDate').val();
      filter.end_date = $('#filterEndDate').val();
    });
    
    $('#exportExcel').on('click', function(){
      if (!reportByUnits || reportByUnits.data().count() === 0) {
        toastr.warning('{{ lang("No data to export") }}');
        return;
      }

      showLoading();
      
      // Ambil data dari DataTable
      const tableData = reportByUnits.rows().data().toArray();
      
      // Ambil nama posisi
      const positionText = $('#filterPosition option:selected').text() || 'All Positions';
      
      // Kirim data via POST
      $.ajax({
        url: "{{ route('reports.export-order-by-units') }}",
        type: "POST",
        data: {
          _token: "{{ csrf_token() }}",
          data: tableData,
          filters: filter,
          unit_name: unitText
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
      $('#filterQuartal').val('');
      $('#filterYear').val('');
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
        quartal: null,
        year: null,
        category_product: null,
        start_date: null,
        end_date: null,
      };
      
      // Disable apply filter button
      $('#applyFilter').prop('disabled', true);
      
      // Clear DataTable atau destroy kembali ke kondisi awal
      if (reportByUnits) {
        reportByUnits.clear().draw();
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
      <div class="col-md-4">
        <label class="form-label">{{ lang('Unit') }}</label>
        <select class="form-select" id="filterPosition\"></select>
      </div>
      <div class="col-md-4">
        <label class="form-label">{{ lang('Quartal') }}</label>
        <select class="form-select" id="filterQuartal">
          <option value="">{{ lang('All Quartal') }}</option>
          <option value="1">Q1</option>
          <option value="2">Q2</option>
          <option value="3">Q3</option>
          <option value="4">Q4</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">{{ lang('Year') }}</label>
        <select class="form-select" id="filterYear"></select>
      </div>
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
      <table class="table table-bordered" id="report-by-units-table">
        <thead class="table-maritime">
          <tr>
            <th>{{ lang('Checkout Date') }}</th>
            <th>{{ lang('Invoice') }}</th>
            <th>{{ lang('Customer Name') }}</th>
            <th>{{ lang('Product Name') }}</th>
            <th>{{ lang('Quantity') }}</th>
            <th>{{ lang('Unit Price') }}</th>
            <th>{{ lang('Total Price') }}</th>
            <th>{{ lang('Quartal') }}</th>
            <th>{{ lang('Year') }}</th>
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
