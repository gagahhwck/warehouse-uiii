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
  {{-- <div class="col-xl-8 col-12 mb-4">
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
              <li>
                <div class="d-flex align-items-center mb-2">
                  <div class="avatar avatar-sm flex-shrink-0 me-2">
                    <span class="avatar-initial rounded bg-label-success"><i class="bx bx-dollar"></i></span>
                  </div>
                  <div>
                    <p class="mb-0 lh-1 text-muted text-nowrap">Average Daily Sales</p>
                    <small class="fw-semibold text-nowrap">{{ $formattedSaleToday ?? 'Rp 0' }}</small>
                  </div>
                </div>
                <div class="progress" style="height:6px;">
                  <div class="progress-bar bg-success" style="width:{{ $slide_sale_today }}%" role="progressbar" aria-valuenow="{{ $slide_sale_today }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div> --}}
  <!--/ Weekly Order Summary -->

  <!-- Latest Update -->
  {{-- <div class="col-md-6 col-lg-6 col-xl-4 col-xl-4 mb-4">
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
              <div class="item-progress">{{ $total_warehouse ?? 0 }}</div>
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
              <div class="item-progress">{{ $total_sale ?? 0 }}</div>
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
              <div class="item-progress">{{ $formattedRevenue ?? 0 }}</div>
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
              <div class="item-progress">{{ $formattedCost ?? 0 }}</div>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div> --}}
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
            <option value="open" {{ $status->manual_status == 'open' ? 'selected' : '' }}>Buka</option>
            <option value="closed" {{ $status->manual_status == 'closed' ? 'selected' : '' }}>Tutup</option>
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
@endsection
