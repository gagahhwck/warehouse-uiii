<?php

namespace App\Http\Middleware;

use Closure;
use OneLogin\Saml2\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Authenticate
{
  /**
   * Handle an incoming request.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
   * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
   */
  public function handle(Request $request, Closure $next)
  // {
  //   if (!session('token')) {
  //     session()->flush();
  //     return redirect('login');
  //   }
  //   if (!hasRole('Admin Logistic|Super Admin')) {
  //     http_request('post', config('api.gw') . '/logout');
  //     session()->flush();

  //     $auth = new Auth(config('php-saml'));
  //     $auth->logout();
  //   }

  //   return $next($request);
  // }
  {
    $response = json_decode(Http::withOptions(['verify' => false])->withHeaders(['key' => config('setting.api_key')])->withToken(session('token'))->get(config('setting.api_url') . '/profile', ['log_name' => config('app.name')])->getBody());
    if (!$response->success) {
      session()->flush();
      return redirect('login');
    }

    if (!hasRole('Admin Logistic|Super Admin')) {
      http_request('post', config('api.gw') . '/logout');
      session()->flush();

      $auth = new Auth(config('php-saml'));
      $auth->logout();
    }

    session(['user' => $response->data]);
    return $next($request);
  }
}
