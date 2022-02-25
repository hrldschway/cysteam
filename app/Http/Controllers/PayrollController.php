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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('payroll.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PayrollRequest $request)
    {
        $payroll = new Payroll($request->validated());
        $payroll->start_at = Carbon::createFromFormat('m/d/Y', $request->start_at);
        $payroll->end_at = Carbon::createFromFormat('m/d/Y', $request->end_at);
        $payroll->save();

        return redirect()->route('payrolls.index')->withStatus('Payroll was added!');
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
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Payroll  $payroll
     * @return \Illuminate\Http\Response
     */
    public function edit(Payroll $payroll)
    {
        return view('payroll.edit', compact('payroll'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Payroll  $payroll
     * @return \Illuminate\Http\Response
     */
    public function update(PayrollRequest $request, Payroll $payroll)
    {
        $payroll->fill($request->validated());
        $payroll->start_at = Carbon::createFromFormat('m/d/Y', $request->start_at);
        $payroll->end_at = Carbon::createFromFormat('m/d/Y', $request->end_at);
        $payroll->save();

        return redirect()->route('payrolls.show', compact('payroll'))->withStatus('The Payroll was updated.');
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
        foreach ($payroll->payslips as $payslip) {
            $employee = $payslip->employee;

            $payable = Payable::firstOrNew([
                'partner_type' => get_class($employee),
                'partner_id' => $employee->id,
            ]);
    
            $payable->balance = $payable->balance ?? 0;
            $payable->last_payment = $payable->last_payment ?? 0;
            $payable->last_payment_at = $payable->last_payment_at ?? null;
            $payable->save();
    
            $this->createPayableTransaction($payslip, $payable->id, $payslip->amount, 'add', null, null, null);
        }

        $payroll->is_submitted = true;
        $payroll->save();

        return redirect()->route('payrolls.show', $payroll->id)->withStatus('Payroll was submitted!');
    }
}
