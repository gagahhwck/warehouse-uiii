@extends('layouts/layoutMaster')
@section('title', 'Dashboard')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
@endsection

@section('page-script')
<script src="{{ asset('assets/js/cards-statistics.js') }}"></script>
<script src="{{ asset('assets/js/dashboards-ecommerce.js') }}"></script>
@endsection

@section('content')
@permission('logistik-view')
<div class="row">
    <!-- Gamification Card -->
    <div class="col-lg-4 col-md-6 col-12 mb-4">
        <div class="card h-100">
        <div class="card-header">
            <h3 class="card-title mb-2">Congratulations John!</h3>
            <span class="d-block mb-4 text-nowrap">Best seller of the month</span>
        </div>
        <div class="card-body">
            <div class="row align-items-end">
            <div class="col-6">
                <h1 class="display-6 text-primary mb-2 pt-4 pb-1">$89k</h1>
                <small class="d-block mb-3">You have done 57.6% <br />more sales today.</small>

                <a href="javascript:;" class="btn btn-sm btn-primary">View sales</a>
            </div>
            <div class="col-6">
                <img
                src="{{ asset('assets/img/illustrations/prize-light.png') }}"
                width="140"
                height="150"
                class="rounded-start"
                alt="View Sales"
                data-app-light-img="illustrations/prize-light.png"
                data-app-dark-img="illustrations/prize-dark.png"
                />
            </div>
            </div>
        </div>
        </div>
    </div>
    <!--/ Gamification Card -->
    <!-- Multi Radial Chart -->
    <div class="col-lg-4 col-md-6 col-12 mb-4">
        <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Visits of 2022</h5>
            <div class="dropdown">
            <button
                class="btn p-0"
                type="button"
                id="visitsOptions"
                data-bs-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false"
            >
                <i class="bx bx-dots-vertical-rounded"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="visitsOptions">
                <a class="dropdown-item" href="javascript:void(0);">Select All</a>
                <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                <a class="dropdown-item" href="javascript:void(0);">Share</a>
            </div>
            </div>
        </div>
        <div class="card-body">
            <div id="visitsRadialChart"></div>
        </div>
        </div>
    </div>
    <!--/ Multi Radial Chart -->
    <!-- Statistics cards & Revenue Growth Chart -->
    <div class="col-lg-4 col-12">
        <div class="row">
        <!-- Statistics Cards -->
        <div class="col-6 col-md-3 col-lg-6 mb-4">
            <div class="card h-100">
            <div class="card-body text-center">
                <div class="avatar mx-auto mb-2">
                <span class="avatar-initial rounded-circle bg-label-success"
                    ><i class="bx bx-purchase-tag fs-4"></i
                ></span>
                </div>
                <span class="d-block text-nowrap">Purchase</span>
                <h2 class="mb-0">65</h2>
            </div>
            </div>
        </div>
        <div class="col-6 col-md-3 col-lg-6 mb-4">
            <div class="card h-100">
            <div class="card-body text-center">
                <div class="avatar mx-auto mb-2">
                <span class="avatar-initial rounded-circle bg-label-danger"
                    ><i class="bx bx-cart fs-4"></i
                ></span>
                </div>
                <span class="d-block text-nowrap">Order</span>
                <h2 class="mb-0">40</h2>
            </div>
            </div>
        </div>
        <!--/ Statistics Cards -->
        <!-- Revenue Growth Chart -->
        <div class="col-12 col-md-6 col-lg-12 mb-4">
            <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center pb-0">
                <h5 class="card-title mb-0">Revenue Growth</h5>
                <span>$25,980</span>
            </div>
            <div class="card-body pb-0">
                <div id="revenueGrowthChart"></div>
            </div>
            </div>
        </div>
        <!--/ Revenue Growth Chart -->
        </div>
    </div>
    <!--/ Statistics cards & Revenue Growth Chart -->
    <!-- Weekly Order Summary -->
    <div class="col-xl-8 col-12 mb-4">
        <div class="card">
        <div class="row row-bordered m-0">
            <!-- Order Summary -->
            <div class="col-md-8 col-12 px-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Weekly Order Summary</h5>
                <div class="dropdown">
                <button
                    class="btn p-0"
                    type="button"
                    id="orderSummaryOptions"
                    data-bs-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false"
                >
                    <i class="bx bx-dots-vertical-rounded"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="orderSummaryOptions">
                    <a class="dropdown-item" href="javascript:void(0);">Select All</a>
                    <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                    <a class="dropdown-item" href="javascript:void(0);">Share</a>
                </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div id="orderSummaryChart"></div>
            </div>
            </div>
            <!-- Sales History -->
            <div class="col-md-4 col-12 px-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Sales Overview</h5>
                <div class="dropdown">
                <button
                    class="btn p-0"
                    type="button"
                    id="salesOverviewOptions"
                    data-bs-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false"
                >
                    <i class="bx bx-dots-vertical-rounded"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="salesOverviewOptions">
                    <a class="dropdown-item" href="javascript:void(0);">Select All</a>
                    <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                    <a class="dropdown-item" href="javascript:void(0);">Share</a>
                </div>
                </div>
            </div>
            <div class="card-body">
                <h6 class="mt-1">Last Week</h6>
                <p class="mb-4">Performance 45% 🤩 better compare to last month</p>
                <ul class="list-unstyled m-0 pt-0">
                <li class="mb-4">
                    <div class="d-flex align-items-center mb-2">
                    <div class="avatar avatar-sm flex-shrink-0 me-2">
                        <span class="avatar-initial rounded bg-label-primary"
                        ><i class="bx bx-trending-up"></i
                        ></span>
                    </div>
                    <div>
                        <p class="mb-0 lh-1 text-muted text-nowrap">Earnings This Month</p>
                        <small class="fw-semibold text-nowrap">$84,789</small>
                    </div>
                    </div>
                    <div class="progress" style="height: 6px">
                    <div
                        class="progress-bar bg-primary"
                        style="width: 75%"
                        role="progressbar"
                        aria-valuenow="75"
                        aria-valuemin="0"
                        aria-valuemax="100"
                    ></div>
                    </div>
                </li>
                <li>
                    <div class="d-flex align-items-center mb-2">
                    <div class="avatar avatar-sm flex-shrink-0 me-2">
                        <span class="avatar-initial rounded bg-label-success"
                        ><i class="bx bx-dollar"></i
                        ></span>
                    </div>
                    <div>
                        <p class="mb-0 lh-1 text-muted text-nowrap">Average Daily Sales</p>
                        <small class="fw-semibold text-nowrap">$12,398</small>
                    </div>
                    </div>
                    <div class="progress" style="height: 6px">
                    <div
                        class="progress-bar bg-success"
                        style="width: 75%"
                        role="progressbar"
                        aria-valuenow="75"
                        aria-valuemin="0"
                        aria-valuemax="100"
                    ></div>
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
            <div class="dropdown">
            <button
                class="btn btn-sm btn-outline-secondary dropdown-toggle"
                type="button"
                id="orederStatistics"
                data-bs-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false"
            >
                2021
            </button>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="orederStatistics">
                <a class="dropdown-item" href="javascript:void(0);">2020</a>
                <a class="dropdown-item" href="javascript:void(0);">2021</a>
                <a class="dropdown-item" href="javascript:void(0);">2022</a>
            </div>
            </div>
        </div>
        <div class="card-body">
            <ul class="p-0 m-0">
            <li class="d-flex mb-4">
                <div class="avatar avatar-sm flex-shrink-0 me-3">
                <span class="avatar-initial rounded-circle bg-label-primary"
                    ><i class="bx bx-cube"></i
                ></span>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                <div class="me-2">
                    <p class="mb-0 lh-1">Total Products</p>
                    {{-- <small class="text-muted">2k New Products</small> --}}
                </div>
                <div class="item-progress">@TOTAL($logistik)</div>
                </div>
            </li>
            <li class="d-flex mb-4">
                <div class="avatar avatar-sm flex-shrink-0 me-3">
                <span class="avatar-initial rounded-circle bg-label-info"
                    ><i class="bx bx-pie-chart-alt"></i
                ></span>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                <div class="me-2">
                    <p class="mb-0 lh-1">Total Sales</p>
                    <small class="text-muted">39k New Sales</small>
                </div>
                <div class="item-progress">26M</div>
                </div>
            </li>
            <li class="d-flex mb-4">
                <div class="avatar avatar-sm flex-shrink-0 me-3">
                <span class="avatar-initial rounded-circle bg-label-danger"
                    ><i class="bx bx-credit-card"></i
                ></span>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                <div class="me-2">
                    <p class="mb-0 lh-1">Total Revenue</p>
                    <small class="text-muted">43k New Revenue</small>
                </div>
                <div class="item-progress">15M</div>
                </div>
            </li>
            <li class="d-flex">
                <div class="avatar avatar-sm flex-shrink-0 me-3">
                <span class="avatar-initial rounded-circle bg-label-success"
                    ><i class="bx bx-dollar"></i
                ></span>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                <div class="me-2">
                    <p class="mb-0 lh-1">Total Cost</p>
                    <small class="text-muted">Total Expenses</small>
                </div>
                <div class="item-progress">2B</div>
                </div>
            </li>
            </ul>
        </div>
        </div>
    </div>
    <!--/ Latest Update -->
</div>
@endpermission
@endsection
