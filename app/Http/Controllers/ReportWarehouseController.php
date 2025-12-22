<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
}
