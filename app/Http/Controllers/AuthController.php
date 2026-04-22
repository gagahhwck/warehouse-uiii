<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OneLogin\Saml2\Auth;

class AuthController extends Controller
{
    public function index(Request $request)
    {
      $auth = new Auth(config('php-saml'));
      $redirectUrl = $auth->login(null, [], false, false, true);
      $request->session()->put('requestId', $auth->getLastRequestID());
      return redirect($redirectUrl);
    }

    public function logout()
    {
      http_request('post', config('api.gw') . '/logout');
      session()->flush();

      $auth = new Auth(config('php-saml'));
      $auth->logout();
    }
}
