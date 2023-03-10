<?php

namespace App\Http\Controllers;

use App\Enums\CompanyDetailType;
use App\Exports\PayableTransactionExport;
use App\Exports\PayableExport;
use App\Models\Payable;
use App\Models\PayableTransaction;
use Illuminate\Http\Request;
use App\Http\Resources\PayableTransactionCollection;
use App\Models\CompanyDetail;
use App\Models\Employee;
use App\Models\EmployeeBenefitType;
use App\Models\PayslipDeductionType;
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

        $totalPayables = $payables->sum('balance');

        return $payables->isEmpty() ? view('payable.empty') : view('payable.index', compact('totalPayables'));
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

        foreach ($suppliers as $supplier) { // Todo: make dynamic to include customer too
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
            ->where(function ($query) use ($request) {
                $query->where('first_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('middle_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('last_name', 'LIKE', '%' . $request->search . '%');
            })->orderBy('first_name')->get();

        foreach ($employees as $employee) {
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

        $employeeBenefitTypes = EmployeeBenefitType::select('id', 'name', 'description')
            ->where(function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('description', 'LIKE', '%' . $request->search . '%');
            })->orderBy('name')->get();

        foreach ($employeeBenefitTypes as $employeeBenefitType) {
            $payableTransactions = $employeeBenefitType->payable->payableTransactions->where('balance', '>', 0)->where('type', 'add');

            $partners->push([
                'id' => $employeeBenefitType->id . '-' . get_class($employeeBenefitType),
                'partner_id' => $employeeBenefitType->id,
                'partner_type' => get_class($employeeBenefitType),
                'text' => $employeeBenefitType->name . ' (' . preg_replace('/(?|([A-Z])([A-Z][a-z])|([a-z])([A-Z]))/','$1 $2', class_basename($employeeBenefitType)) . ')',
                'tin' => '',
                'withholding_tax' => '',
                'vat_type' => '',
                'total_payable' => $employeeBenefitType->payable->balance,
                'payable_transactions' => new PayableTransactionCollection($payableTransactions)
            ]);
        }

        $companyDetail = CompanyDetail::select('id', 'content')
            ->where('type', CompanyDetailType::NAME)
            ->where('content', 'LIKE', '%' . $request->search . '%')->first();

        if ($companyDetail) {
            $payableTransactions = $companyDetail->payable->payableTransactions->where('balance', '>', 0)->where('type', 'add');

            $partners->push([
                'id' => $companyDetail->id . '-' . get_class($companyDetail),
                'partner_id' => $companyDetail->id,
                'partner_type' => get_class($companyDetail),
                'text' => $companyDetail->content . ' (Company)',
                'tin' => '',
                'withholding_tax' => '',
                'vat_type' => '',
                'total_payable' => $companyDetail->payable->balance,
                'payable_transactions' => new PayableTransactionCollection($payableTransactions)
            ]);
        }

        $payslipDeductionTypes = PayslipDeductionType::select('id', 'name')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('name')->get();

        foreach ($payslipDeductionTypes as $payslipDeductionType) {
            if (!$payslipDeductionType->payable) {
                continue;
            }

            if ($payslipDeductionType->payable->payableTransactions->isEmpty()) {
                continue;
            }

            $payableTransactions = $payslipDeductionType->payable->payableTransactions->where('balance', '>', 0)->where('type', 'add');

            $partners->push([
                'id' => $payslipDeductionType->id . '-' . get_class($payslipDeductionType),
                'partner_id' => $payslipDeductionType->id,
                'partner_type' => get_class($payslipDeductionType),
                'text' => $payslipDeductionType->name . ' (Deduction Type)',
                'tin' => '',
                'withholding_tax' => '',
                'vat_type' => '',
                'total_payable' => $payslipDeductionType->payable->balance,
                'payable_transactions' => new PayableTransactionCollection($payableTransactions)
            ]);
        }
        
        $partners = $partners->paginate(5);

        return response()->json([
            'results' => $partners->items(),
            'hasMorePages' => $partners->hasMorePages(),
        ]);
    }

    public function selectPartners(Request $request)
	{
        $suppliers = Supplier::select('id', 'name')
        ->where('name', 'LIKE', '%' . $request->search . '%')
        ->orderBy('name')->get();

        $partners = collect();

        foreach ($suppliers as $supplier) {
            
            $partners->push([
                'id' => $supplier->id . '-' . get_class($supplier),
                'text' => $supplier->name . ' (' . class_basename($supplier) . ')'
            ]);
        }

        $employees = Employee::select('id', 'first_name', 'middle_name', 'last_name')
            ->where(function ($query) use ($request) {
                $query->where('first_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('middle_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('last_name', 'LIKE', '%' . $request->search . '%');
            })->orderBy('first_name')->get();

        foreach ($employees as $employee) {

            $partners->push([
                'id' => $employee->id . '-' . get_class($employee),
                'text' => $employee->full_name . ' (' . class_basename($employee) . ')'
            ]);
        }

        $employeeBenefitTypes = EmployeeBenefitType::select('id', 'name', 'description')
            ->where(function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('description', 'LIKE', '%' . $request->search . '%');
            })->orderBy('name')->get();

        foreach ($employeeBenefitTypes as $employeeBenefitType) {

            $partners->push([
                'id' => $employeeBenefitType->id . '-' . get_class($employeeBenefitType),
                'text' => $employeeBenefitType->name . ' (' . preg_replace('/(?|([A-Z])([A-Z][a-z])|([a-z])([A-Z]))/','$1 $2', class_basename($employeeBenefitType)) . ')'
            ]);
        }

        $companyDetail = CompanyDetail::select('id', 'content')
            ->where('type', CompanyDetailType::NAME)
            ->where('content', 'LIKE', '%' . $request->search . '%')->first();

        if ($companyDetail) {

            $partners->push([
                'id' => $companyDetail->id . '-' . get_class($companyDetail),
                'text' => $companyDetail->content . ' (Company)',
            ]);
        }

        $payslipDeductionTypes = PayslipDeductionType::select('id', 'name')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('name')->get();

        foreach ($payslipDeductionTypes as $payslipDeductionType) {
            if (!$payslipDeductionType->payable) {
                continue;
            }

            if ($payslipDeductionType->payable->payableTransactions->isEmpty()) {
                continue;
            }

            $partners->push([
                'id' => $payslipDeductionType->id . '-' . get_class($payslipDeductionType),
                'text' => $payslipDeductionType->name . ' (Deduction Type)',
            ]);
        }
        
        $partners = $partners->paginate(15);

        $items = $partners->items();
        if ($request->page == 1) {
            $items = collect($partners->items())->prepend(['id' => 'All', 'text' => 'All', 'selected' => true]);
        }

        return response()->json([
            'results' => $items,
            'hasMorePages' => $partners->hasMorePages(),
        ]);
	}
}
