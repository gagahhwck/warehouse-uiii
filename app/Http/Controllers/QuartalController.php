<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuartalController extends Controller
{
    function __construct()
    {
        $this->middleware('user_permission:quartal-list|quartal-create|quartal-edit|quartal-delete', ['only' => ['index', 'store']]);
        $this->middleware('user_permission:quartal-create', ['only' => ['create', 'store']]);
        $this->middleware('user_permission:quartal-edit', ['only' => ['edit', 'update']]);
        $this->middleware('user_permission:quartal-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = json_decode(http_request('get',config('api.lms'). '/quartal', request()->all()));
        // dd($response);
        return view('content.quartal.index', compact('response'));
    }

    public function store(Request $request)
    {
        $response = http_request('post',config('api.lms'). '/quartal', $request->all());
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }

    public function destroy($quartal_code)
    {
        $response = http_request('delete',config('api.lms'). '/quartal/' . $quartal_code);
        return response()->json($response->json(), $response->status());
    }
}
