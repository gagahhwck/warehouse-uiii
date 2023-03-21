<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\quote;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $total = json_decode(http_request('get', '/inventory/total', request()->all()));
        $logistik = json_decode(http_request('get', '/warehouse/total', request()->all()));
        $lokasi = json_decode(http_request('get', '/location/total', request()->all()));
        $inventory = json_decode(http_request('get', '/inventory/reports', request()->all()));
        $response = json_decode(Http::withOptions(['verify' => false])->get(config('setting.api_uiii') . '/headlines')->getBody());
        return view('content.dashboard.index', compact('response', 'inventory', 'total', 'logistik', 'lokasi'));
    }
}
