<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
  public function account()
  {
    return view('content.profile.account');
  }

  public function security()
  {
    return view('content.profile.security');
  }

  public function change_password(Request $request)
  {
    $response = http_request('post', '/profile/change-password', $request->all());
    $result = json_decode($response->getBody());
    return response()->json($result, $response->status());
  }

  public function change_avatar(Request $request)
  {
    $request->validate([
      'avatar'    => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048']
    ]);
    $response = http_request('post', '/profile/change-avatar', $request->all(), $request->files);
    $result = json_decode($response->getBody());
    $user = json_decode(http_request('get', '/profile')->getBody());
    session(['user' => $user->data]);
    return response()->json($result, $response->status());
  }
}
