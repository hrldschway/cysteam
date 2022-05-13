<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ModifierCollection;
use App\Http\Resources\ModifierResource;
use App\Models\Modifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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

    public function index(Request $request)
    {
        $modifiers = Modifier::query();
        if ($request->search) {
            $modifiers = $modifiers->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $modifiers = $modifiers->orderBy('name')->paginate();

        return response()->json(['results' => new ModifierCollection($modifiers)]);
    }

    public function store(Request $request)
    {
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
    }

    public function update(Request $request)
    {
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
            return response()->json([
                'error' => 'The modifier doesn\'t exist.',
            ], 404);
        }
    }

    public function destroy(Request $request)
    {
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
    }
}
