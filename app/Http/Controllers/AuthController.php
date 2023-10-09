<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{

  public function index()
  {
    $token = request('ict');
    $response = json_decode(Http::withOptions(['verify' => false])->withHeaders(['key' => config('setting.api_key')])->withToken($token)->get(config('setting.api_url') . '/profile', ['log_name' => config('app.name')])->getBody());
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
    return redirect(config('app_link.sso') . '/login?redirect=' . (request('redirect') ?? url('/login')));
  }

  public function logout(Request $request)
  {
    $redirect = sso(config('app_link.sso') . '/logout-sso') . '&redirect=' . url('/login');
    session()->flush();
    return redirect($redirect);
  }
}
