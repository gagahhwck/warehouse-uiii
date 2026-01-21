<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\ExportOrderByUnits;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\WarehouseReportExport;
use App\Exports\ExportOrderByPositions;
use App\Exports\WarehouseStockBookReport;

class ReportWarehouseController extends Controller
{
  public function index(Request $request)
  {
    $type = Request('type');
    
    switch ($type) {
      case 'order-report-by-units':
        return view('content.reports.order-by-units');
        break;
      
      case 'report-by-position-units':
        return view('content.reports.order-by-position-units');
        break;
      
      case 'warehouse-reports':
        return view('content.reports.stock-reports');
        break;

      case 'stock-book':
        return view('content.reports.stock-book-reports');
        break;
      
      default:
        return view('content.dashboard.index')->with('error', 'Report type not found.');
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

  public function exportOrderByPositions(Request $request)
  {
    try {
      // Ambil data dari request (data yang dikirim dari DataTable)
      $data = $request->input('data', []);
      $filters = $request->input('filters', []);
      $positionName = $request->input('position_name', 'All Positions');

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
      $filename = 'Laporan Gudang Berdasarkan Posisi ' . date('Y-m-d_His') . '.xlsx';

      // Export
      return Excel::download(new ExportOrderByPositions($data, $filters, $positionName, $filterByText), $filename);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Export failed: ' . $e->getMessage()
      ], 500);
    }
  }

  public function exportWarehouseReport(Request $request)
  {
    try {
      $filters = $request->input('filters', []);
      $category = $filters['category_product'] ?? null;
      $startDate = $filters['start_date'] ?? '-';
      $endDate   = $filters['end_date'] ?? '-';

      $response = json_decode(
          http_request(
              'get',
              config('api.lms') . '/warehouse-batches/report-by-category',
              array_merge([
                  'start_date' => $startDate,
                  'end_date'   => $endDate,
                  'category'   => $category,
                  'order'      => 'category_name',
                  'sort'       => 'desc',
              ])
          ),
          true
      )['data'] ?? [];

      $data = $response;
      if (empty($data)) {
          return response()->json([
              'success' => false,
              'message' => 'No data to export'
          ], 400);
      }

      $filename = sprintf(
          'Laporan_Persediaan_Gudang_%s_%s.xlsx',
          str_replace(['/', '\\'], '-', $startDate),
          str_replace(['/', '\\'], '-', $endDate)
      );

      return Excel::download(
          new WarehouseReportExport($data, $filters),
          $filename
      );
    } catch (\Throwable $e) {
        return response()->json([
            'success' => false,
            'message' => 'Export failed: ' . $e->getMessage()
        ], 500);
    }
  }

  public function exportStockBookReport(Request $request)
  {
    try {
      $filters = $request->input('filters', []);
      $warehouseId = $filters['warehouse_asset_id'] ?? null;
      $startDate = $filters['start_date'] ?? '';
      $endDate   = $filters['end_date'] ?? '';

      $response = json_decode(
          http_request(
              'get', 
              config('api.lms') . '/stock-book', 
              array_merge([
                  'warehouse_asset_id' => $warehouseId, 
                  'start_date' => $startDate, 
                  'end_date' => $endDate
              ])
          ), 
          true
      )['data'] ?? [];

      $data = $response;
      if (empty($data)) {
          return response()->json([
              'success' => false,
              'message' => 'No data to export'
          ], 400);
      }

      // Ambil nama produk dari response
      $productName = $data['warehouse_asset']['product_name'] ?? 'barang';
      $productName = str_replace(['/', '\\', ' '], '_', $productName);

      $filename = sprintf(
          'Stock_buku_%s_%s_%s.xlsx',
          $productName,
          str_replace(['/', '\\'], '-', $startDate),
          str_replace(['/', '\\'], '-', $endDate)
      );

      return Excel::download(
          new WarehouseStockBookReport($data, $filters),
          $filename
      );
    } catch (\Throwable $e) {
        return response()->json([
            'success' => false,
            'message' => 'Export failed: ' . $e->getMessage()
        ], 500);
    }
  }
}
