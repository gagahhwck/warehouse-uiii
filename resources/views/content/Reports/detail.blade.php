@extends('layouts/layoutMaster')

@section('title', 'Reports')

@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('page-style')
@endsection

@section('page-script')
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div>
              <h5>
                  Kartu Asset
              </h5>
            </div>
            <div>
              <a href="#" target="_blank">Excel</a>
            </div>
        </div>
        <div>
          <table class="table table-striped table-hover border-top table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Keterangan</th>
                <th>Saldo Awal</th>
                <th>Saldo Akhir</th>
                <th>Saldo ???</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($response->data as $item)
              <tr>
                <td><a href="#" target="_blank">{{ $item->code }} - {{ $item->name }}</a></td>
                <td>Rp.40.000.000</td>
                <td>Rp.100.000.000</td>
                <td>Rp.999.999.999</td>
                <td></td>
              </tr>
              @empty
              <tr>
                <td colspan="5">No Data</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="card-footer">

        </div>
    </div>

@endsection
