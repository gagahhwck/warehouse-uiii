<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\quote;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $logistik = json_decode(http_request('get', '/warehouse/total', request()->all()));
        $response = json_decode(Http::withOptions(['verify' => false])->get(config('setting.api_uiii') . '/headlines')->getBody());
        return view('content.dashboard.index', compact('response', 'logistik'));
    }
}
