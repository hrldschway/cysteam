<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryCollection;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    protected function categoryValidator(Request $request)
    {
        return Validator::make($request->all(), [
            'name' => ['required', 'unique:categories,name,' . object_get($request->category, 'id', null)],
            'image' => [Rule::requiredIf(function () use ($request) {
                $imagePath = Str::replaceFirst('storage/', '', object_get($request->category, 'image', null));
                return !Storage::disk('public')->exists($imagePath);
            }), 'image', 'max:2048'],
        ], [
            'image.required_if' => 'Please upload the image for category.',
            'image.image' => 'The uploaded file is not an image.',
            'image.max' => 'Please select a smaller image.'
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

            $fileName = 'category_' . $category->id . '.' . $request->image->extension();
            Storage::putFileAs('public/images/categories/', $request->image, $fileName);
            $category->image = 'storage/images/categories/' .  $fileName;
            $category->save();

            return response()->json(['status' => 'The category was created.']);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Unable to create category.']);
        }
    }

    public function update(Request $request, Category $category)
    {
        try {
            $validator = $this->categoryValidator($request);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $category->name = $request->name;
            $category->save();

            if ($request->image) {
                $fileName = 'category_' . $category->id . '.' . $request->image->extension();
                Storage::putFileAs('public/images/categories/', $request->image, $fileName);
                $category->image = 'storage/images/categories/' .  $fileName;
                $category->save();
            }

            return response()->json([
                'status' => 'success',
                'message' => 'The category has been updated.',
                'category' => new CategoryResource($category)
            ]);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'The category was not updated.']);
        }
    }

    public function show(Request $request)
    {
        $category = Category::find($request->category);

        if ($category) {
            return response()->json(['result' => new CategoryResource($category)]);
        } else {
            return response()->json(['error' => 'The category doesn\'t exist.'], 404);
        }
    }

    public function destroy(Request $request)
    {
        $category = Category::find($request->category);
        if ($category) {
            $category->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'The category has been deleted.'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'The category does not exist or has already been deleted.'
            ]);
        }
    }
}
