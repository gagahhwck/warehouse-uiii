<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TypeitemController extends Controller
{
    function __construct()
    {
        $this->middleware('user_permission:tipeitem-list|tipeitem-create|tipeitem-edit|tipeitem-delete', ['only' => ['index', 'store']]);
        $this->middleware('user_permission:tipeitem-create', ['only' => ['create', 'store']]);
        $this->middleware('user_permission:tipeitem-edit', ['only' => ['edit', 'update']]);
        $this->middleware('user_permission:tipeitem-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = json_decode(http_request('get',config('api.lms'). '/itemgroup', request()->all()));
        return view('content.item-type.index', compact('response'));
    }

    public function store(Request $request)
    {
        $response = http_request('post',config('api.lms'). '/itemgroup', $request->all());
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }

    public function destroy($id)
    {
        $response = http_request('delete',config('api.lms'). '/itemgroup/' . $id);
        return response()->json($response->json(), $response->status());
    }
}
