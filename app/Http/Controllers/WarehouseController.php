<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    function __construct()
    {
        $this->middleware('user_permission:warehouse-list|warehouse-create|warehouse-edit|warehouse-delete', ['only' => ['index', 'store']]);
        $this->middleware('user_permission:warehouse-create', ['only' => ['create', 'store']]);
        $this->middleware('user_permission:warehouse-edit', ['only' => ['edit', 'update']]);
        $this->middleware('user_permission:warehouse-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = json_decode(http_request('get', '/warehouse', array_merge([
            'include' => 'category,type,units,quartal,year'
        ], request()->all())));
        return view('content.warehouse.index', compact('response'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('content.warehouse.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $response = http_request('post', '/warehouse', $request->all(), ['image' => $request->image]);
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($product_code)
    {
        $warehouse = json_decode(http_request('get', '/warehouse/' . $product_code, request()->all()))->data;
        return view('content.warehouse.edit', compact('warehouse'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $response = http_request('delete', '/warehouse/' . $id);
        return response()->json($response->json(), $response->status());
    }
}
