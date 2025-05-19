@extends('layouts/layoutMaster')
@section('title', 'Dashboard')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
@endsection

@section('page-script')
<script>
  function showLoading() {
    $('#loading-indicator').fadeIn(200);
  }

  function hideLoading() {
      $('#loading-indicator').fadeOut(200);
  }

  function fetchData(url, method = 'GET', data = {}, successCallback, errorCallback) {
    showLoading();
    console.time('AJAX Request');
      $.ajax({
          url: apiUrl + url,
          method: method,
          data: data,
          success: function(response) {
            console.timeEnd('AJAX Request');
            hideLoading();
            successCallback(response);
          },
          error: function(err) {
            hideLoading();
            if (errorCallback) {
                errorCallback(err);
            } else {
                console.error("AJAX Error:", err);
            }
        }
      });
  }

  fetchData('/warehouse?get_all=true', 'GET', {}, function(response){
    warehouseData = response.data;
    $('#total-product').html(warehouseData.length);
  });

  fetchData('/warehouse-invoices?include=detail.warehouse&get_all=true', 'GET', {}, function(response){
    salesData = response.data;
    $('#total-sales').html(salesData.length);
    let totalRevenue = 0;
    salesData.forEach(sale => {
      if (Array.isArray(sale.detail)) {
        sale.detail.forEach(detail => {
          const quantity = parseFloat(detail.quantity) || 0;
          const avgPrice = detail.warehouse && detail.warehouse.averange_price ? parseFloat(detail.warehouse.averange_price.toString().replace(/,/g, '')) : 0;
          totalRevenue += quantity * avgPrice;
        });
      }
    });
    let formattedRevenue = totalRevenue.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' }).replace(/,00$/, '');
    $('#total-revenue').html(formattedRevenue);
  });

  fetchData('/warehouse-batches?get_all=true', 'GET', {}, function(response){
    batchData = response.data;
    let totalCost = batchData.reduce((sum, batch) => sum + (parseFloat(batch.total_price) || 0), 0);
    let formattedCost = totalCost.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' }).replace(/,00$/, '');
    $('#total-cost').html(formattedCost);
  });

  (function () {
    let cardColor, headingColor, axisColor, borderColor, shadeColor;

    if (isDarkStyle) {
      cardColor = config.colors_dark.cardColor;
      headingColor = config.colors_dark.headingColor;
      axisColor = config.colors_dark.axisColor;
      borderColor = config.colors_dark.borderColor;
      shadeColor = 'dark';
    } else {
      cardColor = config.colors.white;
      headingColor = config.colors.headingColor;
      axisColor = config.colors.axisColor;
      borderColor = config.colors.borderColor;
      shadeColor = 'light';
    }

    // Order Summary - Area Chart
    // --------------------------------------------------------------------
    const orderSummaryEl = document.querySelector('#orderSummaryChart'),
      orderSummaryConfig = {
        chart: {
          height: 230,
          type: 'area',
          toolbar: false,
          dropShadow: {
            enabled: true,
            top: 18,
            left: 2,
            blur: 3,
            color: config.colors.primary,
            opacity: 0.15
          }
        },
        markers: {
          size: 6,
          colors: 'transparent',
          strokeColors: 'transparent',
          strokeWidth: 4,
          discrete: [
            {
              fillColor: cardColor,
              seriesIndex: 0,
              dataPointIndex: 9,
              strokeColor: config.colors.primary,
              strokeWidth: 4,
              size: 6,
              radius: 2
            }
          ],
          hover: {
            size: 7
          }
        },
        series: [
          {
            data: [15, 18, 13, 19, 16, 31, 18, 26, 23, 39]
          }
        ],
        dataLabels: {
          enabled: false
        },
        stroke: {
          curve: 'smooth',
          lineCap: 'round'
        },
        colors: [config.colors.primary],
        fill: {
          type: 'gradient',
          gradient: {
            shade: shadeColor,
            shadeIntensity: 0.8,
            opacityFrom: 0.7,
            opacityTo: 0.25,
            stops: [0, 95, 100]
          }
        },
        grid: {
          show: true,
          borderColor: borderColor,
          padding: {
            top: -15,
            bottom: -10,
            left: 15,
            right: 10
          }
        },
        xaxis: {
          categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct','Nov', 'Dec'],
          labels: {
            offsetX: 0,
            style: {
              colors: axisColor,
              fontSize: '13px'
            }
          },
          axisBorder: {
            show: false
          },
          axisTicks: {
            show: false
          },
          lines: {
            show: false
          }
        },
        yaxis: {
          labels: {
            offsetX: 7,
            formatter: function (val) {
              return 'Rp' + val;
            },
            style: {
              fontSize: '13px',
              colors: axisColor
            }
          },
          min: 0,
          max: 100,
          tickAmount: 5
        }
      };
    if (typeof orderSummaryEl !== undefined && orderSummaryEl !== null) {
      const orderSummary = new ApexCharts(orderSummaryEl, orderSummaryConfig);
      orderSummary.render();
    }

  })();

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
<h3 class="card-title">Welcome to {{ config('variables.templateDescription') }}</h3>
<div class="row">
  <!-- Weekly Order Summary -->
  <div class="col-xl-8 col-12 mb-4">
    <div class="card">
      <div class="row row-bordered m-0">
        <!-- Order Summary -->
        <div class="col-md-8 col-12 px-0">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Weekly Order Summary</h5>
          </div>
          <div class="card-body p-0">
            <div id="orderSummaryChart"></div>
          </div>
        </div>
        <!-- Sales History -->
        <div class="col-md-4 col-12 px-0">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Sales Overview</h5>
          </div>
          <div class="card-body">
            <h6 class="mt-1">Last Week</h6>
            <p class="mb-4">Performance 45% 🤩 better compare to last month</p>
            <ul class="list-unstyled m-0 pt-0">
              <li class="mb-4">
                <div class="d-flex align-items-center mb-2">
                  <div class="avatar avatar-sm flex-shrink-0 me-2">
                    <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-trending-up"></i></span>
                  </div>
                  <div>
                    <p class="mb-0 lh-1 text-muted text-nowrap">Earnings This Month</p>
                    <small class="fw-semibold text-nowrap">$84,789</small>
                  </div>
                </div>
                <div class="progress" style="height:6px;">
                  <div class="progress-bar bg-primary" style="width: 75%" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </li>
              <li>
                <div class="d-flex align-items-center mb-2">
                  <div class="avatar avatar-sm flex-shrink-0 me-2">
                    <span class="avatar-initial rounded bg-label-success"><i class="bx bx-dollar"></i></span>
                  </div>
                  <div>
                    <p class="mb-0 lh-1 text-muted text-nowrap">Average Daily Sales</p>
                    <small class="fw-semibold text-nowrap">$12,398</small>
                  </div>
                </div>
                <div class="progress" style="height:6px;">
                  <div class="progress-bar bg-success" style="width: 75%" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--/ Weekly Order Summary -->

  <!-- Latest Update -->
  <div class="col-md-6 col-lg-6 col-xl-4 col-xl-4 mb-4">
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between mb-3">
        <h5 class="card-title mb-0">Latest Update</h5>
      </div>
      <div class="card-body">
        <ul class="p-0 m-0">
          <li class="d-flex mb-4">
            <div class="avatar avatar-sm flex-shrink-0 me-3">
              <span class="avatar-initial rounded-circle bg-label-primary"><i class='bx bx-cube'></i></span>
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <p class="mb-0 lh-1">Total Products</p>
              </div>
              <div class="item-progress" id="total-product"></div>
            </div>
          </li>
          <li class="d-flex mb-4">
            <div class="avatar avatar-sm flex-shrink-0 me-3">
              <span class="avatar-initial rounded-circle bg-label-info"><i class='bx bx-pie-chart-alt'></i></span>
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <p class="mb-0 lh-1">Total Sales</p>
              </div>
              <div class="item-progress" id="total-sales"></div>
            </div>
          </li>
          <li class="d-flex mb-4">
            <div class="avatar avatar-sm flex-shrink-0 me-3">
              <span class="avatar-initial rounded-circle bg-label-danger"><i class='bx bx-credit-card'></i></span>
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <p class="mb-0 lh-1">Total Revenue</p>
              </div>
              <div class="item-progress" id="total-revenue"></div>
            </div>
          </li>
          <li class="d-flex">
            <div class="avatar avatar-sm flex-shrink-0 me-3">
              <span class="avatar-initial rounded-circle bg-label-success"><i class='bx bx-dollar'></i></span>
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <p class="mb-0 lh-1">Total Cost</p>
              </div>
              <div class="item-progress" id="total-cost"></div>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
  <!--/ Latest Update -->
</div>

<div class="card">
  <div class="card-header d-flex align-items-center justify-content-between mb-3">
    <h5 class="card-title mb-0">Warehouse Status</h5>
  </div>
  <div class="card-body">
    <form id="warehouse-setting" action="{{ api_url('/warehouse-setting') }}" method="POST">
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
          <input type="text" readonly class="form-control-plaintext" id="exampleFormControlReadOnlyInputPlain1" value="{{ $status->person_in_charge?->mapping_employee_user?->employee?->fullname ?? $status->person_in_charge->user->username }}" />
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

<div id="loading-indicator" style="display: none; position: fixed; top: 50%; left: 50%;
    transform: translate(-50%, -50%); z-index: 9999; padding: 20px; background: rgba(0,0,0,0.6);
    color: white; border-radius: 10px; font-size: 16px;">
    Loading...
</div>
@endsection
