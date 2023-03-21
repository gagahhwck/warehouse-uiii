@extends('layouts/layoutMaster')
@section('title', 'Dashboard')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
        <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar">
                <span class="avatar-initial rounded-circle bg-label-primary"
                    ><i class="fas fa-dolly-flatbed"></i>
                </span>
                </div>
                <div class="card-info">
                <h5 class="card-title mb-0 me-2">@TOTAL($inventory)</h5>
                <small class="text-muted">Inventoris</small>
                </div>
            </div>
            <div id="conversationChart"></div>
            </div>
        </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
        <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar">
                <span class="avatar-initial rounded-circle bg-label-warning"
                    ><i class="fas fa-boxes"></i>
                </span>
                </div>
                <div class="card-info">
                <h5 class="card-title mb-0 me-2">@TOTAL($logistik)</h5>
                <small class="text-muted">Logistik</small>
                </div>
            </div>
            <div id="incomeChart"></div>
            </div>
        </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
        <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar">
                    <span class="avatar-initial rounded-circle bg-label-success">
                        <i class="bx bx-wallet fs-4"></i>
                    </span>
                </div>
                <div class="card-info">
                <h5 class="card-title mb-0 me-2">@TOTAL($lokasi)</h5>
                <small class="text-muted">Lokasi</small>
                </div>
            </div>
            <div id="profitChart"></div>
            </div>
        </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
        <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar">
                <span class="avatar-initial rounded-circle bg-label-danger"
                    ><i class="bx bx-cart fs-4"></i
                ></span>
                </div>
                <div class="card-info">
                <h5 class="card-title mb-0 me-2">@IDR($total)</h5>
                <small class="text-muted">Total Assets</small>
                </div>
            </div>
            <div id="expensesLineChart"></div>
            </div>
        </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <div>
            <h5 class="card-title mb-0">Update terakhir</h5>
            <small class="text-muted">Barang</small>
        </div>
        <div class="dropdown">
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Today</a>
                </li>
                <li>
                    <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Yesterday</a>
                </li>
                <li>
                    <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Last 7 Days</a>
                </li>
                <li>
                <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Last 30 Days</a>
                </li>
                <li>
                    <hr class="dropdown-divider" />
                </li>
                <li>
                    <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Current Month</a>
                </li>
                <li>
                    <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Last Month</a>
                </li>
            </ul>
        </div>
    </div>
    <div class="card-body">
        <div id="lineAreaChart"></div>
    </div>
</div>
@endsection


@section('page-script')
<script src="{{ asset('assets/js/charts-apex.js') }}"></script>
@endsection
