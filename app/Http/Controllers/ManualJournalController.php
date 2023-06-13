<?php

namespace App\Http\Controllers;

use App\Models\ChartOfAccount;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\ManualJournal;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManualJournalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('manual_journal.index');
    }

    /**
     * Show the form for creating a new item.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('manual_journal.form');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ManualJournal  $manualJournal
     * @return \Illuminate\Http\Response
     */
    public function show(ManualJournal $manualJournal)
    {
        return view('manual_journal.show', compact('manualJournal'));
    }

    public function chartOfAccounts(Request $request)
    {
        $chartOfAccounts = ChartOfAccount::where('is_archived', 0);
    
        $chartOfAccounts->select('id')
            ->selectRaw('name as text');
    
        if ($request->search) {
            $chartOfAccounts->where('name', 'LIKE', '%' . $request->search . '%');
        }
    
        $chartOfAccounts = $chartOfAccounts->paginate(5);
    
        return response()->json([
            'results' => $chartOfAccounts->items(),
            'hasMorePages' => $chartOfAccounts->hasMorePages()
        ]);
    }

    public function customers(Request $request)
    {
        $customers = Customer::query();

        $customers->select('id')
            ->selectRaw('name as text');
    
        if ($request->search) {
            $customers->where('name', 'LIKE', '%' . $request->search . '%');
        }
    
        $customers = $customers->paginate(5);
    
        return response()->json([
            'results' => $customers->items(),
            'hasMorePages' => $customers->hasMorePages()
        ]);
    }

    public function suppliers(Request $request)
    {
        $suppliers = Supplier::query();

        $suppliers->select('id')
            ->selectRaw('name as text');
    
        if ($request->search) {
            $suppliers->where('name', 'LIKE', '%' . $request->search . '%');
        }
    
        $suppliers = $suppliers->paginate(5);
    
        return response()->json([
            'results' => $suppliers->items(),
            'hasMorePages' => $suppliers->hasMorePages()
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

    public function partners(Request $request)
    {
        $search = $request->input('search');
        $page = $request->input('page', 1);
        $perPage = 15;

        $suppliers = Supplier::query()
            ->where('name', 'LIKE', '%' . $search . '%')
            ->select('id', 'name')
            ->orderBy('name')
            ->paginate($perPage, ['*'], 'page', $page);

        $customers = Customer::query()
            ->where('name', 'LIKE', '%' . $search . '%')
            ->select('id', 'name')
            ->orderBy('name')
            ->paginate($perPage, ['*'], 'page', $page);

        $employees = Employee::query()
            ->where(function ($q) use ($search) {
                $q->where(function ($innerQ) use ($search) {
                    $innerQ->where('first_name', 'LIKE', "%$search%")
                        ->orWhere('last_name', 'LIKE', "%$search%");
                })
                ->orWhere(function ($innerQ) use ($search) {
                    $innerQ->where('middle_name', 'LIKE', "%$search%")
                        ->whereNotNull('middle_name');
                })
                ->orWhereRaw("CONCAT(first_name, ' ', middle_name, ' ', last_name) LIKE '%$search%'")
                ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE '%$search%'");
            })
            ->select('id', 'first_name', 'middle_name', 'last_name')
            ->orderBy('first_name')
            ->paginate($perPage, ['*'], 'page', $page);

        $partners = [];

        foreach ($suppliers as $supplier) {
            $partners[] = [
                'id' => $supplier->id,
                'text' => $supplier->name,
                'type' => 'Supplier',
            ];
        }

        foreach ($customers as $customer) {
            $partners[] = [
                'id' => $customer->id,
                'text' => $customer->name,
                'type' => 'Customer',
            ];
        }

        foreach ($employees as $employee) {
            $partners[] = [
                'id' => $employee->id,
                'text' => $employee->full_name,
                'type' => 'Employee',
            ];
        }

        $groupedPartners = collect($partners)->groupBy('type');

        $options = [];

        foreach ($groupedPartners as $type => $group) {
            $optgroup = [
                'text' => ucfirst($type),
                'children' => [],
            ];

            foreach ($group as $partner) {
                $optgroup['children'][] = [
                    'id' => $partner['id'] . ' ' . ucfirst($type),
                    'text' => $partner['text']
                ];
            }

            $options[] = $optgroup;
        }

        $hasMorePages = $suppliers->hasMorePages() || $customers->hasMorePages() || $employees->hasMorePages();

        return response()->json(['results' => $options, 'hasMorePages' => $hasMorePages]);
    }
}
