<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
  public function profile(Request $request)
  {
    $admin = $request->user('admin');

    if(! $admin)
    {
      return response()->json([
        'message' => 'Unauthencated of admin'
      ],401);
    }

    return response()->json([
      'message' => 'Get profile admin success',
      'data' => $admin
    ],200);
  }

  public function update(Request $request)
  {
    //authencation
    $admin = $request->user('admin');

    $vaild = $request->validate([
      'name' => 'sometimes|required|string|nullable',
      'email' => ['sometimes','nullable','required','email',Rule::unique('admin','email')->ignore($admin->id)],
      'passowrd' => 'sometiems|nullable|required|string|min:8',
      'super_admin' => 'nullable|boolean',
      'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);

    if(! $admin)
    {
      return response()->json([
        'message' => 'Not found'
      ],404);
    }
    //update password
    if(!empty($vaild['passowrd']))
    {
      $vaild['passoward'] = Hash::make($vaild['passoward']);
    }else{
      unset($vaild['passowrd']);
    }
    //update field
    $admin->update($vaild);
    //replace imgae
    if($request->hasFile('image'))
    {
      $admin->addMediaFormRequest('image')->toMediaCollection('admin_avatar');
    }

    return response()->json([
      'message' => 'Update profile success',
      'data' => $admin,
      'image' => $admin->getFirstMediaUrl('admin_avatar'),
    ],201);

  }
  
}