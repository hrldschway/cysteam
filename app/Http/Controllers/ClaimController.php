<?php

namespace App\Http\Controllers;

use App\Models\ClaimType;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Supplier;
use App\Traits\WalletTrait;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    use WalletTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('claim.index');
    }

    public function getPartners(Request $request)
    {
        $suppliers = Supplier::select('id', 'name')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('name')->get();

        $partners = collect();

        foreach($suppliers as $supplier) {
            $partners->push([
                'id' => $supplier->id . '-' . get_class($supplier),
                'partner_id' => $supplier->id,
                'partner_type' => get_class($supplier),
                'text' => $supplier->name . ' (' . class_basename($supplier) . ')',
                'tin' => $supplier->tin,
                'withholding_tax' => $supplier->withholding_tax,
                'vat_type' => $supplier->vat_type,
            ]);
        }

        $customers = Customer::select('id', 'company', 'extension_name')
            ->where('company', 'LIKE', '%' . $request->search . '%')
            ->orWhere('extension_name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('company')->get();

        foreach($customers as $customer) {
            $extension = $customer->extension_name ?  ' - ' . $customer->extension_name : '';

            $partners->push([
                'id' => $customer->id . '-' . get_class($customer),
                'partner_id' => $customer->id,
                'partner_type' => get_class($customer),
                'text' => $customer->company . $extension . ' (' . class_basename($customer) . ')',
                'extension_name' => $customer->extension_name,
            ]);
        }

        $employees = Employee::select('id', 'first_name', 'middle_name', 'last_name')
        ->where(function ($query) use ($request) {
            $query->where('first_name', 'LIKE', '%' . $request->search . '%')
            ->orWhere('middle_name', 'LIKE', '%' . $request->search . '%')
            ->orWhere('last_name', 'LIKE', '%' . $request->search . '%');
        })->orderBy('first_name')->get();

        foreach($employees as $employee) {
            $partners->push([
                'id' => $employee->id . '-' . get_class($employee),
                'partner_id' => $employee->id,
                'partner_type' => get_class($employee),
                'text' => $employee->full_name . ' (' . class_basename($employee) . ')',
                'tin' => '',
                'withholding_tax' => '',
                'vat_type' => '',
            ]);
        }

        $partners = $partners->paginate(10);

        return response()->json([
            'results' => $partners->items(),
            'hasMorePages' => $partners->hasMorePages(),
        ]);
    }

    public function claimTypes(Request $request)
    {
        $claimTypes = ClaimType::query();

        $claimTypes->select('id')
            ->selectRaw('title as text');

        if ($request->search) {
            $claimTypes->where('title', 'LIKE', '%' . $request->search . '%');
        }
        
        $claimTypes = $claimTypes->paginate(5);

        return response()->json([
            'results' => $claimTypes->items(),
            'hasMorePages' => $claimTypes->hasMorePages()
        ]);
    }
}
