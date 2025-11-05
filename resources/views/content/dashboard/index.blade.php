@extends('layouts/layoutMaster')
@section('title', 'Dashboard')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  function showLoading() {
    $('#loadingOverlay').fadeIn(200);
  };

  function hideLoading() {
    $('#loadingOverlay').fadeOut(200);
  };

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

    ajax_submit('#warehouse-setting', (response) => location.reload());
  });


</script>
@endsection

@section('content')
<h5>Penjualan Hari Ini</h5>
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
              <small class="text-muted">Total Transaksi</small>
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
              <small class="text-muted">Total Penjualan</small>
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
              <small class="text-muted">Total Pengeluaran</small>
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
              <small class="text-muted">Pendapatan Bersih</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<h5>Penjualan 7 Hari Terakhir</h5>
<div class="card mb-3">
  <div class="card-body">
    <canvas id="analyticsBarChart" height="100"></canvas>
  </div>
</div>
<div class="accordion accordion-header-primary" id="accordionStyle1">
  <div class="accordion-item card">
    <h2 class="accordion-header">
      <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionStyle1-1" aria-expanded="false">
        Warehouse Status
      </button>
    </h2>

    <div id="accordionStyle1-1" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
      <div class="accordion-body">
        <form id="warehouse-setting" action="{{ api_url('lms','/warehouse-setting') }}" method="POST">
          @csrf
          <div class="row mb-3">
            <label class="col-sm-2 col-form-label">Mode</label>
            <div class="col-sm-10">
              <select name="mode" id="mode" class="form-select">
                <option value="auto" {{ $status->mode == 'auto' ? 'selected' : '' }}>Auto</option>
                <option value="manual" {{ $status->mode == 'manual' ? 'selected' : '' }}>Manual</option>
              </select>
            </div>
          </div>
          <div class="row mb-3 {{ $status->mode == 'auto' ? '' : 'd-none' }}" id="operational-time">
            <label class="col-sm-2 col-form-label">Jam Operasional</label>
            <div class="col-sm-10">
              <div class="input-group">
                <input type="time" name="open_time" class="form-control" value="{{ $status->open_time }}" />
                <input type="time" name="close_time" class="form-control" value="{{ $status->close_time }}" />
              </div>
            </div>
          </div>
          <div class="row mb-3 {{ $status->mode == 'auto' ? 'd-none' : '' }}" id="store-status">
            <label class="col-sm-2 col-form-label">Status</label>
            <div class="col-sm-10">
              <select name="manual_status" class="form-select">
                <option value="open" {{ $status->mode == 'open' ? 'selected' : '' }}>Buka</option>
                <option value="close" {{ $status->mode == 'close' ? 'selected' : '' }}>Tutup</option>
              </select>
            </div>
          </div>
          <div class="row mb-3">
            <label class="col-sm-2 col-form-label">In Charge</label>
            <div class="col-sm-10">
              <input type="text" readonly class="form-control-plaintext" value="{{ $status->person_in_charge?->mapping_employee_user?->employee?->fullname ?? '' }}" />
            </div>
          </div>
          <div class="row justify-content-end">
            <div class="col-sm-10">
              <button type="submit" class="btn btn-primary">Update</button>
            </div>
          </div>
        </form>
      </div>
    </div>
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
