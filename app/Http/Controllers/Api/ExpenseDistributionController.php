<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExpenseDistributionCollection;
use App\Models\Expense;
use App\Models\ExpenseDistribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * @group Expense Distributions
 * 
 * The API routes for creating,retrieving and removing a Expense Distribution.
 */
class ExpenseDistributionController extends Controller
{
    protected function expenseDistributionValidator(Request $request)
    {
        return Validator::make($request->all(), [
            'account_title_id' => ['bail', 'required'],
            'particulars' => ['required'],
            'amount' => ['required', 'numeric', 'gt:0']
        ], [
            'account_title_id.required' => 'Select an account title.',
            'particulars.required' => 'Provide a particulars.',
            'amount.required' => 'Provide a amount.'
        ]);
    }

    /**
     * Expense Distributions
     * 
     * Get the expense distributions of specified expense.
     * If Expense exists, it will fetch the expense distributions and return a 200 OK response.
     * If not, return a 404 Not Found response.
     * 
     * @urlParam expense int required Expense ID No-example
     * 
     * @queryParam search string optional Filter the expense distributions of expense by particulars. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"data":[{"id":8,"item":{"id":15,"name":"Crema de Fruta"},"quantity":"13.000",
     * "price":"150.00"},{"id": 1, "account_title": null,"particulars": "Swift Test 23", "amount": "123123.00"}],"current_page":1,"total":2,
     * "from":1,"to":2,"per_page":15,"last_page":1,"path":"http:\/\/127.0.0.1:8000\/api\/expenses\/8\/expense-distributions",
     * "first_page_url":"http:\/\/127.0.0.1:8000\/api\/expenses\/8\/expense-distributions?page=1","last_page_url":
     * "http:\/\/127.0.0.1:8000\/api\/expenses\/8\/expense-distributions?page=1","next_page_url":null,"prev_page_url":null}
     */
    public function index(Request $request)
    {
        try {
            $expense = Expense::find($request->expense);
            if ($expense) {
                $expenseDistributions = $expense->expenseDistributions();
                if ($request->search) {
                    $expenseDistributions = $expenseDistributions->where('particulars', 'LIKE', '%' . $request->search . '%');
                }
                $expenseDistributions = $expenseDistributions->paginate();
                return response()->json(new ExpenseDistributionCollection($expenseDistributions));
            }
            return response()->json(['message' => 'The expense doesn\'t exist.'], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Create Expense Distributions
     * 
     * Attempt to validate and create a Expense Distributions using the request values.
     * If the values are valid, the Expense Distributions will be created and returns a 201 Created response.
     * 
     * @urlParam expense int required Expense ID No-example
     * 
     * @bodyParam account_title_id int required Must be an ID of existing account title. No-example
     * @bodyParam particulars required Particulars of expense. No-example
     * @bodyParam amount numeric required Amount of Expense Distributions. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 422 scenario="Unprocessable Content" {"account_title_id":["Select an account title."],
     * "particulars":["Provide a particulars."],"amount":["Provide a amount."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="Created" {"message": "The Expense Distributions has been created."}
     */
    public function store(Request $request)
    {
        try {
            $expense = Expense::find($request->expense);
            if ($expense) {
                $validator = $this->expenseDistributionValidator($request);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }
                DB::transaction(function () use ($expense, $validator) {
                    $expenseDistribution = new ExpenseDistribution($validator->validated());
                    $expenseDistribution->expense_id = $expense->id;
                    $expenseDistribution->save();
                });
                return response()->json(['message' => 'The expense distribution has been created.'], 201);
            }
            return response()->json(['message' => 'The expense doesn\'t exist.'], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Delete Expense Distribution
     * 
     * Attempt to delete an expense distribution based on ID.
     * If the expense distribution exists, it will delete the expense distribution and return 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam expenseDistribution int required Expense Distribution ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message":"The expense distribution doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message":"The expense distribution has been deleted."}
     */
    public function destroy(Request $request)
    {
        try {
            $expenseDistribution = ExpenseDistribution::find($request->expenseDistribution);
            if ($expenseDistribution) {
                $expenseDistribution->delete();
                return response()->json(['message' => 'The expense distribution has been deleted.']);
            }
            return response()->json(['message' => 'The expense distribution doesn\'t exist.'], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }
}
