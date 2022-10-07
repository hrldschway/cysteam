<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Expense;
use App\Http\Controllers\Controller;
use App\Http\Resources\ExpenseResource;
use App\Http\Resources\ExpenseResourceCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ExpenseController extends Controller
{

    protected function expenseValidator(Request $request)
    {
        $expense = Expense::find($request->modifier);
        return Validator::make($request->all(), [
            'reference' => ['required'],
            'particulars' => ['required'],
            'expense_at' => ['date', 'required']
        ], [
            'reference.required' => 'Provide a reference.',
            'particulars.required' => 'Provide a particulars.',
            'expense_at.required' => 'Provide a expense_at.'
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $expenses = Expense::query();
            if ($request->search) {
                $expenses = $expenses->where('name', 'LIKE', '%' . $request->search . '%');
            }

            $expenses = $expenses->orderBy('name')->paginate();

            return response()->json(['results' => new ExpenseResource($expenses)]);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $validator = $this->expenseValidator($request);
            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $expense = new Expense($validator->validated());
            DB::transaction(function () use ($expense) {
                $expense->save();
            });

            return response()->json([
                'message' => 'The expense was created.',
                'data' => new ExpenseResource($expense)
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        try {
            $expense = Expense::find($request->expense);
            if (!$expense) {
                return response()->json(['message' => 'The expense doesn\'t exist.'], 404);
            }
            return response()->json(new ExpenseResource($expense));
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        try {
            $expense = Expense::find($request->expense);
            if (!$expense) {
                return response()->json(['message' => 'The expense doesn\'t exist.'], 404);
            }

            $validator = $this->expenseValidator($request);
            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $expense->fill($validator->validated());
            $expense->save();

            return response()->json([
                'message' => 'The expense was updated.',
                'data' => new ExpenseResource($expense)
            ]);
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        try {
            $expense = Expense::find($request->expense);
            if (!$expense) {
                return response()->json(['message' => 'The expense doesn\'t exist.'], 404);
            }

            DB::transaction(function () use ($expense) {
                foreach ($expense->expenseDistributions as $expenseDistribution) {
                    $expenseDistribution->delete();
                }
                $expense->delete();
            });

            return response()->json(['message' => 'The expense was deleted.']);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }
}
