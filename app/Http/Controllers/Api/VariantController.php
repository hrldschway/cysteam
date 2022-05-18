<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VariantCollection;
use App\Http\Resources\VariantResource;
use App\Models\Variant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * @group Variants
 * 
 * API routes to manage the categories.
 */
class VariantController extends Controller
{
    protected function variantValidator(Request $request)
    {
        $variant = Variant::find($request->variant);
        return Validator::make($request->all(), [
            'name' => ['required', 'unique:variants,name,' . object_get($variant, 'id', null)],
            'acronym' => ['required'],
        ], [
            'name.required' => 'Provide a name.',
            'name.unique' => 'The name is already in use. Provide another.',
            'acronym.required' => 'Provide an acronym.'
        ]);
    }

    /**
     * Variant List
     *
     * Get the list of variants from the records.
     * If unauthenticated, returns a 401 Unauthenticated response.
     *
     * @queryParam search string Filter the variants by name. No-example
     * @queryParam page int Go to specific page. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"results":{"data":[{"id":1,"name":"Medium Sized",
     * "acronym":"M"}],"current_page":1,"total":1,"from":1,"to":1,"per_page":15,"last_page":1,
     * "path":"http:\/\/127.0.0.1:8000\/api\/variants","first_page_url":"http:\/\/127.0.0.1:8000\/api\/variants?page=1",
     * "last_page_url":"http:\/\/127.0.0.1:8000\/api\/variants?page=1","next_page_url":null,"prev_page_url":null}}
     */
    public function index(Request $request)
    {
        try {
            $variants = Variant::query();
            if ($request->search) {
                $variants = $variants->where('name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('acronym', 'LIKE', '%' . $request->search . '%');
            }
            $variants = $variants->paginate();

            return response()->json(['results' => new VariantCollection($variants)]);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Create Variant
     * 
     * Attempt to validate and create a variant based on the value from the request.
     * 
     * If the value are valid the variant will be created and returns a 200 OK response.
     * Otherwise, the request will fail and return a 422 Unprocessable Content response.
     * 
     * @bodyParam name string required The name of variant. No-example
     * @bodyParam acronym string required The acronym of variant. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 422 scenario="Unprocessable Content" {"name":["The name field is required."],"acronym":["The acronym field is required."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"status": "The variant was created."}
     */
    public function store(Request $request)
    {
        try {
            $validator = $this->variantValidator($request);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $variant = new Variant([
                'name' => $request->name,
                'acronym' => $request->acronym,
            ]);
            $variant->save();

            return response()->json(['status' => 'The variant has been created.']);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Update Variant
     * 
     * Attempt to validate and update an existing Variant based on the value of request.
     * If the validation is successful, the variant will be updated and return a 200 OK response.
     * Otherwise will return the validation message along with 422 Unprocessable Content response.
     *
     * @urlParam id int required Variant ID No-example
     * 
     * @bodyParam name string required The name of variant. No-example
     * @bodyParam acronym string required The acronym of variant. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"error" => "The variant doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"name":["The name field is required."],"acronym":["The acronym field is required."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"status": "The variant was updated."}
     */
    public function update(Request $request)
    {
        try {
            $variant = Variant::find($request->variant);
            if ($variant) {
                $validator = $this->variantValidator($request);

                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }

                $variant->name = $request->name;
                $variant->acronym = $request->acronym;
                $variant->save();

                return response()->json(['status' => 'The variant has been updated.']);
            } else {
                return response()->json(['error' => 'The variant doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Show Variant
     * 
     * Attempt to fetch a Variant by ID.
     * If the variant exists, the response will return the fetched variant with 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam id int required Variant ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message":"The variant doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"result":{"id":1,"name":"Medium","acronym":"M"}}
     */
    public function show(Request $request)
    {
        try {
            $variant = Variant::find($request->variant);
            if ($variant) {
                return response()->json(['result' => new VariantResource($variant)]);
            } else {
                return response()->json(['error' => 'The variant doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Delete Variant
     * 
     * Attempt to delete a variant based on ID.
     * If the variant exists, it will delete the variant and return 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam id int required Variant ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"status":"message","message":"The variant doesn't exist.."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"status":"success","message":"The variant has been deleted."}
     */
    public function destroy(Request $request)
    {
        try {
            $variant = Variant::find($request->variant);
            if ($variant) {
                foreach ($variant->itemVariants as $itemVariant) {
                    $itemVariant->delete();
                }
                $variant->delete();

                return response()->json(['status' => 'The variant has been deleted.']);
            } else {
                return response()->json(['error' => 'The variant doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }
}
