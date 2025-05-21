@extends('layouts/layoutMaster')

@section('title', 'Warehouse Management')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/app-invoice.css')}}" />
@endsection

@section('page-script')
<script>
    $(document).ready(function() {
        ajax_submit('#logistic', function(response) {
            if (response.success) {
                location.reload();
            }
        });

        ajax_submit('#logistic-approved', function(response) {
            if (response.success) {
                location.reload();
            }
        });

        ajax_submit('#logistic-decline', function(response) {
            if (response.success) {
                location.reload();
            }
        });

        ajax_remove('.remove', (response) => location.reload());
    });
</script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div>
                <h5>
                    Pesanan Masuk
                </h5>
            </div>
            <div>
                <form>
                    <div class="input-group text-end">
                      <input type="text" class="form-control" name="q" placeholder="Search" value="{{ request()->q }}">
                      <button class="btn btn-outline-secondary" type="submit">
                          <i class="fas fa-search"></i>
                      </button>
                      <a class="btn btn-secondary" href="{{ route('order.index') }}" title="refresh">
                        <i class="fa-solid fa-rotate"></i>
                      </a>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <div class="table-responsive">
                <table class="table table-striped table-hover border-top table-bordered">
                    <thead>
                        <tr>
                            <th>nomor faktur</th>
                            <th>Pembuat</th>
                            <th>Penanggung Jawab</th>
                            <th>Unit Penanggung Jawab</th>
                            <th>Status</th>
                            <th>Tanggal Transaksi</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                        <tr>
                            <td>{{ $item->invoice_number }}</td>
                            <td>{{ $item->user?->name ?? '-' }}</td>
                            <td>{{ $item->person_in_charge?->mapping_employee_user?->employee?->fullname ?? '-' }}</td>
                            <td>{{ $item->person_in_charge?->mapping_employee_user?->employee?->position_history?->position->detail_name ?? '-' }}</td>
                            <td>{!! $item->status_display !!}</td>
                            <td>{{ tgl(date('Y-m-d',strtotime($item->created_at))) }}</td>
                            <td>
                                <a class="btn" href="{{ route('order.edit', $item->invoice_number) }}" title="Show Invoice">
                                        <i class="text-warning fas fa-pen"></i>
                                </a>
                                <button type="button" class="btn remove {{ $item->status != 0 ? 'disabled' : '' }}" title="Delete" data-url="{{ route('order.destroy', $item->id) }}">
                                  <i class="text-danger fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">Data Not Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer clearfix">
            @include('_partials.pagination', ['paginator' => $response])
        </div>
      </div>

    <div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl">
          <div class="modal-content bg-body">
              <div class="modal-body">
                <form action="" method="post" id="logistic">
                  @csrf
                  <div class="text-center mb-2">
                      <h3 id="title-modal"></h3>
                      <p id="ket-modal"></p>
                  </div>
                  {{-- content start here --}}
                  <div class="card invoice-preview-card mb-3">
                    <div class="card-body">
                      <div class="d-flex justify-content-between p-sm-3 p-0">
                        <div class="mb-xl-0 mb-4">
                            <div class="d-flex svg-illustration mb-3 gap-2">
                                <img class="img-fluid" src="{{ asset('assets/img/logo/logo-uiii.png') }}" style="max-width:300px">
                            </div>
                        </div>
                        <div>
                          <h4 id="invoice_number"></h4>
                          <div class="mb-2">
                              <span class="me-1">Tanggal Pesan :</span>
                              <span class="fw-semibold" id="tanggal_pesan"></span>
                          </div>
                          <div>
                              <span class="me-1">Status :</span>
                              <span id="status"></span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <hr class="my-0" />
                    <div class="card-body">
                        <div class="row p-sm-3 p-0">
                            <div class="col-xl-6 col-md-12 col-sm-5 col-12 mb-xl-0 mb-md-4 mb-sm-0 mb-4">
                                <h6 class="pb-2">Invoice To:</h6>
                                <p class="mb-1" id="user_name"></p>
                                <p class="mb-1" id="nrp"></p>
                                <p class="mb-1" id="unit"></p>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                      <table class="table border-top m-0">
                          <thead>
                          <tr>
                            <th>Nama Barang</th>
                            <th>Kategori Barang</th>
                            <th>Tipe Barang</th>
                            <th>Qty</th>
                            <th>Satuan</th>
                            <th>Action</th>
                          </tr>
                          </thead>
                          <tbody id="items">

                          </tbody>
                      </table>
                    </div>
                    <div class="p-3">
                      <label class="form-label">Catatan pesanan</label>
                      <textarea class="form-control" name="reason" rows="3" id="reason"></textarea>
                    </div>
                  </div>
                  {{-- content end here --}}
                  <div class="d-flex justify-content-between align-items-baseline">
                    <div>
                      <button class="btn btn-warning" type="submit" id="submit_btn">
                        Submit
                      </button>
                    </div>
                    <div>
                      <div class="input-group">
                        <a class="btn btn-outline-danger" id="print" target="_blank"><i class="fas fa-file-pdf"></i></a>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
          </div>
      </div>
  </div>


@endsection
