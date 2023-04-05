<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    public function index()
    {
        $token = request('ict');
        $response = json_decode(Http::withOptions(['verify' => false])->withHeaders(['key' => config('setting.api_key')])->withToken($token)->get(config('setting.api_url') . '/profile')->getBody());
        if (isset($response->data)) {
            session(['token' => $token]);
            session(['user' => $response->data]);
            if (!hasPermission('logistic')) {
                http_request('post', '/logout');
                session()->flush();
                return redirect('/')->with('error', 'You not Authorizate');
            }
            return redirect('/')->with('success', 'Welcome Back, ' . session('user')->name);
        }
        return view('content.auth.login');
    }

    public function login(Request $request)
    {
        $response = json_decode(http_request('post', '/login', $request->all())->getBody());
        if (isset($response->token)) {
            session(['token' => $response->token], $response->expires_in);
            $response = json_decode(http_request('get', '/profile')->getBody());
            session(['user' => $response->data]);
            if (!hasPermission('logistic')) {
                http_request('post', '/logout');
                session()->flush();
                return response()->json([
                    'success' => false,
                    'message' => 'You not Authorizate',
                    'redirect' => route('dashboard'),
                ], 200);
            }
            return response()->json([
                'success' => true,
                'message' => 'Welcome back, ' .  session('user')->name,
                'redirect' => route('dashboard'),
            ], 200);
        }
        return response()->json([
            'success' => false,
            'message' => 'Please enter a correctly email and password.'
        ], 422);
    }

    public function logout(Request $request)
    {
        http_request('post', '/logout');
        session()->flush();
        return redirect('/');
    }
}
