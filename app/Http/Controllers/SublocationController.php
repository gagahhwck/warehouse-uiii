<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SublocationController extends Controller
{
    function __construct()
    {
        $this->middleware('user_permission:location-list|location-create|location-edit|location-delete', ['only' => ['index', 'store']]);
        $this->middleware('user_permission:location-create', ['only' => ['create', 'store']]);
        $this->middleware('user_permission:location-edit', ['only' => ['edit', 'update']]);
        $this->middleware('user_permission:location-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = json_decode(http_request('get',config('api.lms'). '/sub-location', request()->all()));
        return view('content.sub-location.index', compact('response'));
    }

    public function store(Request $request)
    {
        $response = http_request('post',config('api.lms'). '/sub-location', $request->all());
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }

    public function destroy($code_sublocation)
    {
        $response = http_request('delete',config('api.lms'). '/sub-location/' . $code_sublocation);
        return response()->json($response->json(), $response->status());
    }
}
