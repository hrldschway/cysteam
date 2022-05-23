<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ModifierCollection;
use App\Http\Resources\ModifierResource;
use App\Models\Modifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * @group Modifiers
 * 
 * The APIs for creating, updating and removing item modifiers.
 */
class ModifierController extends Controller
{
    protected function modifierValidator(Request $request)
    {
        $modifier = Modifier::find($request->modifier);
        return Validator::make($request->all(), [
            'name' => ['required', 'unique:modifiers,name,' . object_get($modifier, 'id', null)],
        ], [
            'name.required' => 'Provide a name.'
        ]);
    }

    /**
     * Modifier List
     * 
     * Get the modifiers.
     * 
     * @queryParam search string optional Filter the modifiers by name. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"results":{"data":[{"id":1,"name":"Burger Add ons"},
     * {"id":4,"name":"Modal Modifier"},{"id":5,"name":"Rooms"},{"id":2,"name":"Vegies"},
     * {"id":3,"name":"Vehicle Rent"}],"current_page":1,"total":5,"from":1,"to":5,"per_page":15,
     * "last_page":1,"path":"https:\/\/business.sprintydigital.com\/api\/modifiers","first_page_url":
     * "https:\/\/business.sprintydigital.com\/api\/modifiers?page=1","last_page_url":
     * "https:\/\/business.sprintydigital.com\/api\/modifiers?page=1","next_page_url":null,"prev_page_url":null}}
     */
    public function index(Request $request)
    {
        try {
            $modifiers = Modifier::query();
            if ($request->search) {
                $modifiers = $modifiers->where('name', 'LIKE', '%' . $request->search . '%');
            }

            $modifiers = $modifiers->orderBy('name')->paginate();

            return response()->json(['results' => new ModifierCollection($modifiers)]);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Create Modifier
     * 
     * Attempt to validate and create a modifier based on request values.
     * If the values are valid, create the modifier and return a 201 Created response.
     * If not, return a 422 Unprocessable Content response.
     * 
     * @bodyParam name string required Must be unique in the records. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 422 scenario="Unprocessable Content" {"name": "Provide a name."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="Created" {"message": "The modifier has been created.", "data": {"id": 1, "name": "Modifier One"}}
     */
    public function store(Request $request)
    {
        try {
            $validator = $this->modifierValidator($request);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $modifier = new Modifier($validator->validated());
            $modifier->save();

            return response()->json([
                'data' => new ModifierResource($modifier),
                'status' => 'The modifier has been created.'
            ], 201);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Update Modifier
     * 
     * Attempt to fetch, validate and update an existing modifier.
     * If the values are validated, update the modifier and return a 200 response.
     * If the modifier doesn't exist, return a 404 response.
     * If the values are not valid, return a 422 response.
     * 
     * @urlParam id int required Modifier ID No-example
     * 
     * @bodyParam name string required Must be unique in the records. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 422 scenario="Unprocessable Content" {"name": "Provide a name."}
     * @response 404 scenario="Not Found" {"message": "The modifier doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The modifier has been updated.", "data": {"id": 1, "name": "Updated Modifier"}}
     */
    public function update(Request $request)
    {
        try {
            $modifier = Modifier::find($request->modifier);
            if ($modifier) {
                $validator = $this->modifierValidator($request);

                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }

                $modifier->fill($validator->validated());
                $modifier->save();

                return response()->json([
                    'data' => new ModifierResource($modifier),
                    'status' => 'The modifier has been updated.'
                ]);
            } else {
                return response()->json(['error' => 'The modifier doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Show Modifier
     * 
     * Attempt to fetch the modifier.
     * If the modifier exist, return the modifier and return a 200 OK response.
     * 
     * @urlParam id int required Modifier ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 404 scenario="Not Found" {"message": "The modifier doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"result":{"id":2,"name":"Dicey"}}
     */
    public function show(Request $request)
    {
        try {
            $modifier = Modifier::find($request->modifier);
            if ($modifier) {
                return response()->json(['result' => new ModifierResource($modifier)]);
            } else {
                return response()->json(['message' => 'The modifier doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Remove Modifier
     * 
     * Attempt to fetch a modifier and remove it.
     * If the modifier exist, proceed to remove the modifier and return a 200 OK response.
     * 
     * @urlParam id int required Modifier ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 404 scenario="Not Found" {"message": "The modifier doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The modifier has been deleted."}
     */
    public function destroy(Request $request)
    {
        try {
            $modifier = Modifier::find($request->modifier);

            if ($modifier) {
                $modifier->items()->detach();
                $modifier->delete();
                foreach ($modifier->modifierItems as $modifierItem) {
                    $modifierItem->delete();
                }

                return response()->json(['status' => 'The modifier has been deleted.']);
            } else {
                return response()->json(['error' => 'The modifier doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }
}
