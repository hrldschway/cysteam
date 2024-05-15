<?php

namespace App\Http\Controllers;

use App\Enums\CommissionType;
use App\Models\Employee;
use App\Models\EmployeeCommission;
use App\Models\Salesperson;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeCommissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('employee_commission.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EmployeeCommission  $employeeCommission
     * @return \Illuminate\Http\Response
     */
    public function show(EmployeeCommission $employeeCommission)
    {
        return view('employee_commission.show', compact('employeeCommission'));
    }

    public function salespersons(Request $request)
    {
        $salespersons = DB::table('salespersons')
                  ->join('users', 'salespersons.user_id', '=', 'users.id')
                  ->selectRaw("salespersons.*, CONCAT(users.name, ' (', salespersons.description, ')') as text");

        if ($request->search) {
            $salespersons->whereHas('user', function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search . '%');
            });
        }
        
        $salespersons = $salespersons->paginate(5);

        return response()->json([
            'results' => $salespersons->items(),
            'hasMorePages' => $salespersons->hasMorePages()
        ]);
    }

    public function users(Request $request)
    {
        $user = User::where('is_suspended', false);

        $user->select('id')
        ->selectRaw('name as text');

        if ($request->search) {
            $user->where('name', 'LIKE', '%' . $request->search . '%');
        }
        
        $user = $user->paginate(5);

        return response()->json([
            'results' => $user->items(),
            'hasMorePages' => $user->hasMorePages()
        ]);
    }

    public function teams(Request $request)
    {
        $team = Team::query();

        $team->select('id')
        ->selectRaw('name as text');

        if ($request->search) {
            $team->where('name', 'LIKE', '%' . $request->search . '%');
        }
        
        $team = $team->paginate(5);

        return response()->json([
            'results' => $team->items(),
            'hasMorePages' => $team->hasMorePages()
        ]);
    } 
    
    public function employees(Request $request)
    {
        $employee = Employee::query();

        $employee->select('id')
            ->selectRaw("CONCAT(first_name, IFNULL(CONCAT(' ', middle_name), ''), ' ', last_name) AS text");
    
        if ($request->search) {
            $employee->where('first_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('middle_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('last_name', 'LIKE', '%' . $request->search . '%');
        }
    
        $employee = $employee->paginate(5);
    
        return response()->json([
            'results' => $employee->items(),
            'hasMorePages' => $employee->hasMorePages()
        ]);
    }

    public function commissionTypes(Request $request)
    {
        $sourceType = urldecode($request->source_type);
        $enumValues = CommissionType::getValues();
        $commissionTypes = collect();

        switch ($sourceType) {
            case User::class:
            case Team::class:
            case Employee::class:
                $commissionTypes = collect($enumValues)->reverse()->take(6)->reverse()->values();
                break;
            case Salesperson::class:
                $commissionTypes = collect($enumValues)->take(18)->values();
                break;
        }

        $commissionTypes = $commissionTypes->map(function($commissionType) {
            return ['id' => $commissionType, 'text' => $commissionType];
        });

        $search = strtolower($request->search);
        $commissionTypes = $commissionTypes->filter(function ($commissionType) use ($search) {
            return str_contains(strtolower($commissionType['text']), $search);
        });

        return response()->json([
            'results' => $commissionTypes->values(),
            'hasMorePages' => false
        ]);
    }
}
