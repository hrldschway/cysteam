<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VariantCollection;
use App\Http\Resources\VariantResource;
use App\Models\Variant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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

    public function index(Request $request)
    {
        $variants = Variant::query();
        if ($request->search) {
            $variants = $variants->where('name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('acronym', 'LIKE', '%' . $request->search . '%');
        }
        $variants = $variants->paginate();

        return response()->json([
            'results' => new VariantCollection($variants)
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

    public function update(Request $request)
    {
        $variant = Variant::find($request->variant);
        if ($variant) {
            $validator = $this->variantValidator($request);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $variant->name = $request->name;
            $variant->acronym = $request->acronym;
            $variant->save();

            return response()->json([
                'status' => 'The variant has been updated.',
            ]);
        } else {
            return response()->json([
                'error' => 'The variant does not exist or has already been deleted.'
            ]);
        }
    }

    public function show(Request $request)
    {
        $variant = Variant::find($request->variant);
        if ($variant) {
            return response()->json([
                'result' => new VariantResource($variant)
            ]);
        } else {
            return response()->json(['error' => 'The variant does not exist.']);
        }
    }

    public function destroy(Request $request)
    {
        $variant = Variant::find($request->variant);
        if ($variant) {
            foreach ($variant->itemVariants as $itemVariant) {
                $itemVariant->delete();
            }
            $variant->delete();

            return response()->json([
                'status' => 'The variant has been deleted.'
            ]);
        } else {
            return response()->json([
                'error' => 'The variant does not exist or has already been deleted.'
            ]);
        }
    }
}
