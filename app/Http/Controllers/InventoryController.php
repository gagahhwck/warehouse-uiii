<?php

namespace App\Http\Controllers;

use App\Imports\InventoryImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Blade;

class InventoryController extends Controller
{
    function __construct()
    {
        $this->middleware('user_permission:asset-list|asset-create|asset-edit|asset-delete', ['only' => ['index', 'store']]);
        $this->middleware('user_permission:asset-create', ['only' => ['create', 'store']]);
        $this->middleware('user_permission:asset-edit', ['only' => ['edit', 'update']]);
        $this->middleware('user_permission:asset-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = json_decode(http_request('get',config('api.lms'). '/inventory', array_merge([
            'include' => 'source_income,location,sub_location,type_item,item_detail,item_year'
        ], request()->all())));
        return view('content.inventory.index', compact('response'));
    }

    public function create()
    {
        return view('content.inventory.create');
    }

    public function store(Request $request)
    {
        $response = http_request('post',config('api.lms'). '/inventory', $request->all(), ['image' => $request->image]);
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function print($inventory_number)
    {
        $inventory = json_decode(http_request('get',config('api.lms'). '/inventory/' . $inventory_number, request()->all()))->data;
        return view('content.inventory.print', compact('inventory'));
    }

    public function edit($inventory_number)
    {
        $inventory = json_decode(http_request('get',config('api.lms'). '/inventory/' . $inventory_number, request()->all()))->data;
        return view('content.inventory.edit', compact('inventory'));
    }

    public function detail($inventory_number)
    {
        $item = json_decode(http_request('get',config('api.lms'). '/inventory/' . $inventory_number, request()->all()))->data;
        return view('content.inventory.detail', compact('item'));
    }

    public function destroy($id)
    {
        $response = http_request('delete',config('api.lms'). '/inventory/' . $id);
        return response()->json($response->json(), $response->status());
    }

    public function import(Request $request)
    {
      ini_set('memory_limit', '-1');
      return Excel::import(new InventoryImport, $request->file('file'));
    }
}
