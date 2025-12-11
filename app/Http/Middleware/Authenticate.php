<?php

namespace App\Http\Middleware;

use Closure;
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
  // public function handle(Request $request, Closure $next)
  // {
  //   $response = json_decode(Http::withOptions(['verify' => false])->withHeaders(['key' => config('setting.api_key')])->withToken(session('token'))->get(config('api.gw') . '/profile')->getBody());
  //   if (!$response->success) {
  //       session()->flush();
  //       return redirect('/login');
  //   }

  //   session(['user' => $response->data]);
  //   return $next($request);
  // }

  public function handle(Request $request, Closure $next)
  {
      $response = Http::withOptions(['verify' => false])
          ->withHeaders([
              'User-Agent' => 'Mozilla/5.0',
              'key' => config('setting.api_key'),
          ])
          ->withToken(session('token'))
          ->get(config('api.gw') . '/profile')
          ->json();

      if (!$response || !($response['success'] ?? false)) {
          session()->flush();
          return redirect('/login');
      }

      session(['user' => $response['data']]);

      return $next($request);
  }

}
