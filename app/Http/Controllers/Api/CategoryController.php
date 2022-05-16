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

/**
 * @group Categories
 * 
 * APIs to manage the categories.
 */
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

    /**
     * Category List
     * 
     * Check if can get the list of category along with the additional information about the list and return a 200 OK response.
     * 
     * Otherwise, the request will fail if you are unauthenticated and return a 401 Unauthenticated response.
     * 
     * @response 401 scenario="Unathenticated" {"message": "Unathenticated."}
     * @apiResourceModel App\Models\Category paginate=15,paginate
     */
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

    /**
     * Create Category
     * 
     * Attempt to validate and create a category based on the value from the request.
     * 
     * If the value are valid the category will be created and returns a 200 OK response.
     * Otherwise, the request will fail and return a 422 Unprocessable Content response.
     * 
     * @bodyParam name string required The name of category. Example: Tablet
     * @bodyParam image file required The image to be used as display photo. No-example
     * 
     * @response 401 scenario="Unathenticated" {"message": "Unathenticated."}
     * @response 422 scenario="Unprocessable Content" {"name":["The name field is required."],"image":["The image field is required."]}
     * @responseField status The category was created.
     * 
     */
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

    /**
     * Update Category
     * 
     * Attempt to validate and update an existing Category based on the value of request.
     * If the validation is successful, the category will be updated and return a 200 OK response.
     * Otherwise will return the validation message along with 422 Unprocessable Content response.
     * 
     * @bodyParam name string required The name of category. Example: Tablet
     * @bodyParam image file required The image to be used as display photo. No-example
     * 
     * @response 401 scenario="Unathenticated" {"message": "Unathenticated."}
     * @response 422 scenario="Unprocessable Content" {"name":["The name field is required."],"image":["The image field is required."]}
     * @responseField status The category was updated.
     */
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

    /**
     * Show Category
     * 
     * Attempt to fetch a Category by ID.
     * If the category exists, the response will return the fetched category with 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @response 400 scenario="Not Found" {"error":"The category doesn't exist."}
     * @responseField result {"result":{"id":2,"name":"SYMPLY G KERATIN WITH CAMELLIA OIL & ALOE VERA","image":null}}
     */
    public function show(Request $request)
    {
        $category = Category::find($request->category);

        if ($category) {
            return response()->json(['result' => new CategoryResource($category)]);
        } else {
            return response()->json(['error' => 'The category doesn\'t exist.'], 404);
        }
    }

    /**
     * Delete Category
     * 
     * Attempt to delete a category based on ID.
     * If the category exists, it will delete the category and return 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @response 404 scenario="Not Found" {"status":"error","message":"The category does not exist or has already been deleted."}
     * @responseField status {"status":"success","message":"The category has been deleted."}
     */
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
            ], 404);
        }
    }
}
