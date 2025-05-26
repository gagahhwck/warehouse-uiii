@extends('layouts/layoutMaster')

@section('title', 'Document History')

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
  $(document).ready(function(){
    sort_table();
  })
</script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div>
              <h5>
                  Document History
                  <a href="{{ route('document-history.index') }}" data-bs-toggle="tooltip" title="Refresh"><i class="fa-solid fa-arrows-rotate"></i></a>
              </h5>
              <div>
                <div class="input-group">
                  <a class="btn btn-secondary" href="{{ route('document-history.export', request()->all()) }}" target="_blank">Excel</a>
                  <a class="btn btn-secondary" href="{{ route('document-history.print',request()->all()) }}" target="_blank">PDF</a>
                  <a class="btn btn-secondary" href="{{ route('document-history.word',request()->all()) }}" target="_blank">Word</a>
                </div>
              </div>
            </div>
            <div>
              <form>
                <div class="input-group">
                  <select class="form-select" name="month">
                    <option value="">Select Month</option>
                    @foreach (range(1, 12) as $month)
                      <option value="{{ $month }}" {{ request('month') == $month ? 'selected' : '' }}>
                        {{ DateTime::createFromFormat('!m', $month)->format('F') }}
                      </option>
                    @endforeach
                  </select>
                  <select class="form-select" name="year">
                    <option value="">Select Year</option>
                    @foreach (range(date('Y') - 10, date('Y')) as $year)
                      <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                        {{ $year }}
                      </option>
                    @endforeach
                  </select>
                  <input type="text" class="form-control" name="q" placeholder="Search" value="{{ request('q')}}">
                  <button class="btn btn-outline-secondary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
                </form>
            </div>
        </div>
        <div class="card-body table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr class="text-center">
                <th class="align-middle"><a class="th-link" href="" data-sort="created_at">Tgl Checkout</a></th>
                <th class="align-middle">No Invoice</th>
                <th class="align-middle">Penanggung Jawab</th>
                <th class="align-middle">Unit Penanggung Jawab</th>
                <th class="align-middle">Nama Barang</th>
                <th class="align-middle">Jumlah Barang</th>
                <th class="align-middle">Harga Satuan</th>
                <th class="align-middle">Total Harga</th>
                <th class="align-middle">Kuartal</th>
                <th class="align-middle">Tahun</th>
                <th class="align-middle">Catatan</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($response->data as $item)
              <tr>
                <td>{{ date('d M Y', strtotime($item->created_at)) }}</td>
                <td><a href="{{ $item->invoice->invoice_number ? route('order.edit', $item->invoice->invoice_number) : 'javascript:void(0)' }}">{{ $item->invoice->invoice_number ?? '' }}</a></td>
                <td>{{ $item->invoice->user->name ?? '' }}</td>
                <td>{{ $item->invoice->user->mapping_employee_user->employee->position_history->position->detail_name ?? '-' }}</td>
                <td>{{ $item->warehouse->product_name ?? '' }}</td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td>{{ $item->invoice->reason ?? '' }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="text-center">No data available</td>
              </tr>
              @endforelse
            </tbody>
          </table>
          <div class="card-footer">
            @include('_partials.pagination', ['paginator' => $response])
          </div>
        </div>
    </div>

@endsection
