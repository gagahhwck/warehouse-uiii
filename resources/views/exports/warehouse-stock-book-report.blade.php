<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: 'Halyard Display', 'Halyard', Arial, sans-serif;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 11px;
            font-family: 'Halyard Display', 'Halyard', Arial, sans-serif;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
        }
        th {
            background-color: #4472C4;
            color: white;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .bg-gray { 
            background-color: #D9E1F2; 
            font-weight: bold;
        }
        .title-table td {
            border: none;
        }
    </style>
</head>
<body>

    {{-- ===== TITLE ===== --}}
    <table class="title-table">
        <tr>
            <td colspan="7" class="text-center fw-bold" style="font-size:18px; border:none;">
                UIII
            </td>
        </tr>
        <tr>
            <td colspan="7" class="text-center fw-bold" style="font-size:16px; border:none;">
                Buku Stok Barang
            </td>
        </tr>
        <tr>
            <td colspan="7" class="text-center" style="font-size:12px; border:none;">
                Dari {{ $data['period']['start_date'] ?? '-' }} s/d {{ $data['period']['end_date'] ?? '-' }}
            </td>
        </tr>
        <tr><td colspan="7" style="border:none; height: 10px;"></td></tr>
        <tr>
            <td colspan="7" style="border:none;">
                <strong>Kode Barang:</strong> {{ $data['warehouse_asset']['warehouse_code'] ?? '-' }}
            </td>
        </tr>
        <tr>
            <td colspan="7" style="border:none;">
                <strong>Nama Barang:</strong> {{ $data['warehouse_asset']['product_name'] ?? '-' }}
            </td>
        </tr>
        <tr>
            <td colspan="7" style="border:none;">
                <strong>Satuan:</strong> {{ $data['warehouse_asset']['product_units'] ?? '-' }}
            </td>
        </tr>
    </table>

    <br>

    {{-- ===== TABLE ===== --}}
    <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%; font-size: 11px;">
        <thead>
            <tr>
                <th style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; vertical-align: middle; padding: 8px;">Tanggal</th>
                <th style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; vertical-align: middle; padding: 8px;">Tipe Transaksi</th>
                <th style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; vertical-align: middle; padding: 8px;">Nomor Invoice</th>
                <th style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; vertical-align: middle; padding: 8px;">Deskripsi</th>
                <th style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; vertical-align: middle; padding: 8px;">Masuk</th>
                <th style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; vertical-align: middle; padding: 8px;">Keluar</th>
                <th style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; vertical-align: middle; padding: 8px;">Saldo</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total_masuk = 0;
                $total_keluar = 0;
                $total_balance = 0;
            @endphp
            @foreach ($data['transactions'] ?? [] as $transaction)
            @php
                $total_masuk += $transaction['in'];
                $total_keluar += $transaction['out'];
                $total_balance = $total_masuk - $total_keluar;
            @endphp
                <tr>
                    <td style="border: 1px solid #333; padding: 8px;">{{ $transaction['date'] ?? '-' }}</td>
                    <td style="border: 1px solid #333; padding: 8px; text-transform: capitalize;">{{ $transaction['transaction_type'] ?? '-' }}</td>
                    <td style="border: 1px solid #333; padding: 8px;">{{ $transaction['invoice_number'] ?? '-' }}</td>
                    <td style="border: 1px solid #333; padding: 8px;">{{ $transaction['description'] ?? '-' }}</td>
                    <td class="text-end" style="border: 1px solid #333; padding: 8px; text-align: right;">{{ $transaction['in'] > 0 ? number_format($transaction['in'], 0, ',', '.') : '0' }}</td>
                    <td class="text-end" style="border: 1px solid #333; padding: 8px; text-align: right;">{{ $transaction['out'] > 0 ? number_format($transaction['out'], 0, ',', '.') : '0' }}</td>
                    <td class="text-end" style="border: 1px solid #333; padding: 8px; text-align: right;">{{ number_format($transaction['balance'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
            @if(empty($data['transactions']))
                <tr>
                    <td colspan="7" class="text-center" style="border: 1px solid #333; padding: 8px;">Tidak ada data transaksi</td>
                </tr>
            @endif
            <tr>
                <td colspan="4" class="text-center" style="border: 1px solid #333; padding: 8px; font-weight: bold;">Saldo Akhir</td>
                <td class="text-end fw-bold" style="border: 1px solid #333; padding: 8px; font-weight: bold;">
                    {{ number_format($total_masuk ?? 0, 0, ',', '.') }}
                </td>
                <td class="text-end fw-bold" style="border: 1px solid #333; padding: 8px; font-weight: bold;">
                    {{ number_format($total_keluar ?? 0, 0, ',', '.') }}
                </td>
                <td class="text-end fw-bold" style="border: 1px solid #333; padding: 8px; font-weight: bold;">
                    {{ number_format($total_balance ?? 0, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>
</body>
</html>
