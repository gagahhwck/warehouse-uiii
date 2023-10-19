<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportWarehouseController extends Controller
{
  public function index()
  {
    $response = json_decode(http_request('get', '/warehouse-code', array_merge([
      'include' => 'warehouses'
    ], request()->all())));
    // dd($response);
    return view('content.Report.index', compact('response'));
  }

  public function detail()
  {
    return view('content.report.detail');
  }
}
