<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UnitsController extends Controller
{
    function __construct()
    {
        $this->middleware('user_permission:units-list|units-create|units-edit|units-delete', ['only' => ['index', 'store']]);
        $this->middleware('user_permission:units-create', ['only' => ['create', 'store']]);
        $this->middleware('user_permission:units-edit', ['only' => ['edit', 'update']]);
        $this->middleware('user_permission:units-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = json_decode(http_request('get',config('api.lms'). '/units', request()->all()));
        // dd($response);
        return view('content.units.index', compact('response'));
    }

    public function store(Request $request)
    {
        $response = http_request('post',config('api.lms'). '/units', $request->all());
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }

    public function destroy($id)
    {
        $response = http_request('delete',config('api.lms'). '/units/' . $id);
        return response()->json($response->json(), $response->status());
    }
}
