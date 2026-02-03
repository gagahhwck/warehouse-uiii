<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsWarehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = json_decode(http_request('get',config('api.lms'). '/content-warehouse', request()->all()));
        return view('content.banner.index', compact('response'));
    }

    public function store(Request $request)
    {
      //
    }

    public function destroy($id)
    {
      //
    }
}
