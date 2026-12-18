<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Models\Categories;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $category = Categories::get();

        if(! $category){
            return response()->json([
                'message' => 'Not found'
            ],404);
        }

        return response()->json([
            'message' => true,
            'data' => $category
        ],200);
    }

    public function create(Request $request)
    {
        $vaild = $request->validate([
            'name' => ['required', 'string'],
            'sub' => ['required', 'string'],
            'status' => ['required', 'string'],
            'image' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $category = Categories::create([
            'name' => $vaild['name'],
            'sub' => $vaild['sub'],
            'status' => $vaild['status'],
        ]);
        //upload image
        if($request->hasFile('image')){
            $category->addMediaFormRequest('image')->toMediaCollection('cate_image');
        }

        return response()->json([
            'message' => 'Category created successfully',
            'data' => $category,
            'image' => $category->getFirstMediaUrl('cate_image'),
        ],201);
    }

    public function update(Request $request, $id)
    {
        $category = Categories::findOrFail($id);

        $vaild = $request->validate([
            'name' => 'nullable|string',
            'sub' => 'nullable|string',
            'status' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if(! $category){
            return response()->json([
                'message' => 'Not found'
            ],404);
        }

        $category->update($vaild);

        if($request->hasFile('image')){
            $category->addMediaFormRequest('image')->toMediaCollection('cate_image');
        }

        return response()->json([
            'message' => 'Update category successfully',
            'data' => $category,
            'image' => $category->getFirstMediaUrl('cate_image'),
        ],200);
    }
    //delete
    public function delete($id)
    {
        $category = Categories::destroy($id);

        if (! $category) {
            return response()->json([
                'status' => false,
                'message' => 'Brand not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Category deleted successfully'
        ], 200);
    }
}
