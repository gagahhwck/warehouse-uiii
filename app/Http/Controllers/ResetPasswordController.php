<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ResetPasswordController extends Controller
{
    public function index()
    {
        return view('content.auth.forgot-password');
    }

    public function send(Request $request)
    {
        $response = Http::withOptions(['verify' => false])->withHeaders(['key' => config('setting.api_key')])->withToken(session('token'))->post(config('setting.api_url') . '/forgot-password', $request->all());
        return response()->json($response->json(), $response->status());
    }

    public function reset(Request $request)
    {
        return view('content.auth.reset-password', ['token' => $request->token]);
    }

    public function submit(Request $request)
    {
        $response = json_decode(Http::withOptions(['verify' => false])->withHeaders(['key' => config('setting.api_key')])->withToken(session('token'))->post(config('setting.api_url') . '/reset-password', $request->all())->getBody());
        return $response->success
            ? redirect('/login')->with(['success' => __($response->message)])
            : redirect('/login')->with(['error' => __($response->message)]);
    }
}
