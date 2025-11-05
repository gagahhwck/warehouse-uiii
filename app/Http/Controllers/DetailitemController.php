<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DetailitemController extends Controller
{
    function __construct()
    {
        $this->middleware('user_permission:detail-list|detail-create|detail-edit|detail-delete', ['only' => ['index', 'store']]);
        $this->middleware('user_permission:detail-create', ['only' => ['create', 'store']]);
        $this->middleware('user_permission:detail-edit', ['only' => ['edit', 'update']]);
        $this->middleware('user_permission:detail-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = json_decode(http_request('get',config('api.lms'). '/itemdetail', request()->all()));
        return view('content.item-detail.index', compact('response'));
    }

    public function store(Request $request)
    {
        $response = http_request('post',config('api.lms'). '/itemdetail', $request->all());
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }

    public function destroy($id)
    {
        $response = http_request('delete',config('api.lms'). '/itemdetail/' . $id);
        return response()->json($response->json(), $response->status());
    }
}
