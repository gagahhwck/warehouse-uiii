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
      <a class="btn btn-outline-secondary" href="{{ route('warehouse.edit', $data->id) }}">Return to edit</a>
      <a class="btn btn-secondary" href="{{ route('warehouse.index', $data->id) }}">Return to warehouse</a>
    </div>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th colspan="11" class="text-center"> {{ $data->item_code && $data->year ? 'KARTU STOK '.$data->item_code->name.' TAHUN '.$data->year->year_name : 'KARTU STOK .... TAHUN ....' }}</th>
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
        @php
            $total_pembelian = $data->quantity * $data->acquisition_value;
            $total_pengeluaran = 0;
        @endphp
      <tbody>
        <tr  class="fw-bold">
          <td>Saldo Awal</td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td>{{ $data->quantity }}</td>
          <td class="text-end">{{ number_format($data->acquisition_value, 0, ',', '.') }}</td>
          <td class="text-end">{{ number_format($total_pembelian,0,',','.') }}</td>
          <td></td>
        </tr>
        @foreach ($data->invoice_detail as $item)
        @php
            $total_pengeluaran = $data->acquisition_value * $item->quantity;
        @endphp
        <tr>
          <td>{{ date('d M Y', strtotime($item->created_at)) }}</td>
          <td></td>
          <td></td>
          <td></td>
          <td>{{ $item->quantity }}</td>
            <td class="text-end">{{ number_format($data->acquisition_value, 0, ',', '.') }}</td>
          <td class="text-end">{{ number_format($total_pengeluaran,0,',','.') }}</td>
          <td></td>
          <td class="text-end">0</td>
          <td class="text-end">0</td>
          <td>{{ $item->invoice->user->name ?? '' }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

<table border="1" cellpadding="4" cellspacing="0">
  <thead>
      <tr>
          <th>Tanggal</th>
          <th>Keterangan</th>
          <th>Masuk Qty</th>
          <th>Masuk Harga</th>
          <th>Masuk Total</th>
          <th>Keluar Qty</th>
          <th>Keluar Harga</th>
          <th>Keluar Total</th>
          <th>Saldo Qty</th>
          <th>Avg Harga</th>
          <th>Saldo Total</th>
      </tr>
  </thead>
  <tbody>
      @foreach ($transactions as $trx)
      <tr>
          <td>{{ \Carbon\Carbon::parse($trx['date'])->format('d-m-Y') }}</td>
          <td>{{ $trx['description'] }}</td>

          {{-- IN --}}
          <td>{{ $trx['type'] === 'IN' ? $trx['quantity'] : '' }}</td>
          <td>{{ $trx['type'] === 'IN' ? number_format($trx['price'], 2) : '' }}</td>
          <td>{{ $trx['type'] === 'IN' ? number_format($trx['total'], 2) : '' }}</td>

          {{-- OUT --}}
          <td>{{ $trx['type'] === 'OUT' ? $trx['quantity'] : '' }}</td>
          <td>{{ $trx['type'] === 'OUT' ? number_format($trx['price'], 2) : '' }}</td>
          <td>{{ $trx['type'] === 'OUT' ? number_format($trx['total'], 2) : '' }}</td>

          {{-- Saldo --}}
          <td>{{ $trx['saldo_quantity'] }}</td>
          <td>{{ number_format($trx['saldo_avg_price'], 2) }}</td>
          <td>{{ number_format($trx['saldo_total'], 2) }}</td>
      </tr>
      @endforeach
  </tbody>
</table>
