<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    function __construct()
    {
        $this->middleware('user_permission:order-list|order-create|order-edit|order-delete', ['only' => ['index', 'store']]);
        $this->middleware('user_permission:order-create', ['only' => ['create', 'store']]);
        $this->middleware('user_permission:order-edit', ['only' => ['edit', 'update']]);
        $this->middleware('user_permission:order-delete', ['only' => ['destroy']]);
        // $this->middleware('user_permission:order-pdf', ['only' => ['pdf']]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = json_decode(http_request('get', '/order', array_merge([
            'include'   => 'user,user.employee,user.employee.position',
            'sort'      => 'created_at',
            'order'     => 'ASC'
        ], request()->all())));
        return view('content.order.index', compact('response'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
    public function show($invoice_number)
    {
        $response = (http_request('get', '/order/' . $invoice_number, request()->all()));
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        $response = http_request('post', '/order/' . $id, $request->all());
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function pdf($invoice_number)
    {
      $response = json_decode(http_request('get', '/pdf/' . $invoice_number, request()->all()))->data;
      // dd($response);
      $qrcode = '<img src="data:image/png;base64,' . http_request('get', '/generate-qr-code', ['text' => route('order.pdf', $invoice_number)])->json() . '" alt="QR Code" />';
      $pdf = Pdf::loadView('content.order.pdf', compact('response', 'qrcode'));

      return $pdf->stream('invoice ' . $response[0]->invoice_number . '.pdf');
    }

    public function approved(Request $request, $id)
    {
      $response = http_request('post', '/approved/' . $id, $request->all());
      $result = json_decode($response->getBody());
      return response()->json($result, $response->status());
    }
}
