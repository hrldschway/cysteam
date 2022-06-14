<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ModifierItemCollection;
use App\Http\Resources\ModifierItemResource;
use App\Models\Modifier;
use App\Models\ModifierItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ModifierItemController extends Controller
{
    protected function modifierItemValidator(Request $request)
    {
        $modifier = Modifier::find($request->modifier);
        $modifierItem = ModifierItem::find($request->modifierItem);
        return Validator::make($request->all(), [
            'item_id' => ['bail', 'required', 'exists:items,id', function ($attribute, $value, $fail) use ($modifier, $modifierItem) {
                if (
                    $modifier && $modifier->modifierItems()->where('item_id', $value)
                    ->where('id', '!=', object_get($modifierItem, 'id', null))->exists()
                ) {
                    $fail('The item has an existing modifier item. Select another.');
                }
            }],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'price' => ['required', 'numeric', 'gt:0']
        ], [
            'item_id.required' => 'Select an item.',
            'quantity.required' => 'Provide a quantity.',
            'price.required' => 'Provide a price.'
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $modifier = Modifier::find($request->modifier);
            if ($modifier) {
                $modifierItems = $modifier->modifierItems();
                if ($request->search) {
                    $modifierItems = $modifierItems->whereHas('item', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->search . '%');
                    });
                }
                $modifierItems = $modifierItems->paginate();
                return response()->json(new ModifierItemCollection($modifierItems));
            }
            return response()->json(['message' => 'The modifier doesn\'t exist.'], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $modifier = Modifier::find($request->modifier);
            if ($modifier) {
                $validator = $this->modifierItemValidator($request);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }
                DB::transaction(function () use ($modifier, $validator) {
                    $modifierItem = new ModifierItem($validator->validated());
                    $modifierItem->modifier_id = $modifier->id;
                    $modifierItem->save();
                });
                return response()->json(['message' => 'The modifier item has been created.'], 201);
            }
            return response()->json(['message' => 'The modifier doesn\'t exist.'], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        try {
            $modifierItem = ModifierItem::find($request->modifierItem);
            if ($modifierItem) {
                return response()->json(new ModifierItemResource($modifierItem));
            }
            return response()->json(['message' => 'The modifier item doesn\'t exist.'], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        try {
            $modifier = Modifier::find($request->modifier);
            if ($modifier) {
                $modifierItem = ModifierItem::find($request->modifierItem);
                if ($modifierItem) {
                    $validator = $this->modifierItemValidator($request);
                    if ($validator->fails()) {
                        return response()->json($validator->errors(), 422);
                    }
                    DB::transaction(function () use ($modifierItem, $validator) {
                        $modifierItem->fill($validator->validated());
                        $modifierItem->save();
                    });
                    return response()->json(['message' => 'The modifier item has been updated.']);
                }
                return response()->json(['message' => 'The modifier item doesn\'t exist.'], 404);
            }
            return response()->json(['message' => 'The modifier doesn\'t exist.'], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        try {
            $modifierItem = ModifierItem::find($request->modifierItem);
            if ($modifierItem) {
                $modifierItem->delete();
                return response()->json(['message' => 'The modifier item has been deleted.']);
            }
            return response()->json(['message' => 'The modifier item doesn\'t exist.'], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }
}
