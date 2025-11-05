<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = json_decode(http_request('get',config('api.lms'). '/order', array_merge([
            'include'   => 'user,person_in_charge.mapping_employee_user.employee.position_history.position.work_location',
            'sort'      => 'created_at',
            'order'     => 'DESC'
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
        $response = (http_request('get',config('api.lms'). '/order/' . $invoice_number, request()->all()));
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($invoice_number)
    {
        $data = json_decode(http_request('get',config('api.lms'). '/order/' . $invoice_number))->data;
        return view('content.order.edit', compact('data'));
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
      // $response = http_request('post', '/order/' . $id, $request->all());
      // $result = json_decode($response->getBody());
      // return response()->json($result, $response->status());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
      $response = http_request('delete',config('api.lms'). '/order/' . $id);
      return response()->json($response->json(), $response->status());
    }

    public function pdf($invoice_number) //revisi ikutin seperti slip gaji
    {
      $response = json_decode(http_request('get',config('api.lms'). '/pdf/' . $invoice_number, request()->all()))->data;
      $qrcode = '<img src="data:image/png;base64,' . http_request('get',config('api.lms'). '/generate-qr-code', ['text' => route('order.pdf', $invoice_number)])->json() . '" alt="QR Code" />';
      $pdf = Pdf::loadView('content.order.pdf', compact('response', 'qrcode'));

      return $pdf->stream('invoice ' . $response[0]->invoice_number . '.pdf');
    }

    public function approved(Request $request, $id)
    {
      $response = http_request('post',config('api.lms'). '/approved/' . $id, $request->all());
      $result = json_decode($response->getBody());
      return response()->json($result, $response->status());
    }

    public function decline(Request $request, $id)
    {
      $response = http_request('post',config('api.lms'). '/decline/' . $id, $request->all());
      $result = json_decode($response->getBody());
      return response()->json($result, $response->status());
    }
}
