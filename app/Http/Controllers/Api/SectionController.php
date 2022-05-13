<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SectionCollection;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SectionController extends Controller
{
    protected function sectionValidator(Request $request)
    {
        return Validator::make($request->all(), [
            'name' => ['required', 'unique:sections,name,' . object_get($request->section, 'id', null)]
        ], [
            'name.required' => 'Please provide a name.',
            'name.unique' => 'The name is already in use. Provide another.'
        ]);
    }

    public function index(Request $request)
    {
        $sections = Section::query();
        if ($request->search) {
            $sections = $sections->where('name', 'LIKE', '%' . $request->search . '%');
        }
        $sections = $sections->paginate();

        return response()->json([
            'results' => new SectionCollection($sections)
        ]);
    }

    public function store(Request $request)
    {
        $validator = $this->sectionValidator($request);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $section = new Section();
        $section->name = $request->name;
        $section->save();

        return response()->json(['status' => 'The section has been created.']);
    }

    public function update(Request $request)
    {
        $section = Section::find($request->section);
        if ($section) {
            $validator = $this->sectionValidator($request);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $section->name = $request->name;
            $section->save();

            return response()->json(['status' => 'The section has been updated.']);
        } else {
            return response()->json(['error' => 'The section does not exist or has already been deleted.']);
        }
    }

    public function destroy(Request $request)
    {
        $section = Section::find($request->section);

        if ($section) {
            $section->delete();
            return response()->json(['status' => 'The section has been deleted.']);
        } else {
            return response()->json(['error' => 'The section does not exist or has already been deleted.']);
        }
    }
}
