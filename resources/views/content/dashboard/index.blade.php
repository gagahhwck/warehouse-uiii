@extends('layouts/layoutMaster')
@section('title', 'Dashboard')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const months = [
    { id: 1, text: 'January' },
    { id: 2, text: 'February' },
    { id: 3, text: 'March' },
    { id: 4, text: 'April' },
    { id: 5, text: 'May' },
    { id: 6, text: 'June' },
    { id: 7, text: 'July' },
    { id: 8, text: 'August' },
    { id: 9, text: 'September' },
    { id: 10, text: 'October' },
    { id: 11, text: 'November' },
    { id: 12, text: 'December' }
  ];

  function loadDashboardData(unit, month, year) {
    showLoading();
    $.ajax({
      url: "{{ config('api.lms') }}/dashboard-logistic" + (unit ? `?unit=${unit}&month=${month}&year=${year}` : `?month=${month}&year=${year}`),
      type: "GET",
      success: function(response) {
        hideLoading();
        const summary = response.data.summary;
        const sales_last_7_days = response.data.penjualan_7_hari_terakhir;
        const top_5_items = response.data.top_5_barang;
        $('#totalTranscationToday').text(summary.total_transactions_today || 0);
        $('#totalSalesToday').text(formatRupiah(summary.total_sales_today || 0));
        $('#totalExpensesToday').text(formatRupiah(summary.total_expenses_today || 0));
        $('#totalNetIncomeToday').text(formatRupiah(summary.net_income_today || 0));
        $('#selectedMonth').text(months.find(m => m.id == month).text);

        // Generate last 7 days labels
        const last7Days = [];
        for (let i = 6; i >= 0; i--) {
          const d = new Date();
          d.setDate(d.getDate() - i);
          last7Days.push(d.toISOString().split('T')[0]);
        }
        
        const labelTanggal = last7Days.map(d => {
          const date = new Date(d);
          return date.toLocaleDateString('id-ID', { weekday: 'short', day: '2-digit' });
        });

        const penjualan7Hari = sales_last_7_days.map(d => d.total_sales || 0);

        // Render Bar Chart for Sales Last 7 Days
        new Chart(document.getElementById('analyticsBarChart'), {
          type: 'line',
          data: {
            labels: labelTanggal,
            datasets: [{
              label: 'Jumlah Penjualan',
              data: penjualan7Hari,
              borderColor: '#007bff',
              backgroundColor: 'rgba(0,123,255,0.1)',
              fill: true,
              tension: 0.3,
              pointRadius: 4,
              pointHoverRadius: 6
            }]
          },
          options: {
            responsive: true,
            plugins: {
              legend: { display: false },
              title: {
                display: true,
                text: 'Tren Penjualan 7 Hari Terakhir'
              }
            },
            scales: {
              x: { title: { display: true, text: 'Tanggal' }},
              y: { title: { display: true, text: 'Jumlah' }, beginAtZero: true }
            }
          }
        });

        // Render Top 5 Items
        const top5List = $('#top5ItemsList');
        top5List.empty();
        
        if (top_5_items && top_5_items.length > 0) {
          top_5_items.forEach(item => {
            const listItem = `
              <li class="list-group-item d-flex justify-content-between align-items-start">
                <div class="ms-2 me-auto">
                  <div class="fw-bold">${item.product_name}</div>
                  ${item.product_code || ''}
                </div>
                <span class="badge bg-primary rounded-pill">${item.jumlah_checkout || 0}</span>
              </li>
            `;
            top5List.append(listItem);
          });
        } else {
          top5List.append(`
            <li class="list-group-item">
              {{ lang("No data available") }}
            </li>
          `);
        }
      }, error: function(err) {
        hideLoading();
        toastr.error(err.responseJSON.message || 'Failed to fetch dashboard data');
      }
    })
  }

  $(document).ready(function() {
    loadDashboardData($('#filterUnit').val(), $('#filterMonth').val() || new Date().getMonth() + 1, $('#filterYear').val() || new Date().getFullYear());

    $.ajax({
      url: "{{ config('api.ema') }}" + '/4c76e10c981326a6fa92231afd15d068/0/1',
      type: "GET",
      dataType: "json",
      success: function(response){
        hideLoading();
        const orgverid = response.data[0].orgverid;
        $('#filterUnit').select2(data_select2({
          placeholder: '{{ lang("Select Unit") }}',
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
        toastr.error(err.responseJSON.message || 'Failed to fetch unit data');
      }
    });

    $('#filterMonth').select2({
      data: months,
      width: '100%'
    }).val(new Date().getMonth() + 1).trigger('change');

    $('#filterUnit, #filterMonth').on('change', function() {
      const unit = $('#filterUnit').val();
      const month = $('#filterMonth').val();
      const year = $('#filterYear').val();
      loadDashboardData(unit, month, year);
    });
  });
</script>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-2">
  <div>
    <h5 class="mb-0">{{ lang('Transactions Today') }}</h5>
  </div>
  <div class="d-flex gap-2">
    <div style="min-width: 250px;">
      <label class="form-label">{{ lang('Unit') }}</label>
      <select class="form-select" name="unit_id" id="filterUnit"></select>
    </div>
    <div>
      <label class="form-label">{{ lang('Month') }}</label>
      <select class="form-select" name="" id="filterMonth"></select>
    </div>
    <div>
      <label class="form-label">{{ lang('Year') }}</label>
      <input type="text" class="form-control" id="filterYear" value="{{ date('Y') }}" readonly>
    </div>
  </div>
</div>
<div class="row mb-4">
  <div class="col-lg-3 col-md-6 col-sm-6 mb-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <div class="avatar">
              <span class="avatar-initial rounded-circle bg-label-primary"><i class='bx bx-user fs-4'></i></span>
            </div>
            <div class="card-info">
              <h5 class="card-title mb-0 me-2" id="totalTranscationToday"></h5>
              <small class="text-muted">{{ lang("Total Transactions") }}</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 mb-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <div class="avatar">
              <span class="avatar-initial rounded-circle bg-label-warning"><i class='bx bx-dollar fs-4'></i></span>
            </div>
            <div class="card-info">
              <h5 class="card-title mb-0 me-2" id="totalSalesToday"></h5>
              <small class="text-muted">{{ lang("Total Sales") }}</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 mb-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <div class="avatar">
              <span class="avatar-initial rounded-circle bg-label-success"><i class='bx bx-wallet fs-4'></i></span>
            </div>
            <div class="card-info">
              <h5 class="card-title mb-0 me-2" id="totalExpensesToday"></h5>
              <small class="text-muted">{{ lang("Total Expenses") }}</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 mb-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <div class="avatar">
              <span class="avatar-initial rounded-circle bg-label-danger"><i class='bx bx-cart fs-4'></i></span>
            </div>
            <div class="card-info">
              <h5 class="card-title mb-0 me-2" id="totalNetIncomeToday"></h5>
              <small class="text-muted">{{ lang("Net Income") }}</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-8">
    <h5>{{ lang("Sales Last 7 Days") }}</h5>
    <div class="card mb-3">
      <div class="card-body">
        <canvas id="analyticsBarChart" height="100"></canvas>
      </div>
    </div>
  </div>
  <div class="col-4">
    <h5>{{ lang("Top 5 Items out this") }} <span id="selectedMonth"></span></h5>
    <div class="card mb-3">
      <div class="card-body">
        <ol class="list-group list-group-numbered" id="top5ItemsList">
          {{-- <li class="list-group-item d-flex justify-content-between align-items-start">
            <div class="ms-2 me-auto">
              <div class="fw-bold">Subheading</div>
              Cras justo odio
            </div>
            <span class="badge bg-primary rounded-pill">14</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div class="ms-2 me-auto">
              <div class="fw-bold">Subheading</div>
              Cras justo odio
            </div>
            <span class="badge bg-primary rounded-pill">14</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div class="ms-2 me-auto">
              <div class="fw-bold">Subheading</div>
              Cras justo odio
            </div>
            <span class="badge bg-primary rounded-pill">14</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div class="ms-2 me-auto">
              <div class="fw-bold">Subheading</div>
              Cras justo odio
            </div>
            <span class="badge bg-primary rounded-pill">14</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div class="ms-2 me-auto">
              <div class="fw-bold">Subheading</div>
              Cras justo odio
            </div>
            <span class="badge bg-primary rounded-pill">14</span>
          </li> --}}
        </ol>
      </div>
    </div>
  </div>
</div>
@endsection
