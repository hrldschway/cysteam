<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeBenefitRequest;
use App\Models\Employee;
use App\Models\EmployeeBenefit;
use App\Models\EmployeeBenefitType;
use Illuminate\Http\Request;

class EmployeeBenefitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $employeeBenefits = EmployeeBenefit::searchEmployeeBenefits($request->get('search'))->paginate();

        $employeeBenefits->appends(['search' => $request->get('search')]);

        return view('employee_benefit.index', compact('employeeBenefits'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EmployeeBenefit  $employeeBenefit
     * @return \Illuminate\Http\Response
     */
    public function show(EmployeeBenefit $employeeBenefit)
    {
        $employee = Employee::all('id', 'first_name', 'last_name');

        $employeeBenefitType = EmployeeBenefitType::all('id', 'name');

        return view('employee_benefit.show', compact('employeeBenefit', 'employee', 'employeeBenefitType'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\EmployeeBenefit  $employeeBenefit
     * @return \Illuminate\Http\Response
     */
    public function destroy(EmployeeBenefit $employeeBenefit)
    {
        $employeeBenefit->delete();

        return redirect()->route('employeeBenefits.index')->withStatus('Employee Benefit was deleted!');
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

    public function employeeBenefitTypes(Request $request)
    {
        $employeeBenefitTypes = EmployeeBenefitType::query();

        $employeeBenefitTypes->select('id')
            ->selectRaw('name as text');

        if ($request->search) {
            $employeeBenefitTypes->where('name', 'LIKE', '%' . $request->search . '%');
        }
        
        $employeeBenefitTypes = $employeeBenefitTypes->paginate(5);

        return response()->json([
            'results' => $employeeBenefitTypes->items(),
            'hasMorePages' => $employeeBenefitTypes->hasMorePages()
        ]);
    }
}
