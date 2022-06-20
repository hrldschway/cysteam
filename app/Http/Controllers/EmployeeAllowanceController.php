<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeAllowanceController extends Controller
{
    public function index(Request $request)
    {
        return view('employee_allowance.index');
    }

    public function employees(Request $request)
    {
        $employees = Employee::query();

        $employees->select('id')
            ->selectRaw("CONCAT(first_name, ' ', last_name) as text");

        if ($request->search) {
            $employees->where('first_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('last_name', 'LIKE', '%' . $request->search . '%');
        }
        
        $employees = $employees->paginate(5);

        return response()->json([
            'results' => $employees->items(),
            'hasMorePages' => $employees->hasMorePages()
        ]);
    }
}
