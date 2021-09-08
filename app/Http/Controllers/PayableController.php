<?php

namespace App\Http\Controllers;

use App\Exports\PayableTransactionExport;
use App\Exports\PayableExport;
use App\Models\Payable;
use App\Models\PayableTransaction;
use Illuminate\Http\Request;
use App\Http\Resources\PayableTransactionCollection;
use App\Models\CancelTransaction;
use App\Models\Customer;
use App\Models\Disbursement;
use App\Models\Employee;
use App\Models\Supplier;
use Carbon\Carbon;

class PayableController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $payables = Payable::all();

        return $payables->isEmpty() ? view('payable.empty') : view('payable.index');
    }

    public function transactions(Payable $payable)
    {
        return view('payable.transactions', compact('payable'));
    }

    public function histories(Payable $payable, PayableTransaction $payableTransaction)
    {
        $disbursements = PayableTransaction::where('reference_id', $payableTransaction->id)->get();

        return view('payable.history', compact('payable', 'payableTransaction', 'disbursements'));
    }

    public function setDueDate( Payable $payable, PayableTransaction $payableTransaction )
    {
        return view('payable.due_date', compact('payable', 'payableTransaction'));
    }

    public function storeDueDate(Request $request, Payable $payable, PayableTransaction $payableTransaction)
    {
        $payableTransaction->due_date_at = Carbon::createFromFormat('m/d/Y', $request->due_date_at);
        $payableTransaction->save();

        return redirect()->route('payables.transactions', $payable->id)->withStatus('Due date was set!');
    }

    public function addRemarks(Payable $payable, PayableTransaction $payableTransaction)
    {
        return view('payable.remarks', compact('payable', 'payableTransaction'));
    }

    public function storeRemarks(Request $request, Payable $payable, PayableTransaction $payableTransaction)
    {
        $payableTransaction->remarks = ($request->remarks);
        $payableTransaction->save();

        return redirect()->route('payables.transactions', $payable->id)->withStatus('Remarks was added!');
    }

    public function exportPayableTransaction(Request $request)
    {
        return new PayableTransactionExport($request);
    }

    public function exportPayable()
    {
        return new PayableExport();
    }

    public function getPartners(Request $request)
    {
        $suppliers = Supplier::select('id', 'name')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('name')->get();

        $partners = collect();

        foreach($suppliers as $supplier) { // Todo: make dynamic to include customer too
			$payableTransactions = $supplier->payable->payableTransactions->where('balance', '>', 0)->where('type', 'add');
            
            $partners->push([
                'id' => $supplier->id . '-' . get_class($supplier),
				'partner_id' => $supplier->id,
				'partner_type' => get_class($supplier),
                'text' => $supplier->name . ' (' . class_basename($supplier) . ')',
				'tin' => $supplier->tin,
				'withholding_tax' => $supplier->withholding_tax,
				'vat_type' => $supplier->vat_type,
				'total_payable' => $supplier->payable->balance,
				'payable_transactions' => new PayableTransactionCollection($payableTransactions)
            ]);
        }

        $employees = Employee::select('id', 'first_name', 'middle_name', 'last_name')
            ->where('first_name', 'LIKE', '%' . $request->search . '%')
            ->orWhere('middle_name', 'LIKE', '%' . $request->search . '%')
            ->orWhere('last_name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('first_name')->get();

        foreach($employees as $employee) {
            $payableTransactions = $employee->payable->payableTransactions->where('balance', '>', 0)->where('type', 'add');

            $partners->push([
                'id' => $employee->id . '-' . get_class($employee),
                'partner_id' => $employee->id,
                'partner_type' => get_class($employee),
                'text' => $employee->full_name . ' (' . class_basename($employee) . ')',
                'tin' => '',
                'withholding_tax' => '',
                'vat_type' => '',
                'total_payable' => $employee->payable->balance,
                'payable_transactions' => new PayableTransactionCollection($payableTransactions)
            ]);
        }

        $customers = Customer::select('id', 'company', 'extension_name', 'personnel_name')
            ->where('company', 'LIKE', '%' . $request->search . '%')
            ->orWhere('extension_name', 'LIKE', '%' . $request->search . '%')
            ->orWhere('personnel_name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('company')->get();

        foreach($customers as $customer) {
            $payableTransactions = $customer->payable->payableTransactions->where('balance', '>', 0)->where('type', 'add');

            $partners->push([
                'id' => $customer->id . '-' . get_class($customer),
                'partner_id' => $customer->id,
                'partner_type' => get_class($customer),
                'text' => $customer->name . ' (' . class_basename($customer) . ')',
                'tin' => '',
                'withholding_tax' => '',
                'vat_type' => '',
                'total_payable' => $customer->payable->balance,
                'payable_transactions' => new PayableTransactionCollection($payableTransactions)
            ]);
        }

        $partners = $partners->paginate(5);

        return response()->json([
            'results' => $partners->items(),
            'hasMorePages' => $partners->hasMorePages(),
        ]);
    }
}
