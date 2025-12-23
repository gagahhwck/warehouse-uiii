<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
        }
        th {
            background-color: #d9edf7;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        .bg-gray { background-color: #e9ecef; }
    </style>
</head>
<body>

    {{-- ===== TITLE ===== --}}
    <table>
        <tr>
            <td colspan="10" class="text-center fw-bold" style="font-size:16px;">
                LAPORAN GUDANG PERSEDIAAN
            </td>
        </tr>
        <tr>
            <td colspan="10" class="text-center">
                Dari {{ $filters['start_date'] ?? '-' }} s/d {{ $filters['end_date'] ?? '-' }}
            </td>
        </tr>
        <tr>
            <td colspan="10">
                Exported by: {{ session('user')->name ?? '-' }}
            </td>
        </tr>
    </table>

    <br>

    {{-- ===== TABLE ===== --}}
    <table>
        <thead>
            <tr>
                <th rowspan="2">Kode Barang</th>
                <th rowspan="2">Nama Barang</th>
                <th colspan="2">Saldo Awal</th>
                <th colspan="2">Masuk</th>
                <th colspan="2">Keluar</th>
                <th colspan="2">Saldo Akhir</th>
            </tr>
            <tr>
                <th>Kuantitas</th>
                <th>Nilai</th>
                <th>Kuantitas</th>
                <th>Nilai</th>
                <th>Kuantitas</th>
                <th>Nilai</th>
                <th>Kuantitas</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>

        @foreach ($data as $category)
            {{-- CATEGORY ROW --}}
            <tr class="bg-gray fw-bold">
                <td colspan="10">{{ $category['category_name'] }}</td>
            </tr>

            {{-- ITEMS --}}
            @foreach ($category['items'] as $item)
                <tr>
                    <td>{{ $item['product_code'] }}</td>
                    <td>{{ $item['product_name'] }}</td>

                    <td class="text-center">{{ $item['first_balance_qty'] }}</td>
                    <td class="text-end">{{ number_format($item['first_balance_value'], 0, ',', '.') }}</td>

                    <td class="text-center">{{ $item['incoming_qty'] }}</td>
                    <td class="text-end">{{ number_format($item['incoming_value'], 0, ',', '.') }}</td>

                    <td class="text-center">{{ $item['outcoming_qty'] }}</td>
                    <td class="text-end">{{ number_format($item['outcoming_value'], 0, ',', '.') }}</td>

                    <td class="text-center">{{ $item['closing_balance_qty'] }}</td>
                    <td class="text-end">{{ number_format($item['closing_balance_value'], 0, ',', '.') }}</td>
                </tr>
            @endforeach

            {{-- TOTALS --}}
            @if (!empty($category['totals']))
                <tr class="fw-bold bg-gray">
                    <td colspan="2">Jumlah Persediaan {{ $category['category_name'] }}</td>

                    <td class="text-center">{{ $category['totals']['first_balance_qty'] }}</td>
                    <td class="text-end">{{ number_format($category['totals']['first_balance_value'], 0, ',', '.') }}</td>

                    <td class="text-center">{{ $category['totals']['incoming_qty'] }}</td>
                    <td class="text-end">{{ number_format($category['totals']['incoming_value'], 0, ',', '.') }}</td>

                    <td class="text-center">{{ $category['totals']['outcoming_qty'] }}</td>
                    <td class="text-end">{{ number_format($category['totals']['outcoming_value'], 0, ',', '.') }}</td>

                    <td class="text-center">{{ $category['totals']['closing_balance_qty'] }}</td>
                    <td class="text-end">{{ number_format($category['totals']['closing_balance_value'], 0, ',', '.') }}</td>
                </tr>
            @endif
        @endforeach
        </tbody>
    </table>
</body>
</html>
