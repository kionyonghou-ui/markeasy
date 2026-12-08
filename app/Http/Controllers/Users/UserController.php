<?php
namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
  public function profile(Request $request)
  {
    $user = $request->user('user');
    //check user
    if(! $user)
    {
      return response()->json([
        'message' => 'Not found'
      ],404);
    }

    return response()->json([
      'message' => 'Get profile success',
      'data' => $user,
    ],200);
  }

  public function update(Request $request)
  {
    $user = $request->user('user');

    if(! $user)
    {
      return response()->json([
        'message' => 'User not found'
      ],404);
    }

    $vaild = $request->validate([
      'name' => ['sometimes','string','nullable'],
      'email' => ['sometimes', 'nullable', 'email', Rule::unique('users','email')->ignore($user->id)],
      'password' => ['sometimes','nullable','string', 'min:8'],
      'DOB' => ['sometimes', 'nullable', 'date'],
      'gender' => ['sometimes', 'string', 'nullable'],
      'location' => ['sometimes', 'nullable','string'],
      'phone_number' => ['sometimes','nullable'],
      'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if(!empty($vaild['password']))
    {
      $vaild['password'] = Hash::make($vaild['password']);
    }else{
      unset($vaild['password']);
    }

    $user->update($vaild);

    //replace image
    if($request->hasFile('image'))
    {
      $user->addMediaFormRequest('image')->toMediaCollection('user_avatar');
    }

    return response()->json([
      'message' => 'Update profile success',
      'data' => $user,
      'image' => $user->getFristMediaUrl('user_avatar'),
    ],201);
  }

  public function logout(Request $request)
  {
    $user = $request->user('user');
    //get curent access token
    $token = $user->token();
    //revoke access token
    $token->revoke();
    /// Revoke related refresh token
    $token->refreshToken?->revoke();
    return response()->json([
      'success' => true,
      'message' => 'User logged out success',
    ],200);
  }
}