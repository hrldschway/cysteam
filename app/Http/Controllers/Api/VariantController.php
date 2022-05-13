<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Variant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VariantController extends Controller
{
    protected function variantValidator(Request $request)
    {
        return Validator::make($request->all(), [
            'name' => ['required', 'unique:variants,name,' . object_get($request->variant, 'id', null)],
            'acronym' => ['required'],
        ], [
            'name.required' => 'Provide a name.',
            'name.unique' => 'The name is already in use. Provide another.',
            'acronym.required' => 'Provide an acronym.'
        ]);
    }

    public function store(Request $request)
    {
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
    }
}
