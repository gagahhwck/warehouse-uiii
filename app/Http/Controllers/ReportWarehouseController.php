<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportWarehouseController extends Controller
{
  public function index()
  {
    return view('content.Report.index');
  }
}
