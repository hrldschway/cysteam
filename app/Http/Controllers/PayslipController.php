<?php

namespace App\Http\Controllers;

use App\Enums\CompanyDetailType;
use App\Enums\PayslipAdjustmentType;
use App\Enums\PayslipItemDtrState;
use App\Http\Resources\PayslipItemHolidayResource;
use App\Models\CompanyDetail;
use App\Models\EmployeeBenefit;
use App\Models\EmployeeLoan;
use App\Models\EmployeeShiftHoliday;
use App\Models\Payroll;
use App\Models\Payslip;
use App\Models\PayslipAdjustment;
use App\Models\PayslipDeduction;
use App\Models\PayslipItem;
use Illuminate\Http\Request;
use App\Traits\AttachTrait;
use App\Traits\PayslipDeductionTrait;
use App\Traits\PayslipItemTrait;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Sum;

class PayslipController extends Controller
{
    use AttachTrait, PayslipItemTrait, PayslipDeductionTrait;

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Payslip  $payslip
     * @return \Illuminate\Http\Response
     */
    public function show(Payroll $payroll, Payslip $payslip)
    {
        return view('payslip.show', compact('payslip', 'payroll'));
    }

    public function attachEmployeeBenefitStore(Request $request, Payroll $payroll, Payslip $payslip)
    {
        if($request->employee_benefit_id && $payslip->employeeBenefits()->where('id', $request->employee_benefit_id)->doesntExist()) {
            $payslip->employeeBenefits()->attach($request->employee_benefit_id);
            $this->attach($request, $payslip, 'employeeBenefit', 'multiple');

            return redirect()->route('payslips.show', [$payroll->id, $payslip->id])->withStatus('Employee benefit was attached to Payslip!');
        }

        return redirect()->route('payslips.show', [$payroll->id, $payslip->id])->withStatus('Employee benefit was already attached!');
    }

    public function detachEmployeeBenefit(Payroll $payroll, Payslip $payslip, EmployeeBenefit $employeeBenefit)
    {
        $payslip->employeeBenefits()->detach($employeeBenefit->id);

        return redirect()->route('payslips.show', [$payroll->id, $payslip->id])
            ->withStatus('Employee Benefit  was detached to the Payslip!');
    }

    public function getHolidays(Request $request)
    {
        $holidays = EmployeeShiftHoliday::query();

        $holidays->select('id', 'title as text')
            ->where('title', 'LIKE', '%' . $request->search . '%');

        $holidays = $holidays->orderBy('title')->simplePaginate(5);

        return response()->json([
            'results' => PayslipItemHolidayResource::collection($holidays),
            'hasMorePages' => $holidays->hasMorePages()
        ]);
    }

    public function payslipPrint(Payroll $payroll, Payslip $payslip)
    {
        $companyName = CompanyDetail::where('type', CompanyDetailType::NAME())->first();
        $companyAddress = CompanyDetail::where('type', CompanyDetailType::ADDRESS())->first();
        $companyTelNo = CompanyDetail::where('type', CompanyDetailType::TELEPHONE_NO())->first();
        $companyMobileNo = CompanyDetail::where('type', CompanyDetailType::MOBILE_NO())->first();
        $companyEmailAddress = CompanyDetail::where('type', CompanyDetailType::EMAIL())->first();

        $incomeAdjustments = PayslipAdjustment::where('payslip_adjustment_type', PayslipAdjustmentType::DEBIT)
            ->where('payslip_id', $payslip->id)->get();
        $deductionAdjustments = PayslipAdjustment::where('payslip_adjustment_type', PayslipAdjustmentType::CREDIT)
            ->where('payslip_id', $payslip->id)->get();

        $noOfPresent = PayslipItem::where('dtr_state', PayslipItemDtrState::PRESENT)
            ->where('payslip_id', $payslip->id)->count();

        $noOfAbsent = PayslipItem::where('dtr_state', PayslipItemDtrState::ABSENT)
            ->where('payslip_id', $payslip->id)->count();

        $noOfPaidLeave = PayslipItem::where('dtr_state', PayslipItemDtrState::PAID_LEAVE)
            ->where('payslip_id', $payslip->id)->count();
        
        $noOfOff = PayslipItem::where('dtr_state', PayslipItemDtrState::OFF)
            ->where('payslip_id', $payslip->id)->count();
        
        $noOfVacation = PayslipItem::where('dtr_state', PayslipItemDtrState::VACATION)
            ->where('payslip_id', $payslip->id)->count();

        return view('payslip.payslip_print', compact('payroll', 'payslip', 'companyName', 'companyAddress', 'companyTelNo', 'companyMobileNo', 'companyEmailAddress', 'incomeAdjustments', 'deductionAdjustments', 'noOfPresent', 'noOfAbsent', 'noOfPaidLeave', 'noOfOff', 'noOfVacation'));
    }

    public function employeeBenefits(Request $request)
    {
        $payslip = Payslip::find($request->payslipId);

        $employeeBenefits = EmployeeBenefit::where('employee_id', $payslip->employee->id)
            ->whereDoesntHave('payslipDeductions', function ($query) use ($payslip) {
                $query->where('payslip_id', $payslip->id);
            });

        $employeeBenefits->select('employee_benefits.id')
            ->selectRaw("employee_benefit_types.name as text")
            ->join('employee_benefit_types', 'employee_benefit_types.id', '=', 'employee_benefits.employee_benefit_type_id')
            ->join('employees', 'employees.id', '=', 'employee_benefits.employee_id');

        if ($request->search) {
            $employeeBenefits->where('employee_benefit_types.name', 'LIKE', '%' . $request->search . '%');
        }

        $employeeBenefits = $employeeBenefits->orderBy('employee_benefit_types.name')
            ->groupBy('employee_benefits.id', 'employee_benefit_types.name')
            ->simplePaginate(5);

        return response()->json([
            'results' => $employeeBenefits->items(),
            'hasMorePages' => $employeeBenefits->hasMorePages()
        ]);
    }

    public function employeeLoans(Request $request)
    {
        $payslip = Payslip::find($request->payslipId);

        $employeeLoans = EmployeeLoan::query();
        
        $employeeLoans->select('id')
            ->selectRaw("CONCAT(title, ' (Amount: ' , loan_amount, ')') as text")
            ->where('employee_id', $payslip->employee->id)
            ->whereDoesntHave('payslipEmployeeLoans', function ($query) use ($payslip) {
                $query->where('payslip_id', $payslip->id);
            })->where('balance', '>', 0)
            ->where('title', 'LIKE', '%' . $request->search . '%');

        $employeeLoans = $employeeLoans->orderBy('title')->simplePaginate(5);

        return response()->json([
            'results' => $employeeLoans->items(),
            'hasMorePages' => $employeeLoans->hasMorePages()
        ]);
    }
}
