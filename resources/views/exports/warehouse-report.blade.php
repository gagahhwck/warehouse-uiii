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
            <td colspan="10" class="text-center fw-bold" style="font-size:16px; border:none;">
                LAPORAN GUDANG PERSEDIAAN
            </td>
        </tr>
        <tr>
            <td colspan="10" class="text-center" style="border:none;">
                Dari {{ $filters['start_date'] ?? '-' }} s/d {{ $filters['end_date'] ?? '-' }}
            </td>
        </tr>
        <tr>
            <td colspan="10" style="border:none;">
                Exported by: {{ session('user')->name ?? '-' }}
            </td>
        </tr>
    </table>

    <br>

    {{-- ===== TABLE ===== --}}
    <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%; font-size: 11px;">
        <thead>
            <tr>
                <th rowspan="2" style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; vertical-align: middle; padding: 8px;">Kode Barang</th>
                <th rowspan="2" style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; vertical-align: middle; padding: 8px;">Nama Barang</th>
                <th colspan="2" style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; vertical-align: middle; padding: 8px;">Saldo Awal</th>
                <th colspan="2" style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; vertical-align: middle; padding: 8px;">Masuk</th>
                <th colspan="2" style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; vertical-align: middle; padding: 8px;">Keluar</th>
                <th colspan="2" style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; vertical-align: middle; padding: 8px;">Saldo Akhir</th>
            </tr>
            <tr>
                <th style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; padding: 8px;">Kuantitas</th>
                <th style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; padding: 8px;">Nilai</th>
                <th style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; padding: 8px;">Kuantitas</th>
                <th style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; padding: 8px;">Nilai</th>
                <th style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; padding: 8px;">Kuantitas</th>
                <th style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; padding: 8px;">Nilai</th>
                <th style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; padding: 8px;">Kuantitas</th>
                <th style="border: 1px solid #333; background-color: #4472C4; color: white; font-weight: bold; text-align: center; padding: 8px;">Nilai</th>
            </tr>
        </thead>
        <tbody>

        @foreach ($data as $category)
            {{-- CATEGORY ROW --}}
            <tr class="bg-gray fw-bold">
                <td colspan="10" style="border: 1px solid #333; background-color: #D9E1F2; font-weight: bold; padding: 8px;">{{ $category['category_name'] }}</td>
            </tr>

            {{-- ITEMS --}}
            @foreach ($category['items'] as $item)
                <tr>
                    <td style="border: 1px solid #333; padding: 8px;">{{ $item['product_code'] }}</td>
                    <td style="border: 1px solid #333; padding: 8px;">{{ $item['product_name'] }}</td>

                    <td style="border: 1px solid #333; padding: 8px; text-align: center;">{{ number_format($item['first_balance_qty'], 0, ',', '.') }}</td>
                    <td style="border: 1px solid #333; padding: 8px; text-align: right;">Rp {{ number_format($item['first_balance_value'], 0, ',', '.') }}</td>

                    <td style="border: 1px solid #333; padding: 8px; text-align: center;">{{ number_format($item['incoming_qty'], 0, ',', '.') }}</td>
                    <td style="border: 1px solid #333; padding: 8px; text-align: right;">Rp {{ number_format($item['incoming_value'], 0, ',', '.') }}</td>

                    <td style="border: 1px solid #333; padding: 8px; text-align: center;">{{ number_format($item['outcoming_qty'], 0, ',', '.') }}</td>
                    <td style="border: 1px solid #333; padding: 8px; text-align: right;">Rp {{ number_format($item['outcoming_value'], 0, ',', '.') }}</td>

                    <td style="border: 1px solid #333; padding: 8px; text-align: center;">{{ number_format($item['closing_balance_qty'], 0, ',', '.') }}</td>
                    <td style="border: 1px solid #333; padding: 8px; text-align: right;">Rp {{ number_format($item['closing_balance_value'], 0, ',', '.') }}</td>
                </tr>
            @endforeach

            {{-- TOTALS --}}
            @if (!empty($category['totals']))
                <tr class="fw-bold bg-gray">
                    <td colspan="2" style="border: 1px solid #333; background-color: #D9E1F2; font-weight: bold; padding: 8px;">Jumlah Persediaan {{ $category['category_name'] }}</td>

                    <td style="border: 1px solid #333; background-color: #D9E1F2; font-weight: bold; padding: 8px; text-align: center;">{{ number_format($category['totals']['first_balance_qty'], 0, ',', '.') }}</td>
                    <td style="border: 1px solid #333; background-color: #D9E1F2; font-weight: bold; padding: 8px; text-align: right;">Rp {{ number_format($category['totals']['first_balance_value'], 0, ',', '.') }}</td>

                    <td style="border: 1px solid #333; background-color: #D9E1F2; font-weight: bold; padding: 8px; text-align: center;">{{ number_format($category['totals']['incoming_qty'], 0, ',', '.') }}</td>
                    <td style="border: 1px solid #333; background-color: #D9E1F2; font-weight: bold; padding: 8px; text-align: right;">Rp {{ number_format($category['totals']['incoming_value'], 0, ',', '.') }}</td>

                    <td style="border: 1px solid #333; background-color: #D9E1F2; font-weight: bold; padding: 8px; text-align: center;">{{ number_format($category['totals']['outcoming_qty'], 0, ',', '.') }}</td>
                    <td style="border: 1px solid #333; background-color: #D9E1F2; font-weight: bold; padding: 8px; text-align: right;">Rp {{ number_format($category['totals']['outcoming_value'], 0, ',', '.') }}</td>

                    <td style="border: 1px solid #333; background-color: #D9E1F2; font-weight: bold; padding: 8px; text-align: center;">{{ number_format($category['totals']['closing_balance_qty'], 0, ',', '.') }}</td>
                    <td style="border: 1px solid #333; background-color: #D9E1F2; font-weight: bold; padding: 8px; text-align: right;">Rp {{ number_format($category['totals']['closing_balance_value'], 0, ',', '.') }}</td>
                </tr>
            @endif
        @endforeach
        </tbody>
    </table>
</body>
</html>
