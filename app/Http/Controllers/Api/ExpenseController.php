<?php

namespace App\Http\Controllers\Api;

use App\Enums\ExpenseCategory;
use App\Models\Expense;
use App\Http\Controllers\Controller;
use App\Http\Resources\ExpenseResource;
use App\Http\Resources\ExpenseResourceCollection;
use App\Models\ExpenseDistribution;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * @group Expenses
 * 
 * The APIs for creating, updating and removing expenses.
 */
class ExpenseController extends Controller
{
    protected function expenseValidator(Request $request)
    {
        $expense = Expense::find($request->modifier);
        return Validator::make($request->all(), [
            'user_id' => ['required'],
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
     * Expense List
     * 
     * Get the expenses.
     * 
     * @queryParam search string optional Filter the expenses by name. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"results":{"data":[{"id":1,"name":"Burger Add ons"},
     * {"id":4,"name":"Modal Modifier"},{"id":5,"name":"Rooms"},{"id":2,"name":"Vegies"},
     * {"id":3,"name":"Vehicle Rent"}],"current_page":1,"total":5,"from":1,"to":5,"per_page":15,
     * "last_page":1,"path":"https:\/\/business.sprintydigital.com\/api\/expenses","first_page_url":
     * "https:\/\/business.sprintydigital.com\/api\/expenses?page=1","last_page_url":
     * "https:\/\/business.sprintydigital.com\/api\/expenses?page=1","next_page_url":null,"prev_page_url":null}}
     */
    public function index(Request $request)
    {
        try {
            $expenses = Expense::query();
            if ($request->search) {
                $expenses = $expenses->where('name', 'LIKE', '%' . $request->search . '%');
            }

            $expenses = $expenses->paginate();

            return response()->json(['results' => new ExpenseResourceCollection($expenses)]);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Create Expense
     * 
     * Attempt to validate and create a expense based on request values.
     * If the values are valid, create the expense and return a 201 Created response.
     * If not, return a 422 Unprocessable Content response.
     * 
     * @bodyParam user_id int required Item ID No-example
     * @bodyParam reference required Reference No-example
     * @bodyParam particulars required Paticulars No-example
     * @bodyParam expense_at date required Expense Date No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 422 scenario="Unprocessable Content" {"user_id":["Select an user."],
     * "reference":["Provide a reference."],"particulars":["Provide a particulars."],"expense_at":["Provide a expense_at."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="Created" {"message": "The expense has been created.", "data": {"id": 1, "name": "Expense One"}}
     */
    public function store(Request $request)
    {
        try {
            $validator = $this->expenseValidator($request);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $expense = new Expense($validator->validated());
            $expense->save();

            return response()->json([
                'data' => new ExpenseResource($expense),
                'status' => 'The expense has been created.'
            ], 201);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Show Expense
     * 
     * Attempt to fetch the expense.
     * If the expense exist, return the expense and return a 200 OK response.
     * 
     * @urlParam id int required Expense ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 404 scenario="Not Found" {"message": "The expense doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"result":{"id":2,"name":"Dicey"}}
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
     * Update Expense
     * 
     * Attempt to fetch, validate and update an existing expense.
     * If the values are validated, update the expense and return a 200 response.
     * If the expense doesn't exist, return a 404 response.
     * If the values are not valid, return a 422 response.
     * 
     * @urlParam id int required Expense ID No-example
     * 
     * @bodyParam user_id int required Item ID No-example
     * @bodyParam reference required Reference No-example
     * @bodyParam particulars required Paticulars No-example
     * @bodyParam expense_at date required Expense Date No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 422 scenario="Unprocessable Content" {"user_id":["Select an user."],
     * "reference":["Provide a reference."],"particulars":["Provide a particulars."],"expense_at":["Provide a expense_at."]}
     * @response 404 scenario="Not Found" {"message": "The expense doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The expense has been updated.", "data": {"id": 1, "name": "Updated Expense"}}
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
     * Remove Expense
     * 
     * Attempt to fetch a expense and remove it.
     * If the expense exist, proceed to remove the expense and return a 200 OK response.
     * 
     * @urlParam id int required Expense ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 404 scenario="Not Found" {"message": "The expense doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The expense has been deleted."}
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

    /**
     * Create Expense with Expense Distributions
     * 
     * Attempt to validate and create a expense based on request values.
     * If the values are valid, create the expense and return a 201 Created response.
     * If not, return a 422 Unprocessable Content response.
     * 
     * @bodyParam expense json required Item ID No-example
     * @bodyParam expense_distributions json required Reference No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 422 scenario="Unprocessable Content" {"expense":["The expense must be a json object."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="Created" {"message": "The expense has been created."}
     */
    public function storeWithExpenseDistribution(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'expense' => ['required', 'json'],
                'expense_distributions' => ['required', 'json']
            ]);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            DB::transaction(function () use ($request) {
                $expenseJson = json_decode($request->expense);
                if (object_get($expenseJson, 'documentId', false)) {
                    $expense = Expense::firstOrNew([
                        'document_id' => object_get($expenseJson, 'documentId')
                    ]);
                    $expense->employee_id = object_get($expenseJson, 'employee_id');
                    $expense->supplier_id = object_get($expenseJson, 'supplier_id');
                    $expense->reference = object_get($expenseJson, 'reference');
                    $expense->particulars = object_get($expenseJson, 'particulars');
                    $expense->trucking_id = object_get($expenseJson, 'trucking_id');
                    $expense->expense_at = object_get($expenseJson, 'expense_date');
                    $expense->is_paid = false;
                    $expense->user_id = object_get($expenseJson, 'user_id');
                    $expense->expense_category = ExpenseCategory::MISCELLANEOUS_EXPENSE;
                    $expense->save();

                    foreach (json_decode($request->expense_distributions, true) as $expenseDistributions) {
                        foreach ($expenseDistributions as $expenseDistributionJson) {
                            $expenseDistribution = ExpenseDistribution::firstOrNew([
                                'amount' => Arr::get($expenseDistributionJson, 'amount'),
                                'expense_id' => $expense->id,
                                'account_title_id' => Arr::get($expenseDistributionJson['account_title'], 'id'),
                                'particulars' => Arr::get($expenseDistributionJson, 'particulars')
                            ]);
                            $expenseDistribution->save();
                        }
                    }
                }
            });

            return response()->json(['message' => 'The expense was created.']);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }
}
