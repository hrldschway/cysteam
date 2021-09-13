<?php

namespace App\Http\Controllers;

use App\Http\Requests\DateTimeRecordRequest;
use App\Models\DateTimeRecord;
use App\Models\Payroll;
use App\Models\Payslip;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DateTimeRecordController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Payroll $payroll, Payslip $payslip)
    {
        return view('date_time_record.create', compact('payroll', 'payslip'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(DateTimeRecordRequest $request, Payroll $payroll, Payslip $payslip)
    {
        $dateTimeRecord = new DateTimeRecord($request->validated());
        $dateTimeRecord->start_at = Carbon::parse($request->start_at)->format('Y-m-d H:i:s');
        $dateTimeRecord->end_at = Carbon::parse($request->end_at)->format('Y-m-d H:i:s');
        $dateTimeRecord->save();

        return redirect()->route('payslips.show',[$payroll->id, $payslip->id])->withStatus('DTR was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\DateTimeRecord  $dateTimeRecord
     * @return \Illuminate\Http\Response
     */
    public function show(Payroll $payroll, Payslip $payslip, DateTimeRecord $dateTimeRecord)
    {
        return view('date_time_record.show', compact('payroll', 'payslip', 'dateTimeRecord'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DateTimeRecord  $dateTimeRecord
     * @return \Illuminate\Http\Response
     */
    public function edit(Payroll $payroll, Payslip $payslip, DateTimeRecord $dateTimeRecord)
    {
        return view('date_time_record.edit', compact('payroll', 'payslip', 'dateTimeRecord'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\DateTimeRecord  $dateTimeRecord
     * @return \Illuminate\Http\Response
     */
    public function update(DateTimeRecordRequest $request,Payroll $payroll, Payslip $payslip, DateTimeRecord $dateTimeRecord)
    {
        $dateTimeRecord->fill($request->validated());
        
        $dateTimeRecord->start_at = Carbon::parse($request->start_at)->format('Y-m-d H:i:s');
        $dateTimeRecord->end_at = Carbon::parse($request->end_at)->format('Y-m-d H:i:s');

        $dateTimeRecord->save();

        return redirect()->route('payslips.show', [$payroll->id, $payslip->id])->withStatus('DTR was updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DateTimeRecord  $dateTimeRecord
     * @return \Illuminate\Http\Response
     */
    public function destroy(Payroll $payroll, Payslip $payslip, DateTimeRecord $dateTimeRecord)
    {
        $dateTimeRecord->delete();

        return redirect()->route('payslips.show', [$payroll->id, $payslip->id])->withStatus('DTR was deleted!');
    }
}
