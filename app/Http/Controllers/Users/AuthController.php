<?php
namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
  public function register(Request $request)
  {
    $vaild = $request->validate([
      'name' => 'required|string',
      'email' => 'required|email|unique:users,email,except,id',
      'status' => 'string',
      'phone_number' => 'string|min:9|unique:users,phone_number,except,id',
      'password' => 'required|string|min:8',
      'gender' => 'string',
      'location' => 'string',
      'DOB' => 'date',
      'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $users = User::create([
      'name' => $vaild['name'],
      'email' => $vaild['email'],
      'status' => $vaild['status'],
      'phone_number' => $vaild['phone_number'],
      'password' => $vaild['password'],
      'gender' => $vaild['gender'],
      'location' => $vaild['location'],
      'DOB' => $vaild['DOB']
    ]);

    //upload image
    if($request->hasFile('image'))
    {
      $users->addMediaFormRequest('image')->toMediaCollection('admin_avatar');
    }

    return response()->json([
      'message' => 'Register account success',
      'data' => $users,
      'image' => $users->getFirstMediaUrl('admin_avatar'),
    ],201);
  }

  public function login(Request $request)
  {
    $vaild = $request->validate([
      'email' => 'required|email',
      'password' => 'required|string|min:8'
    ]);

    $users = User::where('email', $vaild['email'])->first();

    if(! $users)
    {
      return response()->json([
        'message' => 'Invaild email or password'
      ],404);
    }

    if(! Hash::check($vaild['password'], $users->password))
    {
      return response()->json([
        'message' => 'Invaild password'
      ],404);
    }

    $token = $users->createToken('users access token',['users'])->accessToken;

    return response()->json([
      'message' => 'Customer login account success',
      'access_token' => $token,
      'type_token' => 'Barer'
    ],200);
  }
}