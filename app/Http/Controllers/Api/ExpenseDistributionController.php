<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseDistribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ExpenseDistributionController extends Controller
{
    protected function expenseDistributionValidator(Request $request)
    {
        return Validator::make($request->all(), [
            'account_title_id' => ['bail', 'required'],
            'particulars' => ['required', 'numeric', 'gt:0'],
            'amount' => ['required', 'numeric', 'gt:0']
        ], [
            'account_title_id.required' => 'Select an account title.',
            'particulars.required' => 'Provide a particulars.',
            'amount.required' => 'Provide a amount.'
        ]);
    }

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

    public function store(Request $request)
    {
        try {
            $modifier = Modifier::find($request->modifier);
            if ($modifier) {
                $validator = $this->expenseDistributionValidator($request);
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

    public function update(Request $request)
    {
        try {
            $modifier = Modifier::find($request->modifier);
            if ($modifier) {
                $modifierItem = ModifierItem::find($request->modifierItem);
                if ($modifierItem) {
                    $validator = $this->expenseDistributionValidator($request);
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
