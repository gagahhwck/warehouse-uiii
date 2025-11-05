<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use OneLogin\Saml2\Auth;

class SAMLController extends Controller
{
  public function acs(Request $request)
  {
    $auth = new Auth(config('php-saml'));
    $auth->processResponse($request->session()->get('requestId'));
    if (count($auth->getErrors()) > 0 || !$auth->isAuthenticated()) {
      return redirect('/login')->with('error', 'An error occurred processing SAML response');
    }
    $response = Http::withOptions(['verify' => false])->withHeaders([
      'key'       => config('setting.api_key'),
      'user-agent' => request()->userAgent(),
      'ip'        => request()->ip(),
      'log-name'  => 'Logistic',
    ])->post(config('setting.api_url') . '/saml/login', $request->all());
    if (isset($response->json()['token'])) {
      session(['token' => $response->json()['token']], $response->json()['expires_in']);
      $response = json_decode(http_request('get',config('api.gw'). '/profile'));
      session(['user' => $response->data]);
      if (!hasRole('Admin Logistic')) {
        http_request('post',config('api.gw'). '/logout');
        session()->flush();
        return redirect(config('app_link.sso'))->with('error', 'You not Authorizate');
      }
      return redirect('/')->with('success', 'Welcome Back, ' . session('user')->name);
    }
    return redirect('/login')->with('error', $response->json()['message']);
  }

  public function metadata()
  {
    $auth = new Auth(config('php-saml'));
    $metadata = $auth->getSettings()->getSPMetadata();
    $errors = $auth->getErrors();
    if (!empty($errors)) {
      throw new Exception('Invalid SP metadata: ' . implode(', ', $errors));
    }
    return response($metadata)->header('Content-Type', 'text/xml');
  }

  public function logout()
  {
    http_request('post',config('api.gw'). '/logout');
    session()->flush();

    $auth = new Auth(config('php-saml'));
    $auth->logout();
  }
}
