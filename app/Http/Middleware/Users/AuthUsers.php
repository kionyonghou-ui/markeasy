<?php
namespace App\Http\Middleware\Users;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthUsers {
  //auth for check user

  public function handle(Request $request, Closure $next): JsonResponse
  {
    if(! $request->user('user'))
    {
      return response()->json([
        'message' => 'Unauthencated users',
      ],404);
    }
    return $request($next);
  }
}