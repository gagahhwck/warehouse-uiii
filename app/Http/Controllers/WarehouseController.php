<?php

namespace App\Http\Controllers;

use App\Exports\warehouseCard;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class WarehouseController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index()
  {
    $response = json_decode(http_request('get',config('api.lms'). '/warehouse', array_merge(['include' => 'units,category'], request()->all())));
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
    //
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function show($id)
  {
    $data = json_decode(http_request('get',config('api.lms'). '/warehouse/' . $id .'/show', request()->all()));
    return view('content.warehouse.card', compact('data'));
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit($id)
  {
    $warehouse = json_decode(http_request('get',config('api.lms'). '/warehouse/' . $id, request()->all()))->data;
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
    $response = http_request('delete',config('api.lms'). '/warehouse/' . $id);
    return response()->json($response->json(), $response->status());
  }

  public function export($id)
  {
    ini_set('memory_limit', '-1');
    $data = json_decode(http_request('get',config('api.lms'). '/warehouse/'.$id .'/show', request()->all()));
    return Excel::download(new warehouseCard($data), 'Kartu Barang-'.$data->warehouse->name.'-'.date('now').'.xlsx');
  }
}
