<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
      $status = json_decode(http_request('get', '/warehouse-status', array_merge(['include' => 'personInCharge.mapping_employee_user.employee.contact'], request()->all())));
      return view('content.dashboard.index', compact('status'));
    }
}
