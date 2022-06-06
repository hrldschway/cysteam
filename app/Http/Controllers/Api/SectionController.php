<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SectionCollection;
use App\Http\Resources\SectionResource;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * @group Sections
 * 
 * The API routes for creating, updating, retrieving and removing a Section.
 */
class SectionController extends Controller
{
    protected function sectionValidator(Request $request)
    {
        $section = Section::find($request->section);
        return Validator::make($request->all(), [
            'name' => ['required', 'unique:sections,name,' . object_get($section, 'id', null)]
        ], [
            'name.required' => 'Please provide a name.',
            'name.unique' => 'The name is already in use. Provide another.'
        ]);
    }

    /**
     * Section List
     * 
     * Check if can get the list of section along with the additional information about the list and return a 200 OK response.
     * 
     * Otherwise, the request will fail if you are unauthenticated and return a 401 Unauthenticated response.
     * 
     * @queryParam search string Filter the sections by name. No-example
     * @queryParam page int Go to specific page. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"results":{"data":[{"id":1,"name":"Food"}],"current_page":1,"total":1,"from":1,"to":1,"per_page":15,
     * "last_page":1,"path":"http:\/\/127.0.0.1:8000\/api\/sections","first_page_url":"http:\/\/127.0.0.1:8000\/api\/sections?page=1",
     * "last_page_url":"http:\/\/127.0.0.1:8000\/api\/sections?page=1","next_page_url":null,"prev_page_url":null}}
     */
    public function index(Request $request)
    {
        try {
            $sections = Section::query();
            if ($request->search) {
                $sections = $sections->where('name', 'LIKE', '%' . $request->search . '%');
            }
            $sections = $sections->orderBy('name')->paginate();

            return response()->json(['results' => new SectionCollection($sections)]);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Create Section
     * 
     * Attempt to validate and create a section based on the value from the request.
     * 
     * If the value are valid the section will be created and returns a 200 OK response.
     * Otherwise, the request will fail and return a 422 Unprocessable Content response.
     * 
     * @bodyParam name string required The name of section. Example: Tablet
     * @bodyParam image file required The image to be used as display photo. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 422 scenario="Unprocessable Content" {"name":["The name field is required."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"results":{"data":[{"id":1,"name":"PERFUMED SHAMPOO"}],"current_page":1,
     * "total":1,"from":1,"to":1,"per_page":15,"last_page":1,"path":"http:\/\/127.0.0.1:8000\/api\/sections",
     * "first_page_url":"http:\/\/127.0.0.1:8000\/api\/sections?page=1","last_page_url":"http:\/\/127.0.0.1:8000\/api\/sections?page=1",
     * "next_page_url":null,"prev_page_url":null}}
     */
    public function store(Request $request)
    {
        try {
            $validator = $this->sectionValidator($request);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $section = new Section();
            $section->name = $request->name;
            $section->save();

            return response()->json(['message' => 'The section has been created.']);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Update Section
     * 
     * Attempt to validate and update an existing Section based on the value of request.
     * If the validation is successful, the section will be updated and return a 200 OK response.
     * Otherwise will return the validation message along with 422 Unprocessable Content response.
     * 
     * @urlParam id int required Section ID No-example
     * 
     * @bodyParam name string required The name of section. Example: Section
     * @bodyParam image file required The image to be used as display photo. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message": "The section doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"name":["The name field is required."],"image":["The image field is required."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"status":"The section has been updated."}
     */
    public function update(Request $request)
    {
        try {
            $section = Section::find($request->section);
            if ($section) {
                $validator = $this->sectionValidator($request);

                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }

                $section->name = $request->name;
                $section->save();

                return response()->json(['message' => 'The section has been updated.']);
            } else {
                return response()->json(['message' => 'The section doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Show Section
     * 
     * Attempt to fetch a Section by ID.
     * If the section exists, the response will return the fetched section with 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam id int required Section ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message":"The section doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"result":{"id":1,"name":"Food"}}
     */
    public function show(Request $request)
    {
        try {
            $section = Section::find($request->section);
            if ($section) {
                return response()->json(['result' => new SectionResource($section)]);
            } else {
                return response()->json(['message' => 'The section doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Delete Section
     * 
     * Attempt to delete a section based on ID.
     * If the section exists, it will delete the section and return 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam id int required Section ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message": "The section doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"status":"success","message":"The section has been deleted."}
     */
    public function destroy(Request $request)
    {
        try {
            $section = Section::find($request->section);

            if ($section) {
                $section->delete();
                return response()->json(['message' => 'The section has been deleted.']);
            } else {
                return response()->json(['message' => 'The section doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }
}
