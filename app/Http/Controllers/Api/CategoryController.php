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
 * The API routes for creating, updating, retrieving and removing a Category.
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
     * Get the list of categories from the records.
     * If unauthenticated, returns a 401 Unauthenticated response.
     *
     * @queryParam search string Filter the categories by name. No-example
     * @queryParam page int Go to specific page. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"results":{"data":[{"id":1,"name":"Confection","image":"storage\/images\/categories\/category_1.jpg"}],"current_page":1,"total":1,"from":1,
     * "to":15,"per_page":15,"last_page":1,"path":"http://127.0.0.1:8000/api/categories","first_page_url":"http://127.0.0.1:8000/api/categories?page=1",
     * "last_page_url":"http://127.0.0.1:8000/api/categories?page=1","next_page_url":"http://127.0.0.1:8000/api/categories?page=1","prev_page_url":null}}
     */
    public function index(Request $request)
    {
        try {
            $categories = Category::query();
            if ($request->search) {
                $categories = $categories->where('name', 'LIKE', '%' . $request->search . '%');
            }
            $categories = $categories->paginate();

            return response()->json(['results' => new CategoryCollection($categories)]);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Create Category
     * 
     * Attempt to validate and create a category based on the value from the request.
     * 
     * If the value are valid the category will be created and returns a 200 OK response.
     * Otherwise, the request will fail and return a 422 Unprocessable Content response.
     * 
     * @bodyParam name string required The name of category. No-example
     * @bodyParam image file required The image to be used as display photo. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 422 scenario="Unprocessable Content" {"name":["The name field is required."], "image":["The image field is required."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="Created" {"message": "The category was created."}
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

            return response()->json(['message' => 'The category was created.'], 201);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Update Category
     * 
     * Attempt to validate and update an existing Category based on the value of request.
     * If the validation is successful, the category will be updated and return a 200 OK response.
     * Otherwise will return the validation message along with 422 Unprocessable Content response.
     * 
     * @urlParam id int required Category ID No-example
     *
     * @bodyParam name string required The name of category. No-example
     * @bodyParam image file required The image to be used as display photo. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message": "The category doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"name":["The name field is required."],"image":["The image field is required."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"status": "The category was updated."}
     */
    public function update(Request $request)
    {
        try {
            $category = Category::find($request->category);
            if ($category) {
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

                return response()->json(['message' => 'The category has been updated.']);
            } else {
                return response()->json(['message' => 'The category doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Show Category
     * 
     * Attempt to fetch a Category by ID.
     * If the category exists, the response will return the fetched category with 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam id int required Category ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message":"The category doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"result":{"id":1,"name":"Food","image":null}}
     */
    public function show(Request $request)
    {
        try {
            $category = Category::find($request->category);

            if ($category) {
                return response()->json(['result' => new CategoryResource($category)]);
            } else {
                return response()->json(['message' => 'The category doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Delete Category
     * 
     * Attempt to delete a category based on ID.
     * If the category exists, it will delete the category and return 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam id int required Category ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message":"The category doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" status {"status":"success","message":"The category has been deleted."}
     */
    public function destroy(Request $request)
    {
        try {
            $category = Category::find($request->category);
            if ($category) {
                $category->delete();

                return response()->json(['message' => 'The category has been deleted.']);
            } else {
                return response()->json(['message' => 'The category doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }
}
