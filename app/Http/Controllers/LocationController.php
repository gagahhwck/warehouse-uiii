<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocationController extends Controller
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
        $response = json_decode(http_request('get',config('api.lms'). '/location', request()->all()));
        return view('content.location.index', compact('response'));
    }

    public function store(Request $request)
    {
        $response = http_request('post',config('api.lms'). '/location', $request->all());
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }

    public function destroy($location_code)
    {
        $response = http_request('delete',config('api.lms'). '/location/' . $location_code);
        return response()->json($response->json(), $response->status());
    }
}
