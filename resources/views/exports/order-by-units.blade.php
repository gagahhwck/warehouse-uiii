<table>
    <thead>
        <!-- Title -->
        <tr>
            <th colspan="9" style="text-align: center; font-weight: bold; font-size: 14px;">
                Laporan Produk Per Unit Kerja
            </th>
        </tr>
        <!-- Info Section -->
        <tr>
            <th style="font-weight: bold;">Tanggal Download</th>
            <th colspan="8">: {{ date('d-m-Y') }}</th>
        </tr>
        <tr>
            <th style="font-weight: bold;">Filter Date</th>
            <th colspan="8">: 
                @php
                    $startDate = $filters['start_date'] ?? null;
                    $endDate   = $filters['end_date'] ?? null;
                @endphp

                @if($startDate && $endDate)
                    {{ date('d-m-Y', strtotime($startDate)) }} s/d {{ date('d-m-Y', strtotime($endDate)) }}
                @else
                    All Date
                @endif
            </th>
        </tr>
        <tr>
            <th style="font-weight: bold;">Lokasi Kerja</th>
            <th colspan="8">: {{ $work_location_name ?? 'All Work Locations' }}</th>
        </tr>
        <tr>
            <th style="font-weight: bold;">Jabatan</th>
            <th colspan="8">: {{ $position_name ?? 'All Positions' }}</th>
        </tr>
        <tr>
            <th style="font-weight: bold;">Filter by</th>
            <th colspan="8">: {{ $filterBy ?? 'Admin Gudang' }}</th>
        </tr>
        <!-- Empty Row -->
        <tr>
            <th colspan="9"></th>
        </tr>
        <!-- Table Header -->
        <tr style="background-color: #00778B; color: #FFFFFF;">
            <th style="text-align: center; font-weight: bold; border: 1px solid #000;">Tanggal Checkout</th>
            <th style="text-align: center; font-weight: bold; border: 1px solid #000;">No Invoice</th>
            <th style="text-align: center; font-weight: bold; border: 1px solid #000;">Nama Pemesan</th>
            <th style="text-align: center; font-weight: bold; border: 1px solid #000;">Nama Barang</th>
            <th style="text-align: center; font-weight: bold; border: 1px solid #000;">Jumlah</th>
            <th style="text-align: center; font-weight: bold; border: 1px solid #000;">Harga Satuan</th>
            <th style="text-align: center; font-weight: bold; border: 1px solid #000;">Total Harga</th>
            <th style="text-align: center; font-weight: bold; border: 1px solid #000;">Kuartal Pembelian</th>
            <th style="text-align: center; font-weight: bold; border: 1px solid #000;">Tahun Pembelian</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $item)
        <tr>
            <td style="border: 1px solid #000;">{{ date('d M Y', strtotime($item['checkout_date'])) }}</td>
            <td style="border: 1px solid #000;">{{ $item['invoice_number'] }}</td>
            <td style="border: 1px solid #000;">{{ $item['customer_name'] }}</td>
            <td style="border: 1px solid #000;">{{ $item['product_name'] }}</td>
            <td style="text-align: center; border: 1px solid #000;">{{ $item['quantity'] }}</td>
            <td style="text-align: right; border: 1px solid #000;">{{ number_format($item['unit_price'], 0, '.', ',') }}</td>
            <td style="text-align: right; border: 1px solid #000;">{{ number_format($item['total_price'], 0, '.', ',') }}</td>
            <td style="text-align: center; border: 1px solid #000;">{{ $item['quartal'] ?? '' }}</td>
            <td style="text-align: center; border: 1px solid #000;">{{ $item['year'] ?? '' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
