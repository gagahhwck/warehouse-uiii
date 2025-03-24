@extends('layouts/layoutMaster')

@section('title', 'Warehouse - Edit')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
@endsection

@section('content')
<div class="card">
  <div class="card-header">
    <div class="input-group shadow-none">
      <a class="btn btn-outline-secondary" href="">Return to edit</a>
      <a class="btn btn-secondary" href="{{ route('warehouse.index', $data->id) }}">Return to warehouse</a>
    </div>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th colspan="11" class="text-center"> {{ 'KARTU STOK '.$data->category->category_name.' TAHUN '.$data->year->year_name }}</th>
        </tr>
        <tr>
          <th>Nama Barang</th>
          <th colspan="10">{{ $data->product_name }}</th>
        </tr>
        <tr>
          <th>Satuan</th>
          <th colspan="10">{{ $data->units->unit_name }}</th>
        </tr>
        <tr class="text-center">
          <th rowspan="2" class="align-middle">Tanggal</th>
          <th colspan="3">Pembelian</th>
          <th colspan="3">Pengeluaran</th>
          <th colspan="3">Saldo</th>
          <th rowspan="2" class="align-middle">Nama Pengguna</th>
        </tr>
        <tr>
          <th>Unit</th>
          <th>Harga (Rp)</th>
          <th>Jumlah (Rp)</th>
          <th>Unit</th>
          <th>Harga (Rp)</th>
          <th>Jumlah (Rp)</th>
          <th>Unit</th>
          <th>Harga (Rp)</th>
          <th>Jumlah (Rp)</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="fw-bold">Saldo Awal</td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td>{{ $data->quantity }}</td>
          <td class="text-end">{{ $data->hps ?? 0 }}</td>
          <td class="text-end">
            @php
            $total = $data->quantity * $data->hps;
            echo $total;
            @endphp
          </td>
          <td></td>
        </tr>
        @foreach ($data->invoice_detail as $invoice_detail)
        <tr>
          <td>{{ date('d M Y', strtotime($invoice_detail->created_at)) }}</td>
          <td></td>
          <td></td>
          <td></td>
          <td>{{ $invoice_detail->quantity }}</td>
          <td class="text-end">0</td>
          <td class="text-end">0</td>
          <td>
            @php
            $total = $data->quantity - $invoice_detail->quantity;
            echo $total;
            @endphp
          </td>
          <td class="text-end">0</td>
          <td class="text-end">0</td>
          <td>{{ $invoice_detail->invoice->user->name ?? '' }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
