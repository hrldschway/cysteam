<?php

namespace App\Http\Controllers;

use App\Enums\CompanyDetailType;
use App\Enums\PayslipAdjustmentType;
use App\Enums\PayslipItemDtrState;
use App\Http\Resources\PayslipItemHolidayResource;
use App\Models\CompanyDetail;
use App\Models\EmployeeBenefit;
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
        $employeeBenefitOptions = EmployeeBenefit::where('employee_id', $payslip->employee->id)->get();
        
        $employeeBenefits = $payslip->employeeBenefits()->paginate(15, ['*'], 'employee_benefits_page');

        return view('payslip.show', compact('payslip', 'payroll', 'employeeBenefitOptions', 'employeeBenefits'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Payslip  $payslip
     * @return \Illuminate\Http\Response
     */
    public function destroy(Payroll $payroll, Payslip $payslip)
    {
        if ($payslip->payslipAdjustments->isNotEmpty()) {
            $payslip->payslipAdjustments()->delete();
        }

        if ($payslip->payslipDeductions->isNotEmpty()) {
            $payslip->payslipDeductions()->delete();
        }

        if ($payslip->payslipItems->isNotEmpty()) {
            $payslip->payslipItems()->delete();
        }

        $payslip->delete();

        return redirect()->route('payrolls.show', $payroll->id)->withStatus('Payslip was deleted!');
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
        
        $totalIncomeAdjustments = $incomeAdjustments->sum('amount');
        $totalPay = $payslip->salary + $payslip->employee->total_allowance + $totalIncomeAdjustments;

        $totalDeductionAdjustments = $deductionAdjustments->sum('amount');
        $totalDeductions = $totalDeductionAdjustments + $payslip->deductions;
        $netPay = $totalPay - $totalDeductions;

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

        return view('payslip.payslip_print', compact('payroll', 'payslip', 'companyName', 'companyAddress', 'companyTelNo', 'companyMobileNo', 'companyEmailAddress', 'incomeAdjustments', 'deductionAdjustments', 'totalPay', 'totalDeductions', 'netPay', 'noOfPresent', 'noOfAbsent', 'noOfPaidLeave', 'noOfOff', 'noOfVacation'));
    }
}
