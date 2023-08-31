<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\AssetLocation;
use App\Models\AssetMaintenance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Expense;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('asset.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Asset  $asset
     * @return \Illuminate\Http\Response
     */
    public function show(Asset $asset)
    {
        return view('asset.show', compact('asset'));
    }

    public function categories()
    {
        return view('asset.asset_category.index');
    }

    public function categoryDetails(AssetCategory $assetCategory)
    {
        return view('asset.asset_category.show', compact('assetCategory'));
    }

    public function locations()
    {
        return view('asset.asset_location.index');
    }

    public function locationDetails(AssetLocation $assetLocation)
    {
        return view('asset.asset_location.show', compact('assetLocation'));
    }

    public function maintenanceDetails(Asset $asset, AssetMaintenance $assetMaintenance)
    {
        return view('asset.asset_maintenance.show', compact('asset', 'assetMaintenance'));
    }

    public function expenseDetails(Asset $asset, Expense $expense)
    {
        return view('asset.expense_details', compact('asset', 'expense'));
    }

    public function departments(Request $request)
	{
        $query = Department::query();

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);

        return response()->json([
            'results' => $query->items(),
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }

    public function assetCategories(Request $request)
	{
        $query = AssetCategory::query();

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);

        return response()->json([
            'results' => $query->items(),
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }

    public function assetLocations(Request $request)
	{
        $query = AssetLocation::query();

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);

        return response()->json([
            'results' => $query->items(),
            'hasMorePages' => $query->hasMorePages(),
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
}
