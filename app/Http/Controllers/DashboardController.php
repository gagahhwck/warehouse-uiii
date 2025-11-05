<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
      $status = json_decode(http_request('get',config('api.lms'). '/warehouse-status', array_merge(['include' => 'personInCharge.mapping_employee_user.employee.contact'])));
      return view('content.dashboard.index', compact('status'));
    }
}
