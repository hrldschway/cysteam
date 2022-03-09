<?php

namespace App\Http\Controllers;

use App\Http\Requests\PayrollRequest;
use App\Models\Payable;
use App\Models\Payroll;
use App\Traits\PayableTransactionTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class PayrollController extends Controller
{
    use PayableTransactionTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('payroll.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Payroll  $payroll
     * @return \Illuminate\Http\Response
     */
    public function show(Payroll $payroll)
    {
        return view('payroll.show', compact('payroll'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Payroll  $payroll
     * @return \Illuminate\Http\Response
     */
    public function destroy(Payroll $payroll)
    {
        $payroll->delete();

        return redirect()->route('payrolls.index')->withStatus('Payroll was deleted!');
    }

    /**
     * Submit Payroll
     *
     * @param Payroll $payroll
     * @return void
     */
    public function submit(Payroll $payroll)
    {
        $user = Auth::user();
        $employee = $user->employee;

        abort_if(!$employee, 403);

        $payroll->is_submitted = true;
        $payroll->save();

        $payable = Payable::firstOrNew([
            'partner_type' => get_class($employee),
            'partner_id' => $employee->id,
        ]);

        $payable->balance = $payable->balance ?? 0;
        $payable->last_payment = $payable->last_payment ?? 0;
        $payable->last_payment_at = $payable->last_payment_at ?? null;
        $payable->save();

        $this->createPayableTransaction($payroll, $payable->id, $payroll->amount, 'add', null, null, null);

        return redirect()->route('payrolls.show', $payroll->id)->withStatus('Payroll was submitted!');
    }
}
