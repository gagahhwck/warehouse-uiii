<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Dokumen Histori</title>
  <style>
    table {
      border-collapse: collapse;
      width: 50%;
      margin-top: 5%;
    }

    th {
      font-weight: bold;
      text-align: center;
      background-color: #4D93D9;
      color: white;
      border: 1px solid black;
    }

    td {
      padding: 5px; /* Reduced padding */
      text-align: center;
      border: 1px solid black;
    }

    table.center {
      margin-left: auto;
      margin-right: auto;
    }

    @media all {
      @font-face {
      font-family: "Halyard Text";
      src: url("/assets/vendor/fonts/halyard/HalyardText-Reg 2.otf") format("opentype");
      }

      body {
      font-family: "Halyard Text";
      }
    }
  </style>
</head>
<body onload="window.print()">
  <h5>Recap Document Date: {{ date('d M Y') }}</h5>
  <table style="width: 100%">
    <tr>
      <th>TANGGAL CEKOUT</th>
      <th>NO. INVOICE</th>
      <th>NAMA</th>
      <th>DIVISI</th>
      <th>NAMA BARANG</th>
      <th>JUMLAH BARANG</th>
      <th>KETERANGAN</th>
    </tr>
    @foreach ($response->data as $item)
    <tr>
      <td>{{ date('d M Y', strtotime($item->created_at)) }}</td>
      <td>{{ $item->invoice->invoice_number ?? '' }}</td>
      <td>{{ $item->invoice->user->name ?? '' }}</td>
      <td>{{ $item->invoice->user->mapping_employee_user->employee->position_history->position->detail_name ?? '' }}</td>
      <td>{{ $item->warehouse->product_name ?? '' }}</td>
      <td>{{ $item->quantity }}</td>
      <td>{{ $item->invoice->reason ?? '' }}</td>
    </tr>
    @endforeach
  </table>
</body>
</html>
