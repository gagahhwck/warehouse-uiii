<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\ExportOrderByUnits;
use Maatwebsite\Excel\Facades\Excel;

class ReportWarehouseController extends Controller
{
  public function index(Request $request)
  {
    $type = $request->query('type');
    
    switch ($type) {
      case 'order-report-by-units':
        return view('content.reports.order-by-units');
        break;
      
      case 'order-report-by-category':
        return view('content.reports.order-by-category');
        break;
      
      case 'stock-report':
        return view('content.reports.stock-report');
        break;
      
      case 'warehouse-report':
        return view('content.reports.warehouse-report');
        break;
      
      default:
        // Redirect ke halaman default atau 404
        return view('content.reports.index');
        // atau bisa pakai abort(404);
        break;
    }
  }

  public function exportOrderByUnits(Request $request)
  {
    try {
      // Ambil data dari request (data yang dikirim dari DataTable)
      $data = $request->input('data', []);
      $filters = $request->input('filters', []);
      $unitName = $request->input('unit_name', 'All Unit');

      // Validasi data
      if (empty($data)) {
        return response()->json([
          'success' => false,
          'message' => 'No data to export'
        ], 400);
      }

      // Ambil nama user dari session
      $filterByText = 'Admin Gudang';

      // Generate filename
      $filename = 'Laporan Gudang Berdasarkan Unit Kerja ' . date('Y-m-d_His') . '.xlsx';

      // Export
      return Excel::download(new ExportOrderByUnits($data, $filters, $unitName, $filterByText), $filename);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Export failed: ' . $e->getMessage()
      ], 500);
    }
  }
}
