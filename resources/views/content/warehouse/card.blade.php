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
      <a class="btn btn-outline-secondary" href="{{ route('warehouse.edit', $data->warehouse->id) }}">Return to edit</a>
      <a class="btn btn-secondary" href="{{ route('warehouse.index') }}">Return to warehouse</a>
    </div>
    <a class="btn btn-success float-end" href="{{ route('export-warehouse-card', $data->warehouse->id) }}"><i class="fa-solid fa-file-excel"></i></a>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th colspan="11" class="text-center">{{ 'KARTU STOK '.$data->warehouse->category.' TAHUN '.$data->warehouse->tahun }}</th>
        </tr>
        <tr>
          <th colspan="11">
            <p class="mb-0">Nama Barang : {{ $data->warehouse->name }}</p>
            <p class="mb-0">Satuan      : {{ $data->warehouse->satuan }}</p>
          </th>
        </tr>
        <tr class="text-center">
          <th rowspan="2" class="align-content-around">Tanggal</th>
          <th colspan="3">Pembelian</th>
          <th colspan="3">Pengeluaran</th>
          <th colspan="3">Saldo</th>
          <th rowspan="2" class="align-content-around">Pengguna</th>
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
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td class="text-end">{{ $data->warehouse->quantity }}</td>
          <td class="text-end">{{ $data->warehouse->harga }}</td>
          <td class="text-end">{{ $data->warehouse->jumlah }}</td>
          <td></td>
        </tr>
        @foreach ($data->stock_card as $item)
        <tr>
          <td>{{ date('j F Y', strtotime($item->tanggal)) }}</td>
          <td class="text-end">{{ $item->pembelian_qty }}</td>
          <td class="text-end">{{ number_format($item->pembelian_harga,0,'','.') }}</td>
          <td class="text-end">{{ number_format($item->pembelian_jumlah,0,'','.') }}</td>
          <td class="text-end">{{ $item->pengeluaran_qty }}</td>
          <td class="text-end">{{ number_format($item->pengeluaran_harga,0,'','.') }}</td>
          <td class="text-end">{{ number_format($item->pengeluaran_jumlah,0,'','.') }}</td>
          <td class="text-end">{{ $item->saldo_qty }}</td>
          <td class="text-end">{{ number_format($item->saldo_harga,0,'','.') }}</td>
          <td class="text-end">{{ number_format($item->saldo_jumlah,0,'','.') }}</td>
          <td>{{ $item->pengguna->fullname ?? '' }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
