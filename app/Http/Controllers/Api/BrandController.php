<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BrandCollection;
use App\Http\Resources\BrandResource;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * @group Brands
 * 
 * APIs for creating, updating and removing brands.
 */
class BrandController extends Controller
{
    protected function brandValidator(Request $request)
    {
        $brand = Brand::select('id', 'name')->where('id', $request->brand)->first();

        return Validator::make($request->all(), [
            'name' => ['required', 'unique:brands,name,' . object_get($brand, 'id', null)],
        ], ['name.required' => 'Provide a name.']);
    }

    /**
     * Brand List
     * 
     * Get the list of brands.
     * 
     * @queryParam search string optional Filter the brand by name. No-example
     * 
     * @response 401 scenario="Unathorized" {"message": "Unauthenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"results":{"data":[{"id":1,"name":"Symply G"},{"id":2,"name":
     * "Symply G Marketing"},{"id":3,"name":"Pagoda Phils."},{"id":4,"name":"Maryland Manufacturing"},
     * {"id":5,"name":"Oxford Distributions Incorporated"},{"id":6,"name":"BLANK"},{"id":7,"name":
     * "CHOCOVRON GLOBAL CORP."}],"current_page":1,"total":7,"from":1,"to":7,"per_page":15,"last_page":1,
     * "path":"https:\/\/business.sprintydigital.com\/api\/brands","first_page_url":"https:\/\/business.sprintydigital.com\/api\/brands?page=1",
     * "last_page_url":"http:\/\/business.sprintydigital.com\/api\/brands?page=1","next_page_url":null,"prev_page_url":null}}
     */
    public function index(Request $request)
    {
        try {
            $brands = Brand::query();
            if ($request->search) {
                $brands = $brands->where('name', 'LIKE', '%' . $request->search . '%');
            }
            $brands = $brands->paginate();

            return response()->json(['results' => new BrandCollection($brands)]);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Create Brand
     * 
     * Attempt to validate and create a brand based on request values.
     * If values are validated, proceed to create the brand and return a 201 Created response.
     * 
     * @bodyParam name string required Must be unique. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated"}
     * @response 422 scenario="Unprocessable Content" {"name": "The name is required."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="OK" {"data":{"id":8,"name":"Dicey"},"message":"The brand has been created."}
     */
    public function store(Request $request)
    {
        try {
            $validator = $this->brandValidator($request);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $brand = new Brand($validator->validated());
            $brand->save();

            return response()->json([
                'data' => new BrandResource($brand),
                'message' => 'The brand has been created.'
            ], 201);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Update Brand
     * 
     * Attempt to fetch, validate and update a brand.
     * If the exists and validate, update the brand and return a 200 OK response
     * If not, return a 404 Not Found response or return 422 Unprocessable Content response.
     * 
     * @urlParam id int required Brand ID No-example
     * 
     * @bodyParam name string required Name of brand. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated"}
     * @response 404 scenario="Not Found" {"message": "The brand doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"name":["The name has already been taken."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message":"The brand has been updated."}
     */
    public function update(Request $request)
    {
        try {
            $brand = Brand::find($request->brand);
            if ($brand) {
                $validator = $this->brandValidator($request);

                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }

                $brand->fill($validator->validated());
                $brand->save();

                return response()->json(['message' => 'The brand has been updated.']);
            } else {
                return response()->json(['message' => 'The brand doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Show Brand
     * 
     * Attempt to fetch a brand by ID and return it to user.
     * 
     * @urlParam id int required Brand ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated"}
     * @response 404 scenario="Not Found" {"message": "The brand doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"result":{"id":8,"name":"Dicey"}}
     */
    public function show(Request $request)
    {
        try {
            $brand = Brand::find($request->brand);
            if ($brand) {
                return response()->json(['result' => new BrandResource($brand)]);
            } else {
                return response()->json(['message' => 'The brand doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Delete Brand
     * 
     * Attempt to fetch the brand by ID and remove it.
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated"}
     * @response 404 scenario="Not Found" {"message": "The brand doesn't exist."}
     * @response 409 scenario="Conflict" {"message": "Cannot delete brand because it is used on some item."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"result":{"id":8,"name":"Dicey"}}
     */
    public function destroy(Request $request)
    {
        try {
            $brand = Brand::find($request->brand);
            if ($brand) {
                if ($brand->items()->exists()) {
                    return response()->json(['message' => 'Cannot delete brand because it is used on some item.'], 409);
                } else {
                    $brand->delete();

                    return response()->json(['message' => 'The brand has been removed.']);
                }
            } else {
                return response()->json(['message' => 'The brand doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }
}
