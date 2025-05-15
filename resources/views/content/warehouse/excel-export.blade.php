<table style="border-collapse: collapse;">
      <thead>
        <tr>
          <th colspan="11" style="font-weight: bold; text-align: center; background-color: #4D93D9; color: white; border: 1px solid black; width=auto; text-align: center;">{{ 'KARTU STOK '.$data->warehouse->category.' TAHUN '.$data->warehouse->tahun }}</th>
        </tr>
        <tr>
          <th colspan="11" style="font-weight: bold; text-align: center; background-color: #4D93D9; color: white; border: 1px solid black; width=auto;">
            <p class="mb-0">Nama Barang : {{ $data->warehouse->name }}</p>
            <p class="mb-0">Satuan      : {{ $data->warehouse->satuan }}</p>
          </th>
        </tr>
        <tr style="text-align: center;">
          <th rowspan="2" style="font-weight: bold; text-align: center; background-color: #4D93D9; color: white; border: 1px solid black; width=auto; display: flex; flex-wrap: wrap; align-content: space-around; height: 300px;">Tanggal</th>
          <th colspan="3" style="font-weight: bold; text-align: center; background-color: #4D93D9; color: white; border: 1px solid black; width=auto;">Pembelian</th>
          <th colspan="3" style="font-weight: bold; text-align: center; background-color: #4D93D9; color: white; border: 1px solid black; width=auto;">Pengeluaran</th>
          <th colspan="3" style="font-weight: bold; text-align: center; background-color: #4D93D9; color: white; border: 1px solid black; width=auto;">Saldo</th>
          <th rowspan="2" style="font-weight: bold; text-align: center; background-color: #4D93D9; color: white; border: 1px solid black; width=auto; display: flex; flex-wrap: wrap; align-content: space-around; height: 300px;">Pengguna</th>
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
          <td style="text-align: right;">{{ $data->warehouse->quantity }}</td>
          <td style="text-align: right;">{{ $data->warehouse->harga }}</td>
          <td style="text-align: right;">{{ $data->warehouse->jumlah }}</td>
          <td></td>
        </tr>
        @foreach ($data->stock_card as $item)
        <tr>
          <td>{{ date('j F Y', strtotime($item->tanggal)) }}</td>
          <td style="text-align: right;">{{ $item->pembelian_qty }}</td>
          <td style="text-align: right;">{{ number_format($item->pembelian_harga,0,'','.') }}</td>
          <td style="text-align: right;">{{ number_format($item->pembelian_jumlah,0,'','.') }}</td>
          <td style="text-align: right;">{{ $item->pengeluaran_qty }}</td>
          <td style="text-align: right;">{{ number_format($item->pengeluaran_harga,0,'','.') }}</td>
          <td style="text-align: right;">{{ number_format($item->pengeluaran_jumlah,0,'','.') }}</td>
          <td style="text-align: right;">{{ $item->saldo_qty }}</td>
          <td style="text-align: right;">{{ number_format($item->saldo_harga,0,'','.') }}</td>
          <td style="text-align: right;">{{ number_format($item->saldo_jumlah,0,'','.') }}</td>
          <td>{{ $item->pengguna->fullname ?? '' }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
