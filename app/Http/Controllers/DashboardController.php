<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\quote;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $logistik = json_decode(http_request('get', '/warehouse/total', array_merge(['include' => 'user'], request()->all())));
        $total = json_decode(http_request('get', '/warehouse-total', request()->all()));
        return view('content.dashboard.index', compact('total','logistik'));
    }
}
