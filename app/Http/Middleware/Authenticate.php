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
  public function handle(Request $request, Closure $next)
  {
    $response = Http::withOptions(['verify' => false])
    ->withHeaders([
        'User-Agent' => 'Laravel-Client',
        'key' => config('setting.api_key')
    ])
    ->withToken(session('token'))
    ->get(config('api.gw') . '/profile');


    session(['user' => $response->data]);
    return $next($request);
  }
}
