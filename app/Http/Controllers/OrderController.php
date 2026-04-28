<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = json_decode(http_request('get',config('api.ema'). '/4c76e10c981326a6fa92231afd15d068/0/1', request()->all()))->data;
        $struktur_id = $response[0]->orgverid ?? 0;
        return view('content.order.index', compact('struktur_id'));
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
     * @param  int  $invoice_number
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
     * @param  int  $invoice_number
     * @return \Illuminate\Http\Response
     */
    public function edit($invoice_number)
    {
        $data = json_decode(http_request('get',config('api.lms'). '/invoice/' . $invoice_number))->data;
        $status = json_decode(http_request('get',config('api.lms'). '/warehouse-status', array_merge(['include' => 'personInCharge.mapping_employee_user.employee'])));
        return view('content.order.edit', compact('data', 'status'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $invoice_number
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $invoice_number)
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
      $response = http_request('delete',config('api.lms'). '/order/' . $id);
      return response()->json($response->json(), $response->status());
    }

    /**
     * Generate PDF for the specified resource.
     *
     * @param  int  $invoice_number
     * @return \Illuminate\Http\Response
     */
    // public function pdf($invoice_number) //revisi ikutin seperti slip gaji
    // {
    //   $response = json_decode(http_request('get',config('api.lms'). '/pdf/' . $invoice_number, request()->all()))->data;
    //   $qrcode = '<img src="data:image/png;base64,' . http_request('get',config('api.lms'). '/generate-qr-code', ['text' => route('order.pdf', $invoice_number)])->json() . '" alt="QR Code" />';
    //   $pdf = Pdf::loadView('content.order.pdf', compact('response', 'qrcode'));

    //   return $pdf->stream('invoice ' . $response[0]->invoice_number . '.pdf');
    // }

    /**
     * Approve the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function approved(Request $request, $id)
    {
      $response = http_request('post',config('api.lms'). '/approved/' . $id, $request->all());
      $result = json_decode($response->getBody());
      return response()->json($result, $response->status());
    }

    /**
     * Decline the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function decline(Request $request, $id)
    {
      $response = http_request('post',config('api.lms'). '/decline/' . $id, $request->all());
      $result = json_decode($response->getBody());
      return response()->json($result, $response->status());
    }
}
