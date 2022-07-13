<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EmployeeCollection;
use App\Http\Resources\InventoryWithdrawalCollection;
use App\Http\Resources\InventoryWithdrawalResource;
use App\Models\Employee;
use App\Models\InventoryWithdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * @group Request Withdrawals
 * 
 * API routes to manage the inventory request withdrawal.
 */
class InventoryWithdrawalController extends Controller
{
    protected function validateInventoryWithdrawal(Request $request)
    {
        return Validator::make($request->all(), [
            'employee_id' => ['required', 'exists:employees,id'],
            'description' => ['required']
        ], [
            'employee_id.required' => 'Select an employee.',
            'employee_id.exists' => 'The selected employee doesn\'t exist in the records.',
            'description' => 'Provide a description.'
        ]);
    }

    /**
     * Request Withdrawal List
     * 
     * Get the list of request withdrawal from the database.
     * 
     * @queryParam search string Filter the request withdrawal by description. No-example
     * @queryParam employee int Filter the request withdrawal made by specific employee. No-example
     * @queryParam filter string Filter the request withdrawal by their submission status. No-example
     * @queryParam sortBy string Sort the request withdrawal by date creation and alphabetical order. No-example
     * @queryParam page int Go to specific page. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK"
     */
    public function index(Request $request)
    {
        try {
            $inventoryWithdrawals = InventoryWithdrawal::query();
            if ($request->search) {
                $inventoryWithdrawals = $inventoryWithdrawals->where('description', 'LIKE', '%' . $request->search . '%');
            }
            if ($request->employee) {
                $inventoryWithdrawals = $inventoryWithdrawals->where('employee_id', $request->employee);
            }
            switch ($request->filter) {
                case 'submitted':
                    $inventoryWithdrawals = $inventoryWithdrawals->where('is_submitted', true);
                    break;
                case 'unsubmitted':
                    $inventoryWithdrawals = $inventoryWithdrawals->where('is_submitted', false);
            }
            switch ($request->sortBy) {
                case 'oldest':
                    $inventoryWithdrawals = $inventoryWithdrawals->orderBy('created_at');
                    break;
                case 'newest':
                    $inventoryWithdrawals = $inventoryWithdrawals->orderByDesc('created_at');
                case 'reverse':
                    $inventoryWithdrawals = $inventoryWithdrawals->orderByDesc('description');
                    break;
                default:
                    $inventoryWithdrawals = $inventoryWithdrawals->orderBy('description');
            }
            $inventoryWithdrawals = $inventoryWithdrawals->paginate();
            return response()->json(new InventoryWithdrawalCollection($inventoryWithdrawals));
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ]);
        }
    }


    /**
     * Create Request Withdrawal
     * 
     * Attempt to validate and create an request withdrawal based on the value from the request.
     * 
     * If the values are valid, the request withdrawal will be created and returns a 201 OK response.
     * Otherwise, the request will fail and return a 422 Unprocessable Content response.
     * 
     * @bodyParam employee_id int required The employee id you want to set as the employee for request withdrawal. No-example
     * @bodyParam description string required The description of request withdrawal. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 422 scenario="Unprocessable Content" {"name":["Select an employee."], "description":["Provide a description."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"status": "The request withdrawal was created."}
     */
    public function store(Request $request)
    {
        try {
            $validator = $this->validateInventoryWithdrawal($request);
            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $inventoryWithdrawal = new InventoryWithdrawal($validator->validated());
            DB::transaction(function () use ($inventoryWithdrawal) {
                $inventoryWithdrawal->save();
            });

            return response()->json([
                'message' => 'The request withdrawal was created.',
                'data' => new InventoryWithdrawalResource($inventoryWithdrawal)
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Update Request Withdrawal
     * 
     * Attempt to validate and update an request withdrawal based on the value from the request.
     * 
     * If the values are valid, the request withdrawal will be updated and returns a 200 OK response.
     * Otherwise, the request will fail and return a 422 Unprocessable Content response.
     * 
     * @urlParam inventoryWithdrawal int required Inventory Withdrawal ID No-example
     * 
     * @bodyParam employee_id int required The employee id you want to set as the employee for request withdrawal. No-example
     * @bodyParam description string required The description of request withdrawal. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 422 scenario="Unprocessable Content" {"name":["Select an employee."], "description":["Provide a description."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"status": "The request withdrawal was created."}
     */
    public function update(Request $request)
    {
        try {
            $inventoryWithdrawal = InventoryWithdrawal::find($request->inventoryWithdrawal);
            if (!$inventoryWithdrawal) {
                return response()->json(['message' => 'The request withdrawal doesn\'t exist.'], 404);
            }

            $validator = $this->validateInventoryWithdrawal($request);
            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $inventoryWithdrawal->fill($validator->validated());
            $inventoryWithdrawal->save();

            return response()->json([
                'message' => 'The inventory withdrawal was updated.',
                'data' => new InventoryWithdrawalResource($inventoryWithdrawal)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Show Request Withdrawal
     * 
     * Attempt to fetch a Request Withdrawal by ID.
     * If the request withdrawal exists, the response will return the fetched request withdrawal with 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam inventoryWithdrawal int required Inventory Withdrawal ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message":"The request withdrawal doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK"
     */
    public function show(Request $request)
    {
        try {
            $inventoryWithdrawal = InventoryWithdrawal::find($request->inventoryWithdrawal);
            if (!$inventoryWithdrawal) {
                return response()->json(['message' => 'The request withdrawal doesn\'t exist.'], 404);
            }
            return response()->json(new InventoryWithdrawalResource($inventoryWithdrawal));
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Delete Request Withdrawal
     * 
     * Attempt to delete a request withdrawal based on ID.
     * If the request withdrawal exists, it will delete the request withdrawal and return 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam inventoryWithdrawal int required Inventory Withdrawal ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message":"The request withdrawal doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"message": "Cannot delete request withdrawal because it has inventories."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message":"The request withdrawal has been deleted."}
     */
    public function destroy(Request $request)
    {
        try {
            $inventoryWithdrawal = InventoryWithdrawal::find($request->inventoryWithdrawal);
            if (!$inventoryWithdrawal) {
                return response()->json(['message' => 'The request withdrawal doesn\'t exist.'], 404);
            }
            if ($inventoryWithdrawal->is_submitted) {
                return response()->json(['message' => 'Cannot delete submitted request withdrawal.'], 403);
            }

            DB::transaction(function () use ($inventoryWithdrawal) {
                foreach ($inventoryWithdrawal->inventoryWithdrawalItems as $inventoryWithdrawalItem) {
                    $inventoryWithdrawalItem->delete();
                }
                $inventoryWithdrawal->delete();
            });

            return response()->json(['message' => 'The request withdrawal was deleted.']);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Employees With Request Withdrawal
     * 
     * @queryParam search string Filter the employee by first_name, middle_name or last_name. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK"
     */
    public function employees(Request $request)
    {
        try {
            $employees = Employee::query();
            if ($request->search) {
                $employees->where('first_name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('middle_name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('last_name', 'LIKE', '%' . $request->search . '%');
            }
            $employees = $employees->orderBy('first_name')->paginate();
            return response()->json(new EmployeeCollection($employees));
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }
}
