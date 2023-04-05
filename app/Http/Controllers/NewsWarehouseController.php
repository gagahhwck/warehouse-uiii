<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsWarehouseController extends Controller
{
    // function __construct()
    // {
    //     $this->middleware('user_permission:content-warehouse-list|content-warehouse-create|content-warehouse-edit|content-warehouse-delete', ['only' => ['index', 'store']]);
    //     $this->middleware('user_permission:content-warehouse-create', ['only' => ['create', 'store']]);
    //     $this->middleware('user_permission:content-warehouse-edit', ['only' => ['edit', 'update']]);
    //     $this->middleware('user_permission:content-warehouse-delete', ['only' => ['destroy']]);
    // }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = json_decode(http_request('get', '/content-warehouse', request()->all()));
        return view('content.banner.index', compact('response'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $response = http_request('post', '/content-warehouse', $request->all(), ['image' => $request->image]);
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }

    public function destroy($id)
    {
        $response = http_request('delete', '/content-warehouse/' . $id);
        return response()->json($response->json(), $response->status());
    }
}
