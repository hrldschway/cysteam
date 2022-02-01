<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    /**
     * Update Category.
     *
     * @param Request $request
     * @param Category $category
     * @return void
     */
    public function updateCategory(Request $request, Category $category)
    {
        $validator = Validator::make($request->all(), [
            'data.name' => ['required'],
            'data.image' => ['required', 'image64:jpeg,jpg,png'],
        ]);

        if ($validator->fails()) {
            throw new HttpResponseException(response()->json($validator->errors(), 422));
        }

        $category->name = $validator->validated()['data']['image'];
        $category->image = $validator->validated()['data']['image'];
        $category->save();

        return response()->json([
            "status" => "success",
            "message" => "Category image was successfully uploaded.",
            "category" => new CategoryResource($category),
        ]);
    }
}
