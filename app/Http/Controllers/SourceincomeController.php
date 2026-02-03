<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SourceincomeController extends Controller
{
    function __construct()
    {
        $this->middleware('user_permission:sumber-list|sumber-create|sumber-edit|sumber-delete', ['only' => ['index', 'store']]);
        $this->middleware('user_permission:sumber-create', ['only' => ['create', 'store']]);
        $this->middleware('user_permission:sumber-edit', ['only' => ['edit', 'update']]);
        $this->middleware('user_permission:sumber-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = json_decode(http_request('get',config('api.lms'). '/sourceincome', request()->all()));
        return view('content.source-income.index', compact('response'));
    }

    public function store(Request $request)
    {
        $response = http_request('post',config('api.lms'). '/sourceincome', $request->all());
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }

    public function destroy($sources_code)
    {
        $response = http_request('delete',config('api.lms'). '/sourceincome/' . $sources_code);
        return response()->json($response->json(), $response->status());
    }
}
