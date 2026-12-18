<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthadminController extends Controller
{
  public function register(Request $request)
  {
    $vaild = $request->validate([
      'name' => 'required|string',
      'email' => 'required|email|unique:users,email,except,id',
      'passowrd' => 'required|string|min:8',
      'dob' => 'date',
      'super_admin' => 'boolean',
      'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $admin = Admin::create([
      'name' => $vaild['name'],
      'email' => $vaild['email'],
      'passowrd' => Hash::make($vaild['passowrd']),
      'dob' => $vaild['dob'],
      'super_admin' => false,
    ]);
    //upload image
    if($request->hasFile('image'))
    {
      $admin->addMediaFormRequest('image')->toMediaCollection('admin_avatar');
    }

    return response()->json([
      'message' => 'Register account successfully',
      'data' => $admin,
      'image' => $admin->getFirstMediaUrl('admin_avatar'),
    ],201);
  }

  public function login(Request $request)
  {
    $vaild = $request->validate([
      'email' => 'required|email',
      'passowrd' => 'required|string|min:8',
    ]);

    $admin = Admin::where('email', $vaild['email'])->first();

    if(! $admin)
    {
      return response()->json([
        'message' => 'Not found admin'
      ],404);
    }

    if(!Hash::check($vaild['passowrd'],$admin->passowrd))
    {
      return response()->json([
        'message' => 'Invaild password',
      ],404);
    }

    $token = $admin->createToken('Admin access token',['admin:manage'])->accessToken;

    return response()->json([
      'message' => 'Login successfully',
      'access_token' => $token,
      'type_token' => 'Barer'
    ],201);
  }

  public function logout(Request $request)
  {
    $user = $request->user('admin');
    //get curent access token
    $token = $user->token();
    //revoke access token
    $token->revoke();
    /// Revoke related refresh token
    $token->refreshToken?->revoke();
    return response()->json([
      'success' => true,
      'message' => 'Admin logged out success',
    ],200);
  }
}
