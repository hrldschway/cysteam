<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryCollection;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    protected function categoryValidator(Request $request)
    {
        return Validator::make($request->all(), [
            'name' => ['required', 'unique:categories,name,' . object_get($request->category, 'id', null)],
            'image' => ['required', 'image', 'max:2048'],
        ]);
    }

    public function index(Request $request)
    {
        $categories = Category::query();
        if ($request->search) {
            $categories = $categories->where('name', 'LIKE', '%' . $request->search . '%');
        }
        $categories = $categories->paginate();

        return response()->json([
            'results' => new CategoryCollection($categories)
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validator = $this->categoryValidator($request);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $category = new Category([
                'name' => $request->name
            ]);
            $category->save();

            Storage::put('public/images/categories/', $request->image);

            $category->image = 'storage/images/categories/' .  $request->image->hashName();
            $category->save();

            return response()->json(['status' => 'The category was created.']);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Unable to create category.']);
        }
    }

    /**
     * Update Category.
     *
     * @param Request $request
     * @param Category $category
     * @return void
     */
    public function update(Request $request, Category $category)
    {
        try {
            $validator = $this->categoryValidator($request);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $category->name = $validator->validated()['data']['name'];
            $category->image = $validator->validated()['data']['image'];
            $category->save();

            return response()->json([
                "status" => "success",
                "message" => "Category image was successfully uploaded.",
                "category" => new CategoryResource($category),
            ]);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'The category was not updated.']);
        }
    }
}
