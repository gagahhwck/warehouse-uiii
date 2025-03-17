<table style="border-collapse: collapse;">
  <tr>
    <th style="font-weight: bold; text-align: center; background-color: #4D93D9; color: white; border: 1px solid black; width=auto">TANGGAL CEKOUT</th>
    <th style="font-weight: bold; text-align: center; background-color: #4D93D9; color: white; border: 1px solid black; width=auto">NO. INVOICE</th>
    <th style="font-weight: bold; text-align: center; background-color: #4D93D9; color: white; border: 1px solid black; width=auto">NAMA</th>
    <th style="font-weight: bold; text-align: center; background-color: #4D93D9; color: white; border: 1px solid black; width=auto">DIVISI</th>
    <th style="font-weight: bold; text-align: center; background-color: #4D93D9; color: white; border: 1px solid black; width=auto">NAMA BARANG</th>
    <th style="font-weight: bold; text-align: center; background-color: #4D93D9; color: white; border: 1px solid black; width=auto">JUMLAH BARANG</th>
    <th style="font-weight: bold; text-align: center; background-color: #4D93D9; color: white; border: 1px solid black; width=auto">KETERANGAN</th>
    <th style="font-weight: bold; text-align: center; background-color: #4D93D9; color: white; border: 1px solid black; width=auto">CATATAN</th>
  </tr>
  @foreach ($response->data as $item)
  <tr>
    <td style="border: 1px solid black;">{{ date('d M Y', strtotime($item->created_at)) }}</td>
    <td style="border: 1px solid black;">{{ $item->invoice->invoice_number ?? '' }}</td>
    <td style="border: 1px solid black;">{{ $item->invoice->user->name ?? '' }}</td>
    <td style="border: 1px solid black;">{{ $item->invoice->user->mapping_employee_user->employee->position_history->position->detail_name ?? '' }}</td>
    <td style="border: 1px solid black;">{{ $item->warehouse->product_name ?? '' }}</td>
    <td style="border: 1px solid black;">{{ $item->quantity }}</td>
    <td style="border: 1px solid black;">{{ $item->invoice->reason ?? '' }}</td>
    <td style="border: 1px solid black;"></td>
  </tr>
  @endforeach
</table>
