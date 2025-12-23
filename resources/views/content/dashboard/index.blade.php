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

  showLoading();

  const now = new Date();
  const startOfMonth = new Date(now.getFullYear(), now.getMonth(), 1).toISOString().split('T')[0];
  const endOfMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0).toISOString().split('T')[0];
  $.ajax({
    url: "{{ config('api.lms') }}" + '/order?include=detail.warehouse&start_date=' + startOfMonth + '&end_date=' + endOfMonth,
    method: 'GET',
    success: function(res) {
      const orders = res.data || [];
      console.log(orders);

      const today = new Date().toISOString().split('T')[0];

      const todayTransactions = orders.filter(o => {
        const orderDate = new Date(o.created_at).toISOString().split('T')[0];
        return orderDate === today;
      }).length;

      const todaySales = orders.filter(o => {
        const orderDate = new Date(o.created_at).toISOString().split('T')[0];
        return o.status == '2' && orderDate === today;
      }).length;

      const todayExpenses = orders
        .filter(o => {
          const orderDate = new Date(o.created_at).toISOString().split('T')[0];
          return orderDate === today;
        })
        .reduce((sum, o) => {
          const orderTotal = o.detail?.reduce((subtotal, d) => {
            const harga = parseFloat((d.warehouse?.averange_price || "0").replace(/,/g, ""));
            const qty = parseFloat(d.quantity || 0);
            return subtotal + (harga * qty);
          }, 0);
          return sum + orderTotal;
        }, 0);



      // Update dashboard
      $('#totalTranscationToday').text(todayTransactions);
      $('#totalSalesToday').text(todaySales);
      $('#totalExpensesToday').text('Rp ' + todayExpenses.toLocaleString('id-ID'));
      $('#totalNetIncomeToday').text('Rp ' + (todayExpenses - todaySales).toLocaleString('id-ID'));

      // Data 7 hari terakhir
      function getLast7Days() {
        const days = [];
        for (let i = 6; i >= 0; i--) {
          const d = new Date();
          d.setDate(d.getDate() - i);
          days.push(d.toISOString().split('T')[0]);
        }
        return days;
      }

      const last7Days = getLast7Days();
      const penjualan7Hari = last7Days.map(date =>
        orders.filter(o => o.status == "2" && o.created_at.startsWith(date)).length
      );

      const labelTanggal = last7Days.map(d => {
        const date = new Date(d);
        return date.toLocaleDateString('id-ID', { weekday: 'short', day: '2-digit' });
      });

      // Chart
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
    },
    error: function(xhr, status, error) {
      console.error('Error fetching orders:', error);
      toastr.error('Gagal memuat data dashboard.');
    },
    complete: function() {
      hideLoading();
    }
  });

  function monthOptions() {
    const monthNames = [
      '{{ lang("January") }}', '{{ lang("February") }}', '{{ lang("March") }}', '{{ lang("April") }}', '{{ lang("May") }}', '{{ lang("June") }}',
      '{{ lang("July") }}', '{{ lang("August") }}', '{{ lang("September") }}', '{{ lang("October") }}', '{{ lang("November") }}', '{{ lang("December") }}'
    ];
    return monthNames.map((name, index) => ({
      id: index + 1,
      text: name
    }));
  }

  $(document).ready(function() {
    $('#mode').change(function() {
      if ($(this).val() == 'auto') {
        $('#operational-time').removeClass('d-none');
        $('#store-status').addClass('d-none');
      } else {
        $('#operational-time').addClass('d-none');
        $('#store-status').removeClass('d-none');
      }
    });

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
      placeholder: '{{ lang("Select Month") }}',
      data: monthOptions()
    }).val(now.getMonth() + 1).trigger('change');

    // Update selected month text
    $('#filterMonth').on('change', function() {
      const selectedMonthId = $(this).val();
      const selectedMonthText = $(this).find('option:selected').text();
      $('#selectedMonth').text(selectedMonthText);
    });

    // Set initial month text
    const initialMonthText = monthOptions()[now.getMonth()].text;
    $('#selectedMonth').text(initialMonthText);

    ajax_submit('#warehouse-setting', (response) => location.reload());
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
        
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h5>{{ lang('Top 5 Employees Who Frequently Checkout') }}</h5>
  </div>
  <div class="card-body">
    <table class="table table-bordered">
      <thead class="table-maritime">
        <tr>
          <th>{{ lang("Invoice") }}</th>
          <th>{{ lang("Employee Name") }}</th>
          <th>{{ lang("Checkout Count") }}</th>
        </tr>
      </thead>
      <tbody>
        <!-- Top 5 items will be populated here -->
      </tbody>

    </table>
  </div>
</div>

<!-- Loading Overlay -->
  <div id="loadingOverlay"
      style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
              background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
    <div style="position:relative; top:40%;">
      <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="Loading UIII" width="200">
    </div>
  </div>
@endsection
