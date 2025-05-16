<table style="border-collapse: collapse; width: 100%; font-family: Arial;" border="1">
  <thead>
    <tr>
      <th colspan="11" style="text-align: center; font-weight: bold; border: 1px solid black;">
        KARTU STOK {{ $data->warehouse->category }} TAHUN {{ $data->warehouse->tahun }}
      </th>
    </tr>
    <!-- Tambah border di semua th -->
    <tr>
      <th colspan="11" style="text-align: left; border: 1px solid black;">
        <p style="margin: 0;">Nama Barang : {{ $data->warehouse->name }}</p>
        <p style="margin: 0;">Satuan : {{ $data->warehouse->satuan }}</p>
      </th>
    </tr>
    <tr>
      <th rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">Tanggal</th>
      <th colspan="3" style="text-align: center; border: 1px solid black;">Pembelian</th>
      <th colspan="3" style="text-align: center; border: 1px solid black;">Pengeluaran</th>
      <th colspan="3" style="text-align: center; border: 1px solid black;">Saldo</th>
      <th rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">Pengguna</th>
    </tr>
    <tr>
      @foreach (['Unit', 'Harga (Rp)', 'Jumlah (Rp)', 'Unit', 'Harga (Rp)', 'Jumlah (Rp)', 'Unit', 'Harga (Rp)', 'Jumlah (Rp)'] as $text)
        <th style="text-align: center; border: 1px solid black;">{{ $text }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach ($data->rekap as $row)
      <tr>
        <td style="text-align: center; border: 1px solid black;">{{ $row->tanggal }}</td>
        <td style="text-align: right; border: 1px solid black;">{{ $row->pembelian_unit }}</td>
        <td style="text-align: right; border: 1px solid black;">{{ number_format($row->pembelian_harga, 0, ',', '.') }}</td>
        <td style="text-align: right; border: 1px solid black;">{{ number_format($row->pembelian_jumlah, 0, ',', '.') }}</td>

        <td style="text-align: right; border: 1px solid black;">{{ $row->pengeluaran_unit }}</td>
        <td style="text-align: right; border: 1px solid black;">{{ number_format($row->pengeluaran_harga, 0, ',', '.') }}</td>
        <td style="text-align: right; border: 1px solid black;">{{ number_format($row->pengeluaran_jumlah, 0, ',', '.') }}</td>

        <td style="text-align: right; border: 1px solid black;">{{ $row->saldo_unit }}</td>
        <td style="text-align: right; border: 1px solid black;">{{ number_format($row->saldo_harga, 0, ',', '.') }}</td>
        <td style="text-align: right; border: 1px solid black;">{{ number_format($row->saldo_jumlah, 0, ',', '.') }}</td>

        <td style="text-align: center; border: 1px solid black;">{{ $row->nama_pengguna }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
