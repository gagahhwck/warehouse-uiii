<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StoreSettingController extends Controller
{
    public function index()
    {
        $data = json_decode(http_request('get', config('api.gw') . '/warehouse-status', array_merge(['include' => 'personInCharge'])));
        return view('content.store-settings.index', compact('data'));
    }
}
