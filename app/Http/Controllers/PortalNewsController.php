<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PortalNewsController extends Controller
{
    public function index()
    {
        $response = json_decode(Http::withOptions(['verify' => false])->get(config('setting.api_uiii') . '/headlines')->getBody());
        // dd($response);
        return view('content.news.index', [
            'title'     => 'Portal UIII News',
            'subtitle'  => 'News',
            'data'      => $response
        ]);
    }
}
