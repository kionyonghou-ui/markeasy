<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Request\V1\BrandRequest;
use App\Models\Brands;
use App\Policies\BrandPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BrandController extends Controller
{
    public function index()
    {
        $brand = Brands::get();

        if(! $brand)
        {
            return response()->json([
                'message' => 'Brand not found'
            ],401);
        }

        return response()->json([
            'message' => true,
            'data' => $brand,
        ],200);
    }

    public function create(BrandRequest $request)
    {
        $vaild = $request->validated();

        $brand = Brands::create([
            'name' => $vaild['name'],
            'sub' => $vaild['sub'],
            'description' => $vaild['description'],
            'website' => $vaild['website'] ?? null,
            'status' => $vaild['status']
        ]);

        if(! $brand)
        {
            return response()->json([
                'message' => 'create brand faild!'
            ],401);
        }

        return response()->json([
            'message' => true,
            'data' => $brand,
        ],200);
    }
    //update brand
    public function update(Request $request,$id)
    {
        $brand = Brands::findOrFail($id);

        $vaild = $request->validate([
            'name' => 'string|nullable',
            'slu' => 'string|nullable',
            'description' => 'string|nullable',
            'website' => 'nullable|string',
            'status' => 'nullable|string'
        ]);

        if(! $brand){
            return response()->json([
                'message' => 'Not found'
            ],404);
        }

        $brand->update($vaild);

        return response()->json([
            'message' => 'Update brand successfully',
            'data' => $brand
        ],201);
    }
    // Delete brand by ID
    public function delete($id)
    {
        $deleted = Brands::destroy($id);

        if (! $deleted) {
            return response()->json([
                'status' => false,
                'message' => 'Brand not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Brand deleted successfully'
        ], 200);
    }

    
}
